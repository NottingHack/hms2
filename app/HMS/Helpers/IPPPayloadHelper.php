<?php

namespace HMS\Helpers;

use GravityMedia\Ghostscript\Ghostscript;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;
use obray\ipp\enums\Types;
use obray\ipp\transport\IPPPayload;
use Symfony\Component\Process\Process;

class IPPPayloadHelper
{
    /**
     * Symbol to demarc the end of IPP attributes.
     */
    public const END_OF_ATTRIBUTES_TAG = 0x03;

    /**
     * @var string
     */
    protected $body;

    /**
     * @var IPPPayload
     */
    protected $ippPayload;

    /**
     * @var string
     */
    protected $temporaryFileName;

    /**
     * @var Printer
     */
    protected $printer;

    /**
     * Creates an instance of the IPPPrinter helper.
     *
     * @param string $body
     * @param Printer $printer
     *
     * @return self
     */
    public function __construct($body, $printer)
    {
        $this->body = $body;
        $this->printer = $printer;
    }

    /**
     * Destructor (ensure the temporary file is cleaned up if there's an issue).
     */
    public function __destruct() {
        $this->cleanup();
    }

    /**
     * Patches the printer uri attribute of an IPP request payload.
     * This is needed because the `printer-uri` attribute is used by CUPS to determine which print queue to use.
     *
     * @param string $newUri    The new URI to set the value to
     * @param string $attrName  The attribute to update (defaults to printer-uri)
     *
     * @return bool
     */
    public function ippPatchUri(string $newUri, string $attrName = 'printer-uri'): bool
    {
        $len = strlen($this->body);
        $offset = 8;

        while ($offset < $len) {
            $tag = ord($this->body[$offset]);
            $offset++;

            if ($tag === self::END_OF_ATTRIBUTES_TAG) {
                break;
            }
            if ($tag < Types::UNSUPPORTED) {
                continue;
            }

            // Length of attribute name as a short, followed by the name.
            $nameLen = unpack('n', substr($this->body, $offset, 2))[1];
            $offset += 2;
            $name = substr($this->body, $offset, $nameLen);
            $offset += $nameLen;

            // Length of attribute value as a short, followed by the value.
            $valueLenPos = $offset;
            $valueLen = unpack('n', substr($this->body, $offset, 2))[1];
            $offset += 2;
            $valueEnd = $offset + $valueLen;

            if ($name === $attrName && ($tag === Types::URI || $tag === Types::URISCHEME)) {
                $this->body = substr($this->body, 0, $valueLenPos)
                            . pack('n', strlen($newUri))
                            . $newUri
                            . substr($this->body, $valueEnd);

                return true;
            }

            $offset = $valueEnd;
        }

        return false;
    }

    /**
     * Extracts the document from the IPP Payload and saves it to a temporary file.
     *
     * @return string
     */
    protected function saveDocumentAsTemporaryFile(): ?string
    {
        if ($this->temporaryFileName !== null) {
            return $this->temporaryFileName;
        }

        $ippRequestPayload = new IPPPayload();
        $ippRequestPayload->decode($this->body);

        // obray's IPP library makes the document private (which is annoying).
        $reflectionClass = new \ReflectionClass('\obray\ipp\transport\IPPPayload');
        $documentProperty = $reflectionClass->getProperty('document');
        $document = $documentProperty->getValue($ippRequestPayload);

        // If the job begins with PJL magic, we need to trim that off and just save the PDF.
        if (str_starts_with($document, chr(0x1B) . '%-12345X')) {
            // Skip over the '@PJL ENTER LANGUAGE ...'
            \Log::debug('Printing: The document appears to be begin with a PJL header.');
            $offset = strpos($document, '@PJL ENTER LANGUAGE ');
            $offset = strpos($document, chr(0x0A), $offset);
            \Log::debug('Printing: ... skipping to offset ' . $offset);
            $document = substr($document, $offset + 1);
        }

        $temporaryFile = tempnam('/tmp', 'hms_gs_');
        file_put_contents($temporaryFile, $document);

        $this->temporaryFileName = $temporaryFile;

        return $temporaryFile;
    }

    /**
     * Obtain a handful of bytes from the beginning of the temporary file.
     *
     * @param int $max
     *
     * @return string|null
     */
    public function getTemporaryFileBytes($max = 16): ?string
    {
        if ($this->temporaryFileName) {
            return file_get_contents($this->temporaryFileName, false, null, 0, $max);
        }

        return null;
    }

