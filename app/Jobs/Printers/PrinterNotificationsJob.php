<?php

namespace App\Jobs\Printers;

use Exception;
use HMS\Entities\Profile;
use HMS\Entities\Role;
use HMS\Helpers\Discord;
use HMS\Repositories\Printers\PrinterRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PrinterNotificationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $printerRepository;

    protected $subscriptions = [];

    protected $last = null;

    protected function subscribeAll()
    {
        $printers = $this->printerRepository->findAll();

        foreach ($printers as $printer) {
            Log::info('Subscribed to ' . $printer->getPrinterName());
            $subscription = $printer->ippNotifySubscribe();
            $this->subscriptions[] = $subscription;
        }
    }

    protected function pollAll()
    {
        foreach ($this->subscriptions as $subscription) {
            $notifications = $subscription->getNotifications(1, $this->last);
            if ($notifications->eventNotificationAttributes) {
                $eventAttributes = reset($notifications->eventNotificationAttributes);
                $this->handleNotification($eventAttributes);
            }


        }
    }

    protected function handleNotification($eventAttributes)
    {
        if ($eventAttributes->has('notify-text')) {
            \Log::info($eventAttributes->{'notify-text'}->getAttributeValue());
        }

        if ($eventAttributes->has('notify-sequence-number')) {
            $this->last = $eventAttributes->{'notify-sequence-number'}->getAttributeValue();
            \Log::info("sequence number now " . $this->last);
        }
    }

    /**
     * Execute the job.
     *
     * @param ProfileRepository $profileRepository
     * @param RoleRepository $roleRepository
     *
     * @return void
     */
    public function handle(
        PrinterRepository $printerRepository
    ) {
        $this->printerRepository = $printerRepository;

        $this->subscribeAll();

        while (true) {
            $this->pollAll();

            sleep(5);
        }
    }

}
