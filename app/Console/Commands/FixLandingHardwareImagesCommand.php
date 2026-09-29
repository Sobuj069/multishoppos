<?php

namespace App\Console\Commands;

use App\Services\LandingProductAiExtractorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class FixLandingHardwareImagesCommand extends Command
{
    protected $signature = 'hardware:fix-images {--force : Force search and update for all products}';
    protected $description = 'Automatically scan landing hardware products and download real photos for missing or generic images';

    public function handle(LandingProductAiExtractorService $extractor)
    {
        $this->info('Scanning landing hardware products...');
        $products = get_landing_hardware_products();
        $total = count($products);
        $this->info("Found {$total} products in catalog.");

        $updatedCount = 0;
        $force = $this->option('force');

        foreach ($products as $i => &$product) {
            $nameEn = $product['name_en'] ?? '';
            $nameBn = $product['name_bn'] ?? '';
            $currentImg = $product['image'] ?? '';

            $needsFix = false;

            if ($force || empty($currentImg) || !file_exists(public_path($currentImg))) {
                $needsFix = true;
            } elseif (str_contains($currentImg, 'pos_thermal_printer.jpg')) {
                $pName = strtolower($nameEn . ' ' . $nameBn);
                if (!str_contains($pName, 'thermal') && !str_contains($pName, 'রিসিট') && !str_contains($pName, '৮০মিমি') && !str_contains($pName, '৫৮মিমি')) {
                    $needsFix = true;
                }
            }

            if ($needsFix) {
                $this->line("Searching photo for [#" . ($product['id'] ?? $i) . "] {$nameEn}...");
                $query = !empty($nameEn) ? $nameEn : $nameBn;
                $newImage = $extractor->searchProductPhotoOnline($query, $product['category_bn'] ?? '');

                if (!empty($newImage)) {
                    $product['image'] = $newImage;
                    $updatedCount++;
                    $this->info(" -> SUCCESS: Saved {$newImage}");
                } else {
                    $this->warn(" -> Photo not found online for {$query}");
                }
            }
        }

        if ($updatedCount > 0) {
            DB::table('business_settings')->updateOrInsert(
                ['type' => 'landing_hardware_products'],
                ['value' => json_encode(array_values($products), JSON_UNESCAPED_UNICODE), 'updated_at' => now()]
            );
            Cache::forget('business_settings');
            $this->info("Successfully updated {$updatedCount} product images in database!");
        } else {
            $this->info('All product images are already up to date!');
        }

        return 0;
    }
}
