<?php

namespace Database\Seeders;

use App\Models\GuideItem;
use App\Models\ProductItem;
use Illuminate\Database\Seeder;

class GuideAndProductSeeder extends Seeder
{
    public function run(): void
    {
        $guideImages = [
            asset('frontend/embera/assets/images/Mockup-Web/Mock2.jpg'),
            asset('frontend/embera/assets/images/Mockup-Web/Mock3.jpg'),
            asset('frontend/embera/assets/images/Mockup-Web/Mock1.jpg'),
        ];

        foreach (['vi', 'en'] as $locale) {
            $guideRows = trans('frontend.home.rental_steps', [], $locale);
            $productRows = trans('frontend.home.station_designs', [], $locale);

            foreach ($guideRows as $index => $row) {
                GuideItem::query()->updateOrCreate(
                    [
                        'locale' => $locale,
                        'sort_order' => $index + 1,
                    ],
                    [
                        'title' => $row['title'],
                        'description' => $row['description'] ?? null,
                        'image_path' => $guideImages[$index] ?? null,
                        'is_active' => true,
                    ],
                );
            }

            foreach ($productRows as $index => $row) {
                ProductItem::query()->updateOrCreate(
                    [
                        'locale' => $locale,
                        'sort_order' => $index + 1,
                    ],
                    [
                        'title' => $row['title'],
                        'subtitle' => $row['subtitle'] ?? null,
                        'image_path' => match ($index) {
                            0 => asset('frontend/embera/assets/images/8-PIN.png'),
                            1 => asset('frontend/embera/assets/images/16-PIN.png'),
                            default => asset('frontend/embera/assets/images/32-PIN.png'),
                        },
                        'size_spec' => $row['specs']['size'] ?? null,
                        'slots_spec' => $row['specs']['slots'] ?? null,
                        'power_spec' => $row['specs']['power'] ?? null,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
