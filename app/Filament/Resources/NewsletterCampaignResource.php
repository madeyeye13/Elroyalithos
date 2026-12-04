<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterCampaignResource\Pages;
use App\Mail\NewsletterEmail;
use App\Models\BlogPost;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterCampaignService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class NewsletterCampaignResource extends Resource
{
    protected static ?string $model = NewsletterCampaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Newsletter Campaigns';
    protected static ?string $modelLabel = 'Newsletter Campaign';
    protected static ?string $navigationGroup = 'Marketing';
    protected static ?int $navigationSort = 2;

    public static function hourOptions(): array
    {
        $options = [];
        foreach (range(0, 23) as $h) {
            $options[$h] = date('g:00 A', mktime($h, 0));
        }

        return $options;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Message')
                ->schema([
                    Forms\Components\Select::make('blog_post_id')
                        ->label('Announce a blog post (optional)')
                        ->helperText('Pick a post to fill in the subject and message automatically. You can still edit them.')
                        ->options(fn () => BlogPost::where('status', 'published')->latest('published_at')->pluck('title', 'id'))
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if ($state && $post = BlogPost::find($state)) {
                                $set('subject', 'New on our blog: ' . $post->title);
                                $set('content', app(NewsletterCampaignService::class)->blogPostEmailContent($post));
                            }
                        })
                        ->disabledOn('edit'),

                    Forms\Components\TextInput::make('subject')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\RichEditor::make('content')
                        ->label('Message')
                        ->required()
                        ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'undo', 'redo'])
                        ->helperText('Subscribers see "Hello {name}!" above this, and an unsubscribe link below.'),
                ]),

            Forms\Components\Section::make('Sending schedule')
                ->description('Emails go out in daily batches, e.g. 100 today, the next 100 tomorrow, until everyone has received it.')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('daily_limit')
                            ->label('Emails per day')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(2000)
                            ->default(100)
                            ->required()
                            ->live(debounce: 500),

                        Forms\Components\DatePicker::make('starts_on')
                            ->label('Start date')
                            ->default(now(NewsletterCampaignService::TIMEZONE)->toDateString())
                            ->required(),

                        Forms\Components\Select::make('send_hour')
                            ->label('Send from (Lagos time)')
                            ->options(self::hourOptions())
                            ->default(9)
                            ->required(),
                    ]),

                    Forms\Components\Placeholder::make('estimate')
                        ->label('Estimate')
                        ->content(function (Get $get, ?NewsletterCampaign $record) {
                            $total = $record?->total_recipients ?? NewsletterSubscriber::active()->count();
                            $remaining = $record ? $record->pending_count : $total;
                            $limit = max(1, (int) $get('daily_limit'));
                            $days = (int) ceil($remaining / $limit);

                            return $record
                                ? "{$remaining} of {$total} subscribers still to receive it, about {$days} more day(s) at {$limit} per day."
                                : "{$total} active subscribers will receive it over about {$days} day(s) at {$limit} per day.";
                        }),

                    Forms\Components\Select::make('status')
                        ->options(['scheduled' => 'Scheduled (sending)', 'paused' => 'Paused', 'completed' => 'Completed'])
                        ->visibleOn('edit')
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('subject')->searchable()->limit(50)->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'scheduled' => 'warning',
                        'paused' => 'gray',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => $state === 'scheduled' ? 'Sending' : ucfirst($state)),
                Tables\Columns\TextColumn::make('progress')
                    ->label('Delivered')
                    ->state(fn (NewsletterCampaign $record) => "{$record->sent_count} / {$record->total_recipients}"
                        . ($record->failed_count ? " ({$record->failed_count} failed)" : '')),
                Tables\Columns\TextColumn::make('daily_limit')->label('Per day'),
                Tables\Columns\TextColumn::make('starts_on')->label('Starts')->date('d M Y'),
                Tables\Columns\TextColumn::make('last_sent_at')->label('Last batch')->since()->placeholder('Not yet'),
            ])
            ->actions([
                Tables\Actions\Action::make('pause')
                    ->icon('heroicon-o-pause')
                    ->color('gray')
                    ->visible(fn (NewsletterCampaign $record) => $record->status === 'scheduled')
                    ->action(fn (NewsletterCampaign $record) => $record->update(['status' => 'paused'])),
                Tables\Actions\Action::make('resume')
                    ->icon('heroicon-o-play')
                    ->color('success')
                    ->visible(fn (NewsletterCampaign $record) => $record->status === 'paused')
                    ->action(fn (NewsletterCampaign $record) => $record->update(['status' => 'scheduled'])),
                Tables\Actions\Action::make('send_test')
                    ->label('Send test')
                    ->icon('heroicon-o-envelope')
                    ->form([
                        Forms\Components\TextInput::make('email')->email()->required()->default(fn () => auth()->user()?->email),
                    ])
                    ->action(function (NewsletterCampaign $record, array $data) {
                        $preview = new NewsletterSubscriber(['email' => $data['email'], 'name' => auth()->user()?->name]);
                        $preview->unsubscribe_token = 'preview';
                        try {
                            Mail::to($data['email'])->send(new NewsletterEmail('[TEST] ' . $record->subject, $record->content, $preview));
                            Notification::make()->title('Test email sent to ' . $data['email'])->success()->send();
                        } catch (\Throwable $e) {
                            $limited = str_contains(strtolower($e->getMessage()), 'ratelimit');
                            Notification::make()
                                ->title('Test email could not be sent')
                                ->body($limited
                                    ? 'The mail server is limiting how many emails can be sent right now. Please try again in 15–30 minutes.'
                                    : \Illuminate\Support\Str::limit($e->getMessage(), 250))
                                ->danger()
                                ->persistent()
                                ->send();
                        }
                    }),
                Tables\Actions\Action::make('retry_failed')
                    ->label('Retry failed')
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn (NewsletterCampaign $record) => $record->failed_count > 0)
                    ->requiresConfirmation()
                    ->action(function (NewsletterCampaign $record) {
                        $count = app(NewsletterCampaignService::class)->retryFailed($record);
                        Notification::make()->title("{$count} failed email(s) will be retried in the next batch")->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterCampaigns::route('/'),
            'create' => Pages\CreateNewsletterCampaign::route('/create'),
            'edit' => Pages\EditNewsletterCampaign::route('/{record}/edit'),
        ];
    }
}
