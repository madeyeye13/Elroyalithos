<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PaymentSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Payment Terms';
    protected static ?string $title = 'Payment Terms';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 90;

    protected static string $view = 'filament.pages.payment-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'balance_payment_terms' => SiteSetting::get('balance_payment_terms'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Balance payment (70% upfront option)')
                    ->description('Shown on every course page, at checkout, and in the registration and payment emails when a student pays 70% upfront.')
                    ->schema([
                        Textarea::make('balance_payment_terms')
                            ->label('Balance payment terms')
                            ->rows(3)
                            ->maxLength(500)
                            ->required()
                            ->helperText('Example: The balance is due within one month. Late payment attracts a 10% charge on the remaining balance.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        SiteSetting::set('balance_payment_terms', trim($data['balance_payment_terms']));

        Notification::make()->title('Payment terms saved')->success()->send();
    }
}
