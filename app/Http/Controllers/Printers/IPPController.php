<?php

namespace App\Http\Controllers\Printers;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;
use HMS\Entities\Printers\PrinterJobStatus;
use HMS\Entities\User;
use HMS\Helpers\IPPPayloadHelper;
use HMS\Repositories\Printers\PrinterJobRepository;
use HMS\Repositories\Printers\PrinterRepository;
use HMS\Repositories\Snackspace\TransactionRepository;
use HMS\Repositories\UserRepository;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use obray\ipp\OperationAttributes as IPPOperationAttributes;
use obray\ipp\PrinterAttributes as IPPPrinterAttributes;
use obray\ipp\transport\IPPPayload;
use obray\ipp\types\MimeMediaType as IPPMimeMediaType;
use obray\ipp\types\Operation as IPPOperation;

class IPPController extends Controller
{
    /**
     * @var PrinterRepository
     */
    protected $printerRepository;

    /**
     * @var PrinterJobRepository
     */
    protected $printerJobRepository;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var TransactionRepository
     */
    protected $transactionRepository;

    /**
     * Create a new controller instance.
     *
     * @param PrinterRepository $printerRepository
     * @param PrinterJobRepository $printerJobRepository
     * @param UserRepository $userRepository
     * @param TransactionRepository $transactionRepository
     */
    public function __construct(
        PrinterRepository $printerRepository,
        PrinterJobRepository $printerJobRepository,
        UserRepository $userRepository,
        TransactionRepository $transactionRepository,
    ) {
        $this->printerRepository = $printerRepository;
        $this->printerJobRepository = $printerJobRepository;
        $this->userRepository = $userRepository;
        $this->transactionRepository = $transactionRepository;
    }

    /**
     * Create or update a PrinterJob object from the IPP request and response.
     *
     * @param IPPPayload $request
     * @param IPPPayload $response
     * @param Printer $printer
     * @param User $user
     *
     * @return PrinterJob|null
     */
    private function createOrUpdatePrinterJob(IPPPayload $request, IPPPayload $response, Printer $printer, User $user): ?PrinterJob
    {
        $jobName = 'Unknown';

        if ($request) {
            // The job name (if any) is held in the request, and not returned by the server.
            $operationAttributes = $request->operationAttributes;
            if ($operationAttributes->has('job-name')) {
                $jobName = $operationAttributes->{'job-name'}->getAttributeValue();
            }
        }

        // If there are no job attributes, the printer cannot be accessed. We should not create a job and pass on
        // any errors to the client.
        if ($response->jobAttributes) {
            // The Job ID is always in the response.
            $jobAttributes = reset($response->jobAttributes);
            if ($jobAttributes->has('job-id')) {
                $jobId = $jobAttributes->{'job-id'}->getAttributeValue();

                $printerJob = $this->printerJobRepository->findOneByPrinterAndIppJobId($printer, $jobId);

                if (! $printerJob) {
                    $printerJob = new PrinterJob($printer)
                        ->setUser($user)
                        ->setIppJobId($jobId)
                        ->setStatus(PrinterJobStatus::CREATED)
                        ->setJobName($jobName);
                }

                $this->printerJobRepository->save($printerJob);

                return $printerJob;
            }
        }

        return null;
    }

    /**
     * Produce an IPP error payload when an invalid document is provided.
     *
     * @var int
     * @var Printer
     * @var User
     *
     * @return \Illuminate\Http\Response
     */
    private function clientErrorDocumentFormatNotSupported(int $requestId, Printer $printer, User $user)
    {
        $printerAttributes = new IPPPrinterAttributes();
        $printerAttributes->set('printer-is-accepting-jobs', true);
        $printerAttributes->set('printer-state', 0x03); // idle
        $printerAttributes->set('printer-state-reason', 'other');
        $printerAttributes->set('printer-supply-info-uri', route('printing.index'));
        $printerAttributes->set('document-format-supported', new IPPMimeMediaType('application/pdf'));
        $printerAttributes->set('document-format-default', new IPPMimeMediaType('application/pdf'));
        $printerAttributes->set('overrides-supported', false);
        $printerAttributes->set('page-ranges-supported', false);

        $operationAttributes = new IPPOperationAttributes();

        $ippResponsePayload = pack('n', 0x0200); // 2.0
        $ippResponsePayload .= pack('n', 0x040A); // client-error-document-format-not-supported
        $ippResponsePayload .= pack('N', $requestId);
        $ippResponsePayload .= $operationAttributes->encode();
        $ippResponsePayload .= $printerAttributes->encode();

        $ippResponsePayload .= pack('c', 0x03);

        return response($ippResponsePayload, 200)->header('Content-Type', 'application/ipp');
    }

