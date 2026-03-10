<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizationService
{
    protected array $sizes = [
        'small' => ['width' => 300, 'height' => 225],     // For actual ~376px display
        'medium' => ['width' => 450, 'height' => 338],    // For high-DPI displays
        'large' => ['width' => 800, 'height' => 600],     // For larger containers
    ];
    protected array $formats = ['webp', 'jpg'];

    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function optimizeImage(string $imagePath, string $directory = 'courses'): array
    {
        $originalPath = Storage::disk('public')->path($imagePath);

        
        if (!file_exists($originalPath)) {
            throw new \Exception("Image file not found: {$originalPath}");
        }

        $pathInfo = pathinfo($imagePath);
        $filename = $pathInfo['filename'];
        $optimizedImages = [];

        foreach ($this->sizes as $sizeName => $dimensions) {
            foreach ($this->formats as $format) {
                $optimizedPath = $this->generateOptimizedImage(
                    $originalPath,
                    $directory,
                    $filename,
                    $sizeName,
                    $format,
                    $dimensions
                );
                
                $optimizedImages[$sizeName][$format] = $optimizedPath;
            }
        }

        return $optimizedImages;
    }

    protected function generateOptimizedImage(
        string $originalPath,
        string $directory,
        string $filename,
        string $sizeName,
        string $format,
        array $dimensions
    ): string {
        $image = $this->manager->read($originalPath);

        // Resize all images while maintaining aspect ratio
        $image->resize($dimensions['width'], $dimensions['height'], function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Generate filename
        $optimizedFilename = "{$filename}_{$sizeName}.{$format}";
        $optimizedPath = "{$directory}/optimized/{$optimizedFilename}";
        
        // Ensure directory exists
        Storage::disk('public')->makeDirectory(dirname($optimizedPath));

        // Encode
        $encoded = $format === 'webp'
            ? $image->toWebp(70)
            : $image->toJpeg(75);

        // Save optimized image
        Storage::disk('public')->put($optimizedPath, $encoded);

        return $optimizedPath;
    }

    public function generateResponsiveImageHtml(
        string $imagePath,
        string $alt,
        string $cssClasses = '',
        array $customSizes = [],
        string $sizesAttribute = null
    ): string {
        $sizes = $customSizes ?: $this->sizes;
        $pathInfo = pathinfo($imagePath);
        $filename = $pathInfo['filename'];
        $directory = dirname($imagePath);

        $webpSrcset = [];
        $jpgSrcset = [];

        foreach ($sizes as $sizeName => $dimensions) {
            $webpPath = "{$directory}/optimized/{$filename}_{$sizeName}.webp";
            $jpgPath = "{$directory}/optimized/{$filename}_{$sizeName}.jpg";

            if (Storage::disk('public')->exists($webpPath)) {
                $webpSrcset[] = asset('storage/' . $webpPath) . " {$dimensions['width']}w";
            }

            if (Storage::disk('public')->exists($jpgPath)) {
                $jpgSrcset[] = asset('storage/' . $jpgPath) . " {$dimensions['width']}w";
            }
        }

        $webpSrcsetString = implode(', ', $webpSrcset);
        $jpgSrcsetString = implode(', ', $jpgSrcset);

        // Default fallback image (use small size)
        $defaultImage = asset('storage/' . "{$directory}/optimized/{$filename}_small.jpg");
        
        // Fallback to original if optimized doesn't exist
        if (!Storage::disk('public')->exists("{$directory}/optimized/{$filename}_small.jpg")) {
            $defaultImage = asset('storage/' . $imagePath);
        }

        // Better default sizes for course cards/thumbnails
        // Use much smaller values to force browser to pick small image
        // Since rendered size is 354px, use 200px to account for DPR
        $defaultSizes = $sizesAttribute ?: "(max-width: 640px) 200px, (max-width: 1024px) 200px, 200px";

        return "
        <picture>
            <source srcset=\"{$webpSrcsetString}\" 
                    sizes=\"{$defaultSizes}\" 
                    type=\"image/webp\">
            <source srcset=\"{$jpgSrcsetString}\" 
                    sizes=\"{$defaultSizes}\" 
                    type=\"image/jpeg\">
            <img 
            src=\"{$defaultImage}\" 
            alt=\"{$alt}\" 
            class=\"{$cssClasses}\" 
            loading=\"lazy\" 
            decoding=\"async\" 
            width=\"{$sizes['small']['width']}\" 
            height=\"{$sizes['small']['height']}\">
        </picture>";
    }

    public function cleanupOptimizedImages(string $imagePath): void
    {
        $pathInfo = pathinfo($imagePath);
        $filename = $pathInfo['filename'];
        $directory = dirname($imagePath);

        foreach ($this->sizes as $sizeName => $dimensions) {
            foreach ($this->formats as $format) {
                $optimizedPath = "{$directory}/optimized/{$filename}_{$sizeName}.{$format}";
                Storage::disk('public')->delete($optimizedPath);
            }
        }
    }
}