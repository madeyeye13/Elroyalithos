<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['image', 'alt', 'index'];

    protected static function booted()
    {
        static::created(function ($gallery) {
            $gallery->processImage();
        });

        static::updated(function ($gallery) {
            if ($gallery->wasChanged('image')) {
                $gallery->processImage();
            }
        });

        static::deleting(function ($gallery) {
            $gallery->deleteImageFiles();
        });
    }

    public function processImage()
    {
        if (!$this->image) {
            return;
        }

        $fullPath = storage_path('app/public/' . $this->image);
        
        if (!file_exists($fullPath)) {
            return;
        }

        try {
            // Auto-detect the best driver (GD or Imagick)
            $manager = ImageManager::gd(); // or ImageManager::imagick() if you have Imagick installed
            
            // Read the image
            $img = $manager->read($fullPath);
            
            // Get original dimensions
            $originalWidth = $img->width();
            $originalHeight = $img->height();
            
            // Only resize if image is larger than 1920px (for web optimization)
            // This preserves quality while ensuring reasonable file sizes
            if ($originalWidth > 1920) {
                $img->scaleDown(width: 1920);
            }
            
            // Save with high quality (90% instead of 80% for better quality)
            $img->save($fullPath, quality: 90);

            // Create WebP version for better compression
            $webpPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $fullPath);
            $img->toWebp(quality: 85)->save($webpPath);

            // Create thumbnail for faster loading in galleries
            $thumbnailPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '_thumb.webp', $fullPath);
            $img->scaleDown(width: 400)->toWebp(quality: 80)->save($thumbnailPath);

        } catch (\Exception $e) {
            Log::error('Image processing failed for ' . $this->image . ': ' . $e->getMessage());
        }
    }

    public function renameImageFile()
    {
        if (!$this->image) {
            return false;
        }

        $currentPath = storage_path('app/public/' . $this->image);
        
        if (!file_exists($currentPath)) {
            return false;
        }

        try {
            // Get current file info
            $pathInfo = pathinfo($this->image);
            $extension = $pathInfo['extension'];
            $currentDir = $pathInfo['dirname'];
            
            // Don't rename if it already has the correct format
            if (strpos($pathInfo['filename'], 'culinary-trained-students-photos') === 0) {
                return true;
            }
            
            // Get the next sequential number for renaming
            $nextNumber = $this->getNextSequentialNumber();
            
            // Generate new SEO-friendly name
            if ($nextNumber === 1) {
                $newFileName = 'culinary-trained-students-photos.' . $extension;
            } else {
                $newFileName = 'culinary-trained-students-photos-' . $nextNumber . '.' . $extension;
            }
            
            $newPath = $currentDir . '/' . $newFileName;
            
            // Rename original file
            $newFullPath = storage_path('app/public/' . $newPath);
            if (rename($currentPath, $newFullPath)) {
                // Update database
                $oldImagePath = $this->image;
                $this->image = $newPath;
                
                // Update alt text to match the new sequence if it's empty or matches old pattern
                if (empty($this->alt) || strpos($this->alt, 'elroyalithos') !== false) {
                    $this->alt = $nextNumber === 1 ? 'Culinary Trained Students Photos' : 'Culinary Trained Students Photos ' . $nextNumber;
                }
                
                $this->save();
                
                // Rename associated files (WebP and thumbnail)
                $this->renameAssociatedFiles($oldImagePath, $newPath);
                
                // Reprocess image to create new WebP and thumbnail with new names
                $this->processImage();
                
                return true;
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to rename image file: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Get the next sequential number for image naming
     */
    private function getNextSequentialNumber(): int
    {
        // Get all existing image names that match our pattern (excluding current image)
        $existingImages = self::where('id', '!=', $this->id)
            ->whereNotNull('image')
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

    private function renameAssociatedFiles($oldPath, $newPath)
    {
        // Rename WebP version
        $oldWebpPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $oldPath);
        $newWebpPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $newPath);
        
        if (Storage::disk('public')->exists($oldWebpPath)) {
            Storage::disk('public')->move($oldWebpPath, $newWebpPath);
        }
        
        // Rename thumbnail version
        $oldThumbPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '_thumb.webp', $oldPath);
        $newThumbPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '_thumb.webp', $newPath);
        
        if (Storage::disk('public')->exists($oldThumbPath)) {
            Storage::disk('public')->move($oldThumbPath, $newThumbPath);
        }
    }

    public function deleteImageFiles()
    {
        if (!$this->image) {
            return;
        }

        $paths = [
            $this->image,
            preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $this->image),
            preg_replace('/\.(jpg|jpeg|png|gif)$/i', '_thumb.webp', $this->image)
        ];

        foreach ($paths as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    public function getWebpPathAttribute()
    {
        return preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $this->image);
    }

    public function getThumbnailPathAttribute()
    {
        return preg_replace('/\.(jpg|jpeg|png|gif)$/i', '_thumb.webp', $this->image);
    }

    public function getWebpUrlAttribute()
    {
        return asset('storage/' . $this->webp_path);
    }

    public function getThumbnailUrlAttribute()
    {
        return asset('storage/' . $this->thumbnail_path);
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image);
    }
}