<?php

namespace App\Notifications\Tools;

use App\Notifications\NotificationSensitivityInterface;
use App\Notifications\NotificationSensitivityType;
use HMS\Entities\Tools\MaintenanceLogEntry;
use HMS\Entities\Tools\Tool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Discord\DiscordChannel;
use NotificationChannels\Discord\DiscordMessage;

class ToolMaintenanceLogged extends Notification implements ShouldQueue, NotificationSensitivityInterface
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param Tool $tool
     *
     * @return void
     */
    public function __construct(
        protected Tool $tool,
        protected MaintenanceLogEntry $maintenanceLogEntry
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = [];
        if (config('services.discord.token')) {
            $channels[] = DiscordChannel::class;
        }

        return $channels;
    }

    /** Format the notification for Discord.
     *
     * @param mixed $notifiable
     *
     * @return DiscordMessage
     */
    public function toDiscord($notifiable)
    {
        $url = route('tools.maintenance', $this->tool->getId());

        $description = $this->maintenanceLogEntry->getComment();
        if (strlen($description) > 40) {
            $description = substr($description, 0, 40) . '...';
        }

        $embed = [
            'title' => '🛠️ Maintenance Logged: ' . $this->tool->getDisplayName(),
            'url' => $url,
            'description' => $description,
            'fields' => [
                [
                    'name' => 'Maintainer',
                    'value' => $this->maintenanceLogEntry->getMaintainer()->getFullName(),
                ],
            ],
        ];

        return (new DiscordMessage())->embed($embed);
    }

    /**
     * Returns the sensitivity for notification routing to
     * Discord. e.g. whether it should go to the private or public
     * team channel.
     *
     * @return string
     */
    public function getDiscordSensitivity()
    {
        return NotificationSensitivityType::PRIVATE;
    }
}
