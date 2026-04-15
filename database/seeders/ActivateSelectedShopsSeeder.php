<?php

namespace Database\Seeders;

use App\Models\WpShop;
use Illuminate\Database\Seeder;

class ActivateSelectedShopsSeeder extends Seeder
{
    public function run(): void
    {
        $shopIds = array_values(array_unique([
            'VN20542',
            'VN19984',
            'VN20466',
            'VN20819',
            'VN19370',
            'VN19367',
            'VN20444',
            'VN19991',
            'VN20534',
            'VN20846',
            'VN20415',
            'VN20856',
            'VN20429',
            'VN20419',
            'VN20433',
            'VN19243',
            'VN19925',
            'VN20845',
            'VN20367',
            'VN20851',
            'VN20423',
            'VN19899',
            'VN19881',
            'VN20256',
            'VN20842',
            'VN20852',
            'VN20528',
            'VN19862',
            'VN19852',
            'VN20840',
            'VN20823',
            'VN20822',
            'VN20828',
            'VN19007',
            'VN18998',
            'VN20853',
            'VN20563',
            'VN18845',
            'VN20443',
            'VN18783',
            'VN20675',
            'VN20564',
            'VN19766',
            'VN20820',
            'VN20826',
            'VN19759',
            'VN19751',
            'VN19749',
            'VN19750',
            'VN19707',
            'VN19985',
            'VN20420',
            'VN20619',
            'VN18189',
            'VN19690',
            'VN18154',
            'VN19683',
            'VN20426',
            'VN19682',
            'VN20380',
            'VN20377',
            'VN20431',
            'VN19603',
            'VN20428',
            'VN20427',
            'VN19595',
            'VN20414',
            'VN20562',
            'VN19470',
        ]));

        WpShop::query()->update(['available' => false]);
        WpShop::query()->whereIn('shop_id', $shopIds)->update(['available' => true]);

        $foundIds = WpShop::query()
            ->whereIn('shop_id', $shopIds)
            ->pluck('shop_id')
            ->all();

        $missingIds = array_values(array_diff($shopIds, $foundIds));

        $this->command?->info('Requested unique shop ids: '.count($shopIds));
        $this->command?->info('Activated shops: '.count($foundIds));

        if ($missingIds !== []) {
            $this->command?->warn('Missing shop ids: '.implode(', ', $missingIds));
        }
    }
}
