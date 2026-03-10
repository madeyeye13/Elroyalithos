<?php

// App\Filament\Resources\NewsletterSubscriberResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterSubscriberResource\Pages;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Newsletter Subscribers';

    protected static ?string $navigationGroup = 'Marketing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_active')
                    ->required()
                    ->default(true),
                Forms\Components\DateTimePicker::make('subscribed_at'),
                Forms\Components\DateTimePicker::make('unsubscribed_at'),
                Forms\Components\TextInput::make('ip_address')
                    ->maxLength(45),
                Forms\Components\Textarea::make('user_agent')
                    ->maxLength(500),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subscribed_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('unsubscribed_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All subscribers')
                    ->trueLabel('Active subscribers')
                    ->falseLabel('Inactive subscribers'),
                Tables\Filters\Filter::make('subscribed_this_month')
                    ->query(fn (Builder $query): Builder => $query->where('subscribed_at', '>=', now()->startOfMonth()))
                    ->label('Subscribed this month'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Action::make('unsubscribe')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->action(function (NewsletterSubscriber $record) {
                        $record->unsubscribe();
                        Notification::make()
                            ->title('Subscriber unsubscribed')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (NewsletterSubscriber $record) => $record->is_active),
                Action::make('resubscribe')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (NewsletterSubscriber $record) {
                        $record->resubscribe();
                        Notification::make()
                            ->title('Subscriber reactivated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (NewsletterSubscriber $record) => !$record->is_active),
            ])
            ->headerActions([
                Action::make('send_newsletter')
                    ->label('Send Newsletter')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->form([
                        Forms\Components\TextInput::make('subject')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter newsletter subject'),
                        RichEditor::make('content')
                            ->required()
                            ->placeholder('Write your newsletter content here...')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'h2',
                                'h3',
                            ]),
                        Forms\Components\Select::make('send_method')
                            ->label('Send Method')
                            ->options([
                                'immediate' => 'Send Immediately (for small lists)',
                                'queued' => 'Send via Queue (recommended for large lists)',
                            ])
                            ->default('queued')
                            ->required()
                            ->helperText('Queued sending is recommended for better performance with large subscriber lists.'),
                    ])
                    ->action(function (array $data) {
                        $newsletterService = new NewsletterService();
                        
                        if ($data['send_method'] === 'queued') {
                            $result = $newsletterService->sendNewsletterAsync($data['subject'], $data['content']);
                        } else {
                            $result = $newsletterService->sendNewsletterNow($data['subject'], $data['content']);
                        }
                        
                        if ($result['success']) {
                            Notification::make()
                                ->title($result['message'])
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title($result['message'])
                                ->danger()
                                ->send();
                        }
                    })
                    ->modalHeading('Send Newsletter')
                    ->modalDescription('Send a newsletter to all active subscribers')
                    ->modalSubmitActionLabel('Send Newsletter')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('unsubscribe')
                        ->label('Unsubscribe Selected')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->unsubscribe();
                            }
                            Notification::make()
                                ->title('Selected subscribers unsubscribed')
                                ->success()
                                ->send();
                        })
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('send_newsletter_to_selected')
                        ->label('Send Newsletter to Selected')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('primary')
                        ->form([
                            Forms\Components\TextInput::make('subject')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('Enter newsletter subject'),
                            RichEditor::make('content')
                                ->required()
                                ->placeholder('Write your newsletter content here...')
                                ->toolbarButtons([
                                    'bold',
                                    'italic',
                                    'underline',
                                    'bulletList',
                                    'orderedList',
                                    'link',
                                    'h2',
                                    'h3',
                                ]),
                        ])
                        ->action(function (array $data, $records) {
                            $newsletterService = new NewsletterService();
                            $subscriberIds = $records->pluck('id')->toArray();
                            
                            $result = $newsletterService->sendNewsletterToList(
                                $data['subject'], 
                                $data['content'], 
                                $subscriberIds
                            );
                            
                            if ($result['success']) {
                                Notification::make()
                                    ->title($result['message'])
                                    ->success()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title($result['message'])
                                    ->danger()
                                    ->send();
                            }
                        })
                        ->modalHeading('Send Newsletter to Selected Subscribers')
                        ->modalSubmitActionLabel('Send Newsletter')
                        ->requiresConfirmation(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterSubscribers::route('/'),
            'create' => Pages\CreateNewsletterSubscriber::route('/create'),
            'edit' => Pages\EditNewsletterSubscriber::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::active()->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'success';
    }
}