<?php

namespace App\Http\Controllers\Api\Phones;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use HMS\Entities\Phones\CallDataRecord;
use HMS\Entities\Phones\CallDispositionType;
use HMS\Entities\Phones\ExtensionType;
use HMS\Repositories\Phones\CallDataRecordRepository;
use HMS\Repositories\Phones\PhoneExtensionRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AsteriskController extends Controller
{
    /**
     * @var PhoneExtensionRepository
     */
    protected $phoneExtensionRepository;

    /**
     * @var CallDataRecordRepository
     */
    protected $callDataRecordRepository;

    /**
     * Create a new Asterisk Controller instance.
     *
     * @param PhoneExtensionRepository $phoneExtensionrepository
     * @param CallDataRecordRepository $callDataRecordRepository
     */
    public function __construct(
        PhoneExtensionRepository $phoneExtensionRepository,
        CallDataRecordRepository $callDataRecordRepository
    ) {
        $this->phoneExtensionRepository = $phoneExtensionRepository;
        $this->callDataRecordRepository = $callDataRecordRepository;

        $this->middleware('feature:phones');
    }

    /**
     * Obtain DECT/POTS extension mappings.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function dialplan(Request $request)
    {
        $extensions = $this->phoneExtensionRepository->paginateAll(1000);

        $simplified = [];
        foreach ($extensions as $extension) {
            if (! $extension->getMappedNumber()) {
                continue;
            }

            $simplified[] = [
                'extension' => $extension->getExtension(),
                'target' => $extension->getMappedNumber(),
            ];
        }

        return response()->json($simplified, Response::HTTP_OK);
    }

    /**
     * Obtain SIP/WebRTC extensions and their passwords.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function sipExtensions(Request $request)
    {
        $extensions = $this->phoneExtensionRepository->paginateAll(1000);

        $simplified = [];
        foreach ($extensions as $extension) {
            if ($extension->getType() !== ExtensionType::SIP && $extension->getType() !== ExtensionType::WEBRTC) {
                continue;
            }

            $simplified[] = [
                'extension' => $extension->getExtension(),
                'password' => $extension->getSipPassword(),
                'type' => $extension->getType(),
            ];
        }

        return response()->json($simplified, Response::HTTP_OK);
    }

    /**
     * Map an extension to a specific handset / line.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function mapExtension(Request $request)
    {
        $validated = $request->validate([
            'extension' => 'required|numeric',
            'target' => 'required|numeric',
        ]);

        $extension = $this->phoneExtensionRepository->findOneByExtension($validated['extension']);
        if (! $extension) {
            return response()->json([
                'error' => 'Extension not found',
            ], Response::HTTP_NOT_FOUND);
        }

        if ($extension->getMappedNumber()) {
            return response()->json([
                'error' => 'Extension already mapped to handset or line',
            ], Response::HTTP_NOT_ACCEPTABLE);
        }

        if ($extension->getType() != ExtensionType::DECT && $extension->getType() != ExtensionType::POTS) {
            return response()->json([
                'error' => 'Target number is not acceptable',
            ], 406);
        }

        $extension->setMappedNumber($validated['target']);
        $this->phoneExtensionRepository->save($extension);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function callDataReport(Request $request)
    {
        $validated = $request->validate([
            'Event' => 'required|string',
            'Source' => 'nullable|string', // ConfBridge will do this
            'Destination' => 'required|string',
            'StartTime' => 'required|date_format:Y-m-d H:i:s',
            'AnswerTime' => 'nullable|date_format:Y-m-d H:i:s',
            'EndTime' => 'required|date_format:Y-m-d H:i:s',
            'Duration' => 'required|integer',
            'BillableSeconds' => 'required|integer',
            'Disposition' => 'string|uppercase',
        ]);

        if ($validated['Event'] !== 'Cdr') {
            return response()->json(null, Response::HTTP_NOT_ACCEPTABLE);
        }

        if ($validated['Destination'] === 's' || ! $validated['Source']) {
            return response()->json(null, Response::HTTP_NOT_ACCEPTABLE);
        }

        $record = new CallDataRecord()
            ->setSource($validated['Source'])
            ->setDestination($validated['Destination'])
            ->setStartDateTime(new Carbon($validated['StartTime']))
            ->setAnsweredDateTime($validated['AnswerTime'] ? new Carbon($validated['AnswerTime']) : null)
            ->setEndDateTime(new Carbon($validated['EndTime']))
            ->setDurationSeconds((int) $validated['Duration'])
            ->setBillableSeconds((int) $validated['BillableSeconds'])
            ->setDisposition(CallDispositionType::STRING_TYPES[$validated['Disposition']]);

        $this->callDataRecordRepository->save($record);

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