    /**
     * Identifies the type of document and returns its mime type.
     *
     * @return string|null
     */
    public function determineDocumentMimeType(): ?string
    {
        $this->saveDocumentAsTemporaryFile();
        $header = $this->getTemporaryFileBytes();

        if (str_starts_with($header, '%PDF-')) {
            return 'application/pdf';
        }

        if (str_starts_with($header, '%!PS-Adobe')) {
            return 'application/postscript';
        }

        if (str_starts_with($header, 'RaS2') || str_starts_with('RaSt') || str_starts_with('RaS3')) {
            return 'application/vnd.cups-raster';
        }

        return null;
    }

    public function rasterToPdf($temporaryFile)
    {
        // Symfony\Process v8 supports `inheritStdio` which would allow use to provide streams for the input and output... For now though...
        \Log::debug('Printing: Converting pwg raster to pdf');

        $raster2pdf = config('hms.printers.filters.raster2pdf', 'raster2pdf');
        $process = new Process([$raster2pdf, $temporaryFile]);
        $process->run();
        $process->wait();
    }

    /**
     * Determines the page size and whether each page is colour or black/white.
     * Updates the referenced $printerJob.
     *
     * @param PrinterJob $printerJob
     *
     * @return PrinterJob
     */
    public function determinePageUsage(&$printerJob)
    {
        $temporaryFile = $this->saveDocumentAsTemporaryFile();
        $mime = $this->determineDocumentMimeType();
        if ($mime == 'application/vnd.cups-raster') {
            $this->rasterToPdf($temporaryFile);
        }

        $ghostscript = new Ghostscript([
            'quiet' => false,
        ]);

        $inkCoverageOutput = null;
        $pageSize = 'A4';

        try {
            $inkCoverage = $ghostscript->createInkcovDevice();
            $process = $inkCoverage->createProcess($temporaryFile);
            $process->start();
            $process->wait();
            $inkCoverageOutput = $process->getOutput();
            \Log::debug($inkCoverageOutput);
        } catch (\Exception $e) {
            \Log::warning('Printing: Failed to determine ink coverage.');

            return $printerJob;
        }

        try {
            $pdfinfo = config('hms.printers.filters.pdfinfo', 'pdfinfo');

            $process = new Process([$pdfinfo, $temporaryFile]);
            $process->run();
            $process->wait();
            $pageSizeOutput = explode(PHP_EOL, $process->getOutput());

            foreach ($pageSizeOutput as $line) {
                if (! str_starts_with($line, 'Page size:')) {
                    continue;
                }

                preg_match('/.*\((.*)\)$/', $line, $matches);
                if (count($matches) == 2) {
                    $pageSize = strtoupper($matches[1]);
                    \Log::debug('Printing: Page size determined to be ' . $pageSize);
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Printing: Failed to identify page size.');
            \Log::debug($e);

            return $printerJob;
        }

        $cmyk = preg_grep('/CMYK OK$/', explode(PHP_EOL, $inkCoverageOutput));

        $bwPages = 0;
        $colourPages = 0;
        foreach ($cmyk as $page) {
            preg_match('/ ([0-9\.]{7})  ([0-9\.]{7})  ([0-9\.]{7})  ([0-9\.]{7}) /', $page, $cmykCoverage);
            if (sizeof($cmykCoverage) != 5) {
                throw new Exception('GhostScript CMYK Formatting issue');
            }

            $cyanCoverage = (float) $cmykCoverage[1];
            $magentaCoverage = (float) $cmykCoverage[2];
            $yellowCoverage = (float) $cmykCoverage[3];
            $blackCoverage = (float) $cmykCoverage[4];

            if ($cyanCoverage == $magentaCoverage &&
                $magentaCoverage == $yellowCoverage &&
                $yellowCoverage == $blackCoverage) {
                $bwPages++;
            } elseif ($cyanCoverage > 0 || $magentaCoverage > 0 || $yellowCoverage > 0) {
                $colourPages++;
            } else {
                $bwPages++;
            }
        }

        if ($pageSize == 'A3' || $pageSize == 'LEDGER' || $pageSize == 'TABLOID') {
            $printerJob->setPagesA3Black($bwPages);
            $printerJob->setPagesA3Colour($colourPages);
        } else {
            $printerJob->setPagesA4Black($bwPages);
            $printerJob->setPagesA4Colour($colourPages);
        }

        return $printerJob;
    }

    /**
     * Retreives the current body.
     *
     * @return string|null
     */
    public function getBody(): ?string
    {
        return $this->body;
    }

    /**
     * Deletes the temporary file.
     *
     * @return void
     */
    public function cleanup(): void
    {
        if (! $this->temporaryFileName) {
            return;
        }

        unlink($this->temporaryFileName);
        $this->temporaryFileName = null;
    }
}
