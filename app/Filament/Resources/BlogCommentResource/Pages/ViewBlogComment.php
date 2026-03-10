<?php

namespace App\Filament\Resources\BlogCommentResource\Pages;

use App\Filament\Resources\BlogCommentResource;
use App\Models\BlogComment;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;

class ViewBlogComment extends ViewRecord
{
    protected static string $resource = BlogCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('reply')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('info')
                ->visible(fn () => $this->record->parent_id === null)
                ->form([
                    Forms\Components\Textarea::make('reply_content')
                        ->label('Your Reply')
                        ->required()
                        ->rows(4)
                        ->placeholder('Write your admin reply here...'),
                ])
                ->action(function (array $data) {
                    $reply = BlogComment::create([
                        'blog_post_id' => $this->record->blog_post_id,
                        'parent_id' => $this->record->id,
                        'user_id' => auth()->id(),
                        'author_name' => auth()->user()->name . ' (Admin)',
                        'author_email' => auth()->user()->email,
                        'content' => $data['reply_content'],
                        'status' => 'approved',
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ]);

                    Notification::make()
                        ->title('Reply posted successfully')
                        ->success()
                        ->send();

                    // Refresh the page to show the new reply
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),
            Actions\Action::make('approve')
                ->icon('heroicon-o-check')
                ->color('success')
                ->visible(fn () => $this->record->status === 'pending')
                ->action(function () {
                    $this->record->update(['status' => 'approved']);
                    Notification::make()
                        ->title('Comment approved')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('reject')
                ->icon('heroicon-o-x-mark')
                ->color('danger')
                ->visible(fn () => in_array($this->record->status, ['pending', 'approved']))
                ->action(function () {
                    $this->record->update(['status' => 'rejected']);
                    Notification::make()
                        ->title('Comment rejected')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Comment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('post.title')
                            ->label('Blog Post'),
                        Infolists\Components\TextEntry::make('author_name')
                            ->label('Author'),
                        Infolists\Components\TextEntry::make('author_email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('author_website')
                            ->label('Website')
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab(),
                        Infolists\Components\TextEntry::make('content')
                            ->label('Comment')
                            ->prose(),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'spam' => 'danger',
                                'rejected' => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Posted')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP Address'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Replies')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('replies')
                            ->schema([
                                Infolists\Components\TextEntry::make('author_name')
                                    ->label('Author'),
                                Infolists\Components\TextEntry::make('content')
                                    ->label('Reply')
                                    ->prose(),
                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'spam' => 'danger',
                                        'rejected' => 'gray',
                                    }),
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Posted')
                                    ->since(),
                            ])
                            ->columns(2)
                    ])
                    ->visible(fn () => $this->record->replies()->count() > 0),
            ]);
    }
}