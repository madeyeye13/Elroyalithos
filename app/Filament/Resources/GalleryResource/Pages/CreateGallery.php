<?php

namespace App\Filament\Resources\GalleryResource\Pages;

use App\Filament\Resources\GalleryResource;
use App\Models\Gallery;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;
    
    // Disable the default create behavior
    protected function handleRecordCreation(array $data): Model
    {
        // Get the highest existing index value, or start at 0 if none exists
        $nextIndex = Gallery::max('index') ?? 0;
        
        // Process each uploaded file
        foreach ($data['image'] as $image) {
            Gallery::create([
                'image' => $image,
                'alt' => $data['alt'] ?? null,
                'index' => ++$nextIndex,
            ]);
        }
        
        // Return the first created record or a new instance
        return Gallery::latest()->first() ?? new Gallery();
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}