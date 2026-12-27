<?php

namespace HMS\Prometheus\Collectors\Phones;

use HMS\Entities\Phones\CallDataRecord;
use HMS\Entities\Phones\CallDispositionType;
use HMS\Entities\Phones\ExtensionCategory;
use HMS\Entities\Phones\ExtensionType;
use HMS\Repositories\Phones\CallDataRecordRepository;
use HMS\Repositories\Phones\PhoneExtensionRepository;
use Spatie\Prometheus\Collectors\Collector;
use Spatie\Prometheus\Facades\Prometheus;

class PhoneCollector implements Collector
{
    public function register(): void
    {
        Prometheus::addGauge('Call time by extension in seconds')
            ->name('phones_cdr_duration_total')
            ->helpText('Total call duration by extension')
            ->label('extension')
            ->value(fn () => app()->call([$this, 'getDurationTotals']));

        Prometheus::addGauge('Average answer time by extension in seconds')
            ->name('phones_cdr_answer_time')
            ->helpText('Average answer time by extension')
            ->label('extension')
            ->value(fn () => app()->call([$this, 'getAnswerTime']));

        Prometheus::addGauge('Count of calls')
            ->name('phones_cdr_call_count')
            ->helpText('A count of the number of calls')
            ->label('extension')->label('direction')
            ->value(fn () => app()->call([$this, 'getCallCounts']));

        Prometheus::addGauge('Count of calls by disposition')
            ->name('phones_cdr_calls_count')
            ->helpText('A count of the number of calls by disposition')
            ->label('disposition')
            ->value(fn () => app()->call([$this, 'getDispositionCounts']));

        Prometheus::addGauge('Count of extensions')
            ->name('phones_extensions_count')
            ->helpText('Total number of registered extensions')
            ->label('key')
            ->label('value')
            ->value(fn () => app()->call([$this, 'getExtensionCount']));
    }

    public function getDurationTotals (
        PhoneExtensionRepository $phoneExtensionRepository,
        CallDataRecordRepository $callDataRecordRepository
    ) {
        $values = [];

        foreach ($phoneExtensionRepository->findAll() as $extension) {
            $values[] = [
                $callDataRecordRepository->sumOutgoingByNumber($extension->getExtension()),
                [ $extension->getExtension() ],
            ];
        }

        return $values;
    }

    public function getAnswerTime (
        PhoneExtensionRepository $phoneExtensionRepository,
        CallDataRecordRepository $callDataRecordRepository
    ) {
        $values = [];

        foreach ($phoneExtensionRepository->findAll() as $extension) {
            $values[] = [
                $callDataRecordRepository->averageAnswerTimeByNumber($extension->getExtension()),
                [ $extension->getExtension() ],
            ];
        }

        return $values;
    }

    public function getCallCounts (
        PhoneExtensionRepository $phoneExtensionRepository,
        CallDataRecordRepository $callDataRecordRepository
    ) {
        $values = [];

        foreach ($phoneExtensionRepository->findAll() as $extension) {
            $values[] = [
                $callDataRecordRepository->countBySource($extension->getExtension()),
                [ $extension->getExtension(), 'Inbound'],
            ];

            $values[] = [
                $callDataRecordRepository->countByDestination($extension->getExtension()),
                [ $extension->getExtension(), 'Outbound'],
            ];
        }

        return $values;
    }

    public function getDispositionCounts (
        PhoneExtensionRepository $phoneExtensionRepository,
        CallDataRecordRepository $callDataRecordRepository
    ) {
        $values = [];

        foreach (CallDispositionType::STRING_TYPES as $disposition) {
            $values[] = [
                $callDataRecordRepository->countByDisposition($disposition),
                [ CallDispositionType::TYPE_STRINGS[$disposition] ],
            ];
        }

        return $values;
    }

    public function getExtensionCount (
        PhoneExtensionRepository $phoneExtensionRepository
    ) {
        $values = [];

        foreach (ExtensionType::TYPE_STRINGS as $id => $type) {
            $values[] = [
                $phoneExtensionRepository->countByType($id),
                [ 'Type', $type ]
            ];
        }

        foreach (ExtensionCategory::TYPE_STRINGS as $id => $category) {
            $values[] = [
                $phoneExtensionRepository->countByCategory($id),
                [ 'Category', $category ]
            ];
        }

        $values[] = [
            $phoneExtensionRepository->countByHidden(true),
            [ 'Hidden', 'True' ],
        ];

        $values[] = [
            $phoneExtensionRepository->countByHidden(false),
            [ 'Hidden', 'False' ],
        ];

        $passwordTypeCounts = [
            'Plain Text' => 0,
            'SHA-256' => 0,
            'SHA-512-256' => 0,
            'MD5' => 0,
        ];

        foreach ($phoneExtensionRepository->findAll() as $extension) {
            if (! $extension->requiresPassword()) {
                continue;
            }

            $parts = explode(':', $extension->getSipPassword());
            if (count($parts) == 1) {
                $passwordTypeCounts['Plain Text']++;
            } else {
                $passwordTypeCounts[$parts[0]]++;
            }
        }

        foreach($passwordTypeCounts as $type => $count) {
            $values[] = [
                $count,
                [ 'Password Type', $type ],
            ];
        }

        return $values;
    }

}
