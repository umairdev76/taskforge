<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskOverdueNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public Task $task;
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $dueDate = $this->task->due_date?->format('Y-m-d') ?? 'N/A';
        $projectName = $this->task->project?->name ?? 'N/A';

        return (new MailMessage)
            ->subject('Task Overdue: ' . $this->task->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('The following task is overdue:')
            ->line('Task: ' . $this->task->title)
            ->line('Project: ' . $projectName)
            ->line('Due Date: ' . $dueDate)
            ->action('View Task', url('/tasks/' . $this->task->id))
            ->line('Please take necessary action.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