    /**
     * Produce an IPP payload for getting information about the printer.
     *
     * @var int
     * @var Printer
     * @var User
     *
     * @return \Illuminate\Http\Response
     */
    private function getPrinterAttributes(int $requestId, Printer $printer, User $user)
    {
        $statusMessage = 'Insufficient snackspace balance';
        if ($user->getProfile()->getBalance()) {
            $statusMessage = 'User ' . $user->getUsername() . ' - ' . money($user->getProfile()->getBalance(), 'GBP');
        }

        $supportedResolutions = $printer->getIppPrinter()->getSupportedResolutions();
        $supportedMedia = $printer->getIppPrinter()->getSupportedMedia();

        $printerAttributes = new IPPPrinterAttributes();
        $printerAttributes->set('printer-is-accepting-jobs', true);
        $printerAttributes->set('printer-name', $printer->getPrinterName() . ' - ' . $user->getFullName());
        $printerAttributes->set('printer-state', 0x03); // idle
        $printerAttributes->set('printer-state-reason', 'other');
        $printerAttributes->set('printer-state-message', $statusMessage);
        $printerAttributes->set('printer-info', $statusMessage);
        $printerAttributes->set('printer-supply-description', $statusMessage);
        $printerAttributes->set('printer-supply-info-uri', route('printing.index'));
        $printerAttributes->set('printer-uri-supported', route('ipp.user', $printer->getUserEndpoint($user)));
        $printerAttributes->set('document-format-supported', ['image/pwg-raster', 'application/pdf']);
        $printerAttributes->set('document-format-default', 'application/pdf');
        $printerAttributes->set('overrides-supported', false);
        $printerAttributes->set('page-ranges-supported', false);
        $printerAttributes->set('charset-supported', 'utf-8');
        $printerAttributes->set('charset-configured', 'utf-8');
        $printerAttributes->set('compression-supported', 'none');
        $printerAttributes->set('generated-natural-language-supported', 'en-gb');
        $printerAttributes->set('natural-language-configured', 'en-gb');
        $printerAttributes->set('printer-location', $user->getUsername() . ' @ ' . config('branding.space_name', 'HMS'));
        $printerAttributes->set('printer-make-and-model', 'HMS Snackspace Printing for ' . $user->getUsername());
        $printerAttributes->set('printer-up-time', 0);
        $printerAttributes->set('ipp-versions-supported', '2.0');
        $printerAttributes->set('uri-security-supported', 'none');
        $printerAttributes->set('uri-authentication-supported', 'none');
        $printerAttributes->set('operations-supported', [IPPOperation::PRINT_JOB, IPPOperation::CREATE_JOB,  IPPOperation::SEND_DOCUMENT]);
        $printerAttributes->set('printer-resolution-supported', $supportedResolutions);
        $printerAttributes->set('media-supported', $supportedMedia);

        $operationAttributes = new IPPOperationAttributes();

        $ippResponsePayload = pack('n', 0x0200); // 2.0
        $ippResponsePayload .= pack('n', 0x0000); // successful-ok
        $ippResponsePayload .= pack('N', $requestId);
        $ippResponsePayload .= $operationAttributes->encode();
        $ippResponsePayload .= $printerAttributes->encode();

        $ippResponsePayload .= pack('c', 0x03);

        return response($ippResponsePayload, 200)->header('Content-Type', 'application/ipp');
    }

    /**
     * Validate an IPP Create-Job / Print-Job request.
     *
     * @var IPPPayloadHelper
     *
     * @return bool
     */
    private function validateRequest(IPPPayloadHelper &$ippPayloadHelper): bool
    {
        $mime = $ippPayloadHelper->determineDocumentMimeType();
        \Log::debug('Printing: Document mime type determined to be ' . $mime);
        if ($mime !== 'application/pdf' && $mime !== 'application/vnd.cups-raster') {
            $ippPayloadHelper->cleanup();

            return false;
        }

        return true;
    }

    /**
     * Handles / intercepts an incoming IPP request.
     *
     * @var Request $request
     * @var string
     *
     * @return \Illuminate\Http\Response
     */
    public function proxy(Request $request, $jwt)
    {
        $key = config('hms.printers.key', null);
        $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
        $user = $this->userRepository->findOneById((int) $decoded->u);
        $printer = $this->printerRepository->findOneByPrinterId((int) $decoded->p);

        if (! $user || ! $printer) {
            return response('Invalid Printer URL', Response::HTTP_NOT_FOUND);
        }

        if ($user->cannot('printers.' . $printer->getPermissionName() . '.print')) {
            \Log::debug('User ' . $user->getUsername() . ' is not authorised to print on ' . $printer->getPrinterName());
            return response('You do not have permission to use this printer', Response::HTTP_UNAUTHORIZED);
        }

        // A bare minimum request will be Version (2), Operation-ID (2), Request-ID (4), End-of-Attrib (1)
        $requestPayload = $request->getContent();
        if (strlen($requestPayload) < 9) {
            return response(null, 500);
        }
        $operationId = unpack('n', substr($requestPayload, 2, 2))[1];
        $requestId = unpack('N', substr($requestPayload, 4, 4))[1];

        if ($operationId == IPPOperation::GET_PRINTER_ATTRIBUTES || $user->getProfile()->getBalance() <= 0) {
            // We won't pass this to the printer. We want to force PDF documents and return snackspace-related strings.
            return $this->getPrinterAttributes($requestId, $printer, $user);
        }

        \Log::debug('Printing: Inbound request for user ' . $user->getUsername() . ' on ' . $printer->getPrinterName());

        // It is necessary to patch the IPP URI, or CUPS won't know which printer we're referring to.
        $helper = new IPPPayloadHelper($requestPayload, $printer);
        $helper->ippPatchUri($printer->getIppUri());

        $ippRequestPayload = new IPPPayload();
        $ippRequestPayload->decode($requestPayload);

        $response = null;

        if ($operationId == IPPOperation::CREATE_JOB) {
            \Log::debug('Printing: Request is Create-Job');

            $response = $printer->forward($helper->getBody());
            $ippResponsePayload = new IPPPayload();
            $ippResponsePayload->decode($response);

            $printerJob = $this->createOrUpdatePrinterJob($ippRequestPayload, $ippResponsePayload, $printer, $user);
        } elseif ($operationId == IPPOperation::SEND_DOCUMENT || $operationId == IPPOperation::PRINT_JOB) {
            \Log::debug('Printing: Send-Document / Print-Job');

            $response = $printer->forward($helper->getBody());
            $ippResponsePayload = new IPPPayload();
            $ippResponsePayload->decode($response);

            $ok = $this->validateRequest($helper);
            if (! $ok) {
                return $this->clientErrorDocumentFormatNotSupported($requestId, $printer, $user);
            }

            $printerJob = $this->createOrUpdatePrinterJob($ippRequestPayload, $ippResponsePayload, $printer, $user);

            if ($printerJob && $printerJob->getStatus() === PrinterJobStatus::CREATED) {
                $printerJob->setStatus(PrinterJobStatus::SENT);
                $this->printerJobRepository->save($printerJob);
            }

            $helper->determinePageUsage($printerJob);

            $this->printerJobRepository->save($printerJob);
        } else {
            \Log::debug('Printing: unmatched operation ID: 0x' . dechex($operationId));

            $response = $printer->forward($helper->getBody());
        }

        $helper->cleanup();

        // The client will likely begin sending Get-Job-Attributes, which we will continue to proxy, but it is not
        // guaranteed. We'll skip processing those here, and poll our own Get-Job-Attributes in the background.

        return response($response, 200)->header('Content-Type', 'application/ipp');
    }
}
