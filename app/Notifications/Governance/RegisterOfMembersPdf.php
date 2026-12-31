<?php

namespace App\Notifications\Governance;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Deliberately not ShouldQueue. It is sent from EmailRegisterOfMembersJob, and queueing it
 * would put the whole register, which is members personal data, into the queue payload.
 */
class RegisterOfMembersPdf extends Notification
{
    /**
     * Create a new notification instance.
     *
     * @param string $pdf PDF file content
     */
    public function __construct(protected string $pdf)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $date = today()->toDateString();

        return (new MailMessage)
            ->subject('Register of Members as of ' . $date)
            ->greeting('Hello ' . $notifiable->getFirstname() . ',')
            ->line('The Register of Members you requested from HMS is attached as a PDF.')
            ->line(
                'It contains the personal data of current and former members. '
                . 'Please store it securely, and delete it once you no longer need it.'
            )
            ->attachData(
                $this->pdf,
                'register-of-members-' . $date . '.pdf',
                ['mime' => 'application/pdf']
            );
    }
}
