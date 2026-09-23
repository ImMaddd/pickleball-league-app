<?php

namespace App\Notifications;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamPartnerInviteNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Registration $registration,
        public User $inviter
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'registration_id' => $this->registration->id,
            'tournament_id' => $this->registration->tournament_id,
            'tournament_name' => $this->registration->tournament->name ?? 'Pickleball Tournament',
            'category' => $this->registration->category,
            'inviter_id' => $this->inviter->id,
            'inviter_name' => $this->inviter->name,
            'message' => "{$this->inviter->name} invited you to play doubles in {$this->registration->category} for {$this->registration->tournament->name}!",
            'created_at' => now()->toIso8601String(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $tournamentName = $this->registration->tournament->name ?? 'Pickleball Championship';
        return (new MailMessage)
            ->subject("Doubles Partner Invitation: {$tournamentName}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->inviter->name} has invited you to be their doubles partner in the **{$this->registration->category}** category for **{$tournamentName}**.")
            ->action('Respond to Invitation', url('/dashboard'))
            ->line('Log in to your Player Dashboard to accept or decline.');
    }
}
