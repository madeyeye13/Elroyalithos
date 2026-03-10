<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\BlogComment;
use App\Models\BlogPost;

class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public BlogComment $comment,
        public BlogPost $blogPost
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Comment on: ' . $this->blogPost->title)
            ->line('A new comment has been posted on your blog post.')
            ->line('**Post:** ' . $this->blogPost->title)
            ->line('**Author:** ' . $this->comment->author_name)
            ->line('**Email:** ' . $this->comment->author_email)
            ->line('**Comment:** ' . substr($this->comment->content, 0, 100) . '...')
            ->action('Moderate Comment', url('/admin/blog-comments/' . $this->comment->id))
            ->line('Please review and approve/reject this comment.');
    }
}
