<?php

namespace App\Console\Commands;

use App\Models\Property;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

class CompressExistingProperties extends Command
{
    protected $signature = 'properties:compress';
    protected $description = 'Compress and convert all existing property images to WebP';

    public function handle()
    {
        $hasGd = extension_loaded('gd');
        $hasImagick = extension_loaded('imagick');

        if (!$hasGd && !$hasImagick) {
            $this->error('No image processing extension (GD or Imagick) found. Please enable one in your php.ini first.');
            return 1;
        }

        $manager = $hasGd 
            ? new ImageManager(new Driver()) 
            : new ImageManager(new ImagickDriver());

        $properties = Property::all();
        $this->info("Found {$properties->count()} properties to process.");

        $bar = $this->output->createProgressBar($properties->count());
        $bar->start();

        foreach ($properties as $property) {
            if (!$property->images || !is_array($property->images)) {
                $bar->advance();
                continue;
            }

            $updatedImages = [];
            $changed = false;

            foreach ($property->images as $imagePath) {
                // Skip if already webp
                if (str_ends_with($imagePath, '.webp')) {
                    $updatedImages[] = $imagePath;
                    continue;
                }

                if (!Storage::disk('public')->exists($imagePath)) {
                    $this->warn("\nImage not found: {$imagePath}");
                    $updatedImages[] = $imagePath;
                    continue;
                }

                try {
                    $originalPath = Storage::disk('public')->path($imagePath);
                    $filename = pathinfo($imagePath, PATHINFO_FILENAME) . '_' . time() . '.webp';
                    $newRelativePath = 'properties/' . $filename;
                    $newAbsolutePath = Storage::disk('public')->path($newRelativePath);

                    // Ensure properties directory exists
                    if (!Storage::disk('public')->exists('properties')) {
                        Storage::disk('public')->makeDirectory('properties');
                    }

                    // Process image
                    $img = $manager->read($originalPath);
                    $img->scaleDown(width: 1280);
                    $img->toWebp(80)->save($newAbsolutePath);

                    // Delete old image
                    Storage::disk('public')->delete($imagePath);

                    $updatedImages[] = $newRelativePath;
                    $changed = true;
                } catch (\Exception $e) {
                    $this->error("\nFailed to process {$imagePath}: " . $e->getMessage());
                    $updatedImages[] = $imagePath;
                }
            }

            if ($changed) {
                $property->images = $updatedImages;
                $property->save();
            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nOptimization complete!");
        return 0;
    }
}
