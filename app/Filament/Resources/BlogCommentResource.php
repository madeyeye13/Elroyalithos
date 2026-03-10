<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogCommentResource\Pages;
use App\Models\BlogComment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class BlogCommentResource extends Resource
{
    protected static ?string $model = BlogComment::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Blog Management';
    protected static ?string $navigationLabel = 'Comments';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('blog_post_id')
                    ->relationship('post', 'title')
                    ->required()
                    ->disabled(),
                Forms\Components\TextInput::make('author_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('author_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('author_website')
                    ->url()
                    ->maxLength(255),
                Forms\Components\Textarea::make('content')
                    ->required()
                    ->rows(4),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'spam' => 'Spam',
                        'rejected' => 'Rejected',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('post.title')
                    ->label('Blog Post')
                    ->limit(30)
                    ->searchable(),
                Tables\Columns\TextColumn::make('author_name')
                    ->searchable()
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->parent_id) {
                            return '↳ ' . $state; // Reply indicator
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('author_email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('content')
                    ->limit(50)
                    ->searchable()
                    ->wrap(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'spam',
                        'secondary' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('replies_count')
                    ->counts('replies')
                    ->label('Replies'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'spam' => 'Spam',
                        'rejected' => 'Rejected',
                    ]),
                Tables\Filters\Filter::make('top_level')
                    ->label('Only Main Comments')
                    ->query(fn (Builder $query): Builder => $query->whereNull('parent_id')),
                Tables\Filters\Filter::make('replies')
                    ->label('Only Replies')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('parent_id')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Action::make('reply')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('info')
                    ->visible(fn (BlogComment $record) => $record->parent_id === null)
                    ->form([
                        Forms\Components\Textarea::make('reply_content')
                            ->label('Your Reply')
                            ->required()
                            ->rows(4)
                            ->placeholder('Write your admin reply here...'),
                    ])
                    ->action(function (BlogComment $record, array $data) {
                        $reply = BlogComment::create([
                            'blog_post_id' => $record->blog_post_id,
                            'parent_id' => $record->id,
                            'user_id' => auth()->id(),
                            'author_name' => auth()->user()->name . ' (Admin)',
                            'author_email' => auth()->user()->email,
                            'content' => $data['reply_content'],
                            'status' => 'approved', // Auto-approve admin replies
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                        ]);

                        Notification::make()
                            ->title('Reply posted successfully')
                            ->success()
                            ->send();
                    }),
                Action::make('approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (BlogComment $record) => $record->status === 'pending')
                    ->action(function (BlogComment $record) {
                        $record->update(['status' => 'approved']);
                        Notification::make()
                            ->title('Comment approved')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (BlogComment $record) => in_array($record->status, ['pending', 'approved']))
                    ->action(function (BlogComment $record) {
                        $record->update(['status' => 'rejected']);
                        Notification::make()
                            ->title('Comment rejected')
                            ->success()
                            ->send();
                    }),
                Action::make('mark_spam')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('warning')
                    ->visible(fn (BlogComment $record) => $record->status !== 'spam')
                    ->action(function (BlogComment $record) {
                        $record->update(['status' => 'spam']);
                        Notification::make()
                            ->title('Comment marked as spam')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('approve')
                        ->action(function ($records) {
                            $records->each->update(['status' => 'approved']);
                        }),
                    Tables\Actions\BulkAction::make('reject')
                        ->action(function ($records) {
                            $records->each->update(['status' => 'rejected']);
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogComments::route('/'),
            'create' => Pages\CreateBlogComment::route('/create'),
            'edit' => Pages\EditBlogComment::route('/{record}/edit'),
            'view' => Pages\ViewBlogComment::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() > 0 ? 'warning' : null;
    }
}