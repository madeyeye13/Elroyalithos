<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Actions\HeaderActionsPosition;
use Illuminate\Support\Str;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Gallery';
    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->label('Gallery Image')
                    ->directory('gallery')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'])
                    ->required()
                    ->imageEditor()
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                        $extension = $file->getClientOriginalExtension();
                        
                        // Get the next sequential number
                        $nextNumber = self::getNextSequentialNumber();
                        
                        // Create SEO-friendly filename with sequential number
                        if ($nextNumber === 1) {
                            $seoName = 'culinary-trained-students-photos';
                        } else {
                            $seoName = 'culinary-trained-students-photos-' . $nextNumber;
                        }
                        
                        return $seoName . '.' . $extension;
                    }),
                
                Forms\Components\TextInput::make('alt')
                    ->label('Alt Text')
                    ->maxLength(255)
                    ->helperText('Important for SEO and accessibility')
                    ->default(function () {
                        $nextNumber = self::getNextSequentialNumber();
                        return $nextNumber === 1 ? 'Culinary Trained Students Photos' : 'Culinary Trained Students Photos ' . $nextNumber;
                    }),
                
                Forms\Components\TextInput::make('index')
                    ->label('Display Order')
                    ->numeric()
                    ->default(fn() => Gallery::max('index') + 1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image')
                    ->square()
                    ->size(60),
                
                Tables\Columns\TextColumn::make('alt')
                    ->label('Alt Text')
                    ->searchable()
                    ->limit(50),
                
                Tables\Columns\TextColumn::make('index')
                    ->label('Order')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('index', 'asc')
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\Action::make('bulk_upload')
                    ->label('Bulk Upload')
                    ->icon('heroicon-o-photo')
                    ->color('success')
                    ->form([
                        Forms\Components\FileUpload::make('images')
                            ->label('Select Multiple Images')
                            ->multiple()
                            ->directory('gallery')
                            ->maxFiles(50)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'])
                            ->required()
                            ->columnSpanFull()
                            ->getUploadedFileNameForStorageUsing(function ($file) {
                                static $counter = null;
                                
                                if ($counter === null) {
                                    $counter = self::getNextSequentialNumber();
                                }
                                
                                $extension = $file->getClientOriginalExtension();
                                
                                // Create SEO-friendly filename for bulk upload
                                if ($counter === 1) {
                                    $seoName = 'culinary-trained-students-photos';
                                } else {
                                    $seoName = 'culinary-trained-students-photos-' . $counter;
                                }
                                
                                $counter++;
                                
                                return $seoName . '.' . $extension;
                            }),
                        
                        Forms\Components\TextInput::make('alt_text')
                            ->label('Default Alt Text (optional)')
                            ->maxLength(255)
                            ->helperText('Leave empty to auto-generate sequential alt text')
                            ->default(''),
                        
                        Forms\Components\TextInput::make('starting_index')
                            ->label('Starting Index')
                            ->numeric()
                            ->default(fn() => Gallery::max('index') + 1),
                    ])
                    ->action(function (array $data) {
                        $images = $data['images'] ?? [];
                        $altText = $data['alt_text'] ?? '';
                        $startingIndex = $data['starting_index'] ?? 1;
                        
                        // Get starting number for alt text sequence
                        $altStartingNumber = self::getNextSequentialNumber();
                        
                        foreach ($images as $index => $imagePath) {
                            // Generate sequential alt text if not provided
                            if (empty($altText)) {
                                $currentNumber = $altStartingNumber + $index;
                                $generatedAlt = $currentNumber === 1 ? 'Culinary Trained Students Photos' : 'Culinary Trained Students Photos ' . $currentNumber;
                            } else {
                                $generatedAlt = $altText;
                            }
                            
                            Gallery::create([
                                'image' => $imagePath,
                                'alt' => $generatedAlt,
                                'index' => $startingIndex + $index,
                            ]);
                        }
                        
                        return redirect()->to(static::getUrl('index'));
                    })
                    ->successNotificationTitle('Images uploaded successfully!'),
                
                // Add action to rename existing images
                Tables\Actions\Action::make('rename_existing')
                    ->label('Rename Existing Images')
                    ->icon('heroicon-o-pencil')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function () {
                        $galleries = Gallery::all();
                        
                        foreach ($galleries as $gallery) {
                            $gallery->renameImageFile();
                        }
                        
                        return redirect()->to(static::getUrl('index'));
                    })
                    ->successNotificationTitle('Images renamed successfully!'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Get the next sequential number for image naming
     */
    private static function getNextSequentialNumber(): int
    {
        // Get all existing image names that match our pattern
        $existingImages = Gallery::whereNotNull('image')
            ->pluck('image')
            ->map(function ($imagePath) {
                return basename($imagePath, '.' . pathinfo($imagePath, PATHINFO_EXTENSION));
            })
            ->filter(function ($filename) {
                return str_starts_with($filename, 'culinary-trained-students-photos');
            })
            ->toArray();

        if (empty($existingImages)) {
            return 1;
        }

        // Extract numbers from existing filenames
        $numbers = [];
        foreach ($existingImages as $filename) {
            if ($filename === 'culinary-trained-students-photos') {
                $numbers[] = 1;
            } elseif (preg_match('/culinary-trained-students-photos-(\d+)/', $filename, $matches)) {
                $numbers[] = (int) $matches[1];
            }
        }

        return empty($numbers) ? 1 : max($numbers) + 1;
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}