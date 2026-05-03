<?php

namespace App\Jobs\Printers;

use Exception;
use HMS\Entities\Printers\PrinterJobStatus;
use HMS\Entities\Snackspace\Transaction;
use HMS\Entities\Snackspace\TransactionState;
use HMS\Entities\Snackspace\TransactionType;
use HMS\Repositories\Printers\PrinterRepository;
use HMS\Repositories\Printers\PrinterJobRepository;
use HMS\Repositories\Snackspace\TransactionRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use obray\ipp\enums\JobState as IPPJobState;

class PrinterJobChecksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     *
     * @param PrinterJobRepository $printerJobRepository
     * @param TransactionRepository $transactionRepository
     *
     * @return void
     */
    public function handle(
        PrinterJobRepository $printerJobRepository,
        TransactionRepository $transactionRepository
    ) {
        $printerJobs = $printerJobRepository->findByStatus(PrinterJobStatus::SENT);

        foreach ($printerJobs as $printerJob) {
            $ippResponse = $printerJob->getIppJobAttributes();
            $jobAttributes = reset($ippResponse->jobAttributes);

            $state = $jobAttributes->{'job-state'}->getAttributeValue();

            if ($state === IPPJobState::COMPLETED) {
                $printerJob->setStatus(PrinterJobStatus::COMPLETE);
                $printerJobRepository->save($printerJob);

                $transaction = new Transaction($printerJob->getUser(), -$printerJob->getCost(), TransactionState::COMPLETE)
                    ->setType(TransactionType::PRINTING)
                    ->setDescription($printerJob);
                $transactionRepository->saveAndUpdateBalance($transaction);
            }

            if ($state === IPPJobState::CANCELED || $state === IPPJobState::ABORTED) {
                $printerJob->setStatus(PrinterJobStatus::FAILED);
                $printerJobRepository->save($printerJob);
            }
        }
    }
}
