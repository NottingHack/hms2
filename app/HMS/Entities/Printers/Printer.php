<?php

namespace HMS\Entities\Printers;

use Carbon\Carbon;
use Firebase\JWT\JWT;
use HMS\Entities\User;
use HMS\Traits\Entities\Timestampable;
use obray\ipp\Printer as IPPPrinter;

class Printer
{
    use Timestampable;

    /**
     * @var int
     */
    protected $printerId;

    /**
     * @var string printerName The frendly name of the printer
     */
    protected $printerName;

    /**
     * @var null|string ippUri The ipps:// or ipp:// address of the printer
     */
    protected $ippUri;

    /**
     * @var string
     */
    protected $ippUsername;

    /**
     * @var string
     */
    protected $ippPassword;

    /**
     * @var int costA4Black The cost in pence per black and white A4 sheet
     */
    protected $costA4Black;

    /**
     * @var int costA4Colour The cost in pence per colour A4 sheet
     */
    protected $costA4Colour;

    /**
     * @var int costA3Black The cost in pence per black and white A3 sheet
     */
    protected $costA3Black;

    /**
     * @var int costA3Colour The cost in pence per colour A3 sheet
     */
    protected $costA3Colour;

    /**
     * @var string
     */
    protected $permissionName;

    /**
     * @var Carbon
     */
    protected $deletedAt;

    /**
     * @var Carbon
     */
    protected $updatedAt;

    /**
     * @var Carbon
     */
    protected $createdAt;

    /**
     * @var IPPPrinter
     */
    protected $ippPrinter;

    /**
     * Get the printer's id.
     *
     * @return int
     */
    public function getPrinterId(): ?int
    {
        return $this->printerId;
    }

    /**
     * Get the printer's name.
     *
     * @return string
     */
    public function getPrinterName(): ?string
    {
        return $this->printerName;
    }

    /**
     * Set the printer's name.
     *
     * @param string $printerName
     *
     * @return self
     */
    public function setPrinterName(string $printerName): self
    {
        $this->printerName = $printerName;

        return $this;
    }

    /**
     * Get the IPP URI which requests are forwarded to.
     *
     * @return string
     */
    public function getIppUri(): ?string
    {
        return $this->ippUri;
    }

    /**
     * Set the IPP URI which requests are forwarded to.
     *
     * @param string $ippUri
     *
     * @return self
     */
    public function setIppUri(string $ippUri): self
    {
        $this->ippUri = $ippUri;

        return $this;
    }

    /**
     * Get the username for connecting to the remote printer.
     * (This is a bit pointless currently, but maybe one day useful).
     *
     * @return string
     */
    public function getIppUsername(): string
    {
        return config('hms.printers.ipp.username');
    }

    /**
     * Get the password for connecting to the remote printer.
     * (This is a bit pointless currently, but maybe one day useful).
     *
     * @return string
     */
    public function getIppPassword(): string
    {
        return config('hms.printers.ipp.password');
    }

    /**
     * Get the cost in pence for an A4 Black/White impression.
     *
     * @return int|null
     */
    public function getCostA4Black(): ?int
    {
        return $this->costA4Black;
    }

    /**
     * Set the cost in pence for an A4 Black/White impression.
     *
     * @param int $costA4Black
     *
     * @return self
     */
    public function setCostA4Black($costA4Black): self
    {
        $this->costA4Black = $costA4Black;

        return $this;
    }

    /**
     * Get the cost in pence for an A4 Colour impression.
     *
     * @return int|null
     */
    public function getCostA4Colour(): ?int
    {
        return $this->costA4Colour;
    }

    /**
     * Set the cost in pence for an A4 Colou impression.
     *
     * @param int $costA4Colour
     *
     * @return self
     */
    public function setCostA4Colour($costA4Colour): self
    {
        $this->costA4Colour = $costA4Colour;

        return $this;
    }

    /**
     * Get the cost in pence for an A3 Black/White impression.
     *
     * @return int|null
     */
    public function getCostA3Black(): ?int
    {
        return $this->costA3Black;
    }

    /**
     * Set the cost in pence for an A3 Black/White impression.
     *
     * @param int $costA3Black
     *
     * @return self
     */
    public function setCostA3Black($costA3Black): self
    {
        $this->costA3Black = $costA3Black;

        return $this;
    }

    /**
     * Get the cost in pence for an A3 Colour impression.
     *
     * @return int|null
     */
    public function getCostA3Colour(): ?int
    {
        return $this->costA3Colour;
    }

    /**
     * Set the cost in pence for an A3 Colou impression.
     *
     * @param int $costA3Colour
     *
     * @return self
     */
    public function setCostA3Colour($costA3Colour): self
    {
        $this->costA3Colour = $costA3Colour;

        return $this;
    }

    /**
     * Gets the printer's permission name.
     *
     * @return null|string
     */
    public function getPermissionName(): ?string
    {
        return $this->permissionName;
    }

    /**
     * Sets the printer's permission name.
     *
     * @param string $permissionName
     *
     * @return self
     */
    public function setPermissionName($permissionName): self
    {
        $this->permissionName = $permissionName;

        return $this;
    }

    /**
     * Get the JWT for a user/printer pair.
     * This will be appended to `/ipp/print/`.
     *
     * @param User $user
     *
     * @return string
     */
    public function getUserEndpoint(User $user): string
    {
        $payload = [
            'u' => $user->getId(),
            'p' => $this->printerId,
        ];

        $key = config('hms.printers.key');

        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * Get an instance of IPPPrinter for this printer.
     *
     * @return IPPPrinter
     */
    public function getIppPrinter(): IPPPrinter
    {
        if ($this->ippPrinter) {
            return $this->ippPrinter;
        }

        $curlOptions = config('hms.printers.ipp.curlOptions');
        $this->ippPrinter = new IPPPrinter($this->getIppUri(), $this->getIppUsername(), $this->getIppPassword(), $curlOptions);

        return $this->ippPrinter;
    }

    /**
     * Forward an IPP Payload to the 'actual' printer.
     *
     * @param string $body
     *
     * @return string
     */
    public function forward($body): string
    {
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/ipp',
                'content' => $body,
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ];

        $context = stream_context_create($options);

        $fp = fopen($this->ippUri, 'r', false, $context);
        $response = '';
        while (! feof($fp)) {
            $response .= fread($fp, 1024);
        }
        fclose($fp);

        return $response;
    }
}
