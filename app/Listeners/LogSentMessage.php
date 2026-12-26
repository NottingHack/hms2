<?php

namespace App\Listeners;

use HMS\Entities\Email;
use HMS\Repositories\EmailRepository;
use HMS\Repositories\RoleRepository;
use HMS\Repositories\UserRepository;
use Illuminate\Mail\Events\MessageSent;
use Symfony\Component\Mime\Email as MimeEmail;

class LogSentMessage
{
    /**
     * @var EmailRepository
     */
    protected $emailRepository;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var RoleRepository
     */
    protected $roleRepository;

    /**
     * Create the event listener.
     *
     * @param EmailRepository $emailRepository
     * @param UserRepository $userRepository
     * @param RoleRepository $roleRepository
     *
     * @return void
     */
    public function __construct(
        EmailRepository $emailRepository,
        UserRepository $userRepository,
        RoleRepository $roleRepository
    ) {
        $this->emailRepository = $emailRepository;
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
    }

    /**
     * Handle the event.
     *
     * @param MessageSent $event
     *
     * @return void
     */
    public function handle(MessageSent $event)
    {
        $originalMessage = $event->sent->getOriginalMessage();
        if (! $originalMessage instanceof MimeEmail) {
            return;
        }

        // grab the various bits of info from the Symfony Sent Message
        $messageId = $event->sent->getMessageId();

        $toAddresses = collect($originalMessage->getTo())
            ->mapWithKeys(fn ($a, $k) => [$a->getAddress() => $a->getName() ?: null])
            ->toArray();
        $subject = $originalMessage->getSubject();

        $body = $originalMessage->getHtmlBody();
        if (! is_string($body)) {
            return;
        }

        $fullString = $this->withoutAttachmentContent($originalMessage)->toString();

        $email = new Email($toAddresses, $subject, $body, $fullString, $messageId);

        // now work out the asscications for the users / roles
        foreach ($toAddresses as $address => $name) {
            if ($role = $this->roleRepository->findOneByEmail($address)) {
                $email->setRole($role);
            }
            if ($user = $this->userRepository->findOneByEmail($address)) {
                $email->getUsers()->add($user);
            }
        }

        $this->emailRepository->save($email);
    }

    /**
     * Get a copy of the message to log, that lists any attachments but does not hold their content.
     * They can be large, or contain personal data.
     *
     * @param MimeEmail $message
     *
     * @return MimeEmail
     */
    protected function withoutAttachmentContent(MimeEmail $message): MimeEmail
    {
        if (empty($message->getAttachments())) {
            return $message;
        }

        $copy = (new MimeEmail(clone $message->getHeaders()))
            ->text($message->getTextBody())
            ->html($message->getHtmlBody());

        foreach ($message->getAttachments() as $attachment) {
            $copy->attach('Attachment content not logged', $attachment->getFilename(), $attachment->getContentType());
        }

        return $copy;
    }
}
