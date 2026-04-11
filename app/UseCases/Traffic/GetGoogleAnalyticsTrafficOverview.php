<?php

namespace App\UseCases\Traffic;

use App\Services\Analytics\GoogleAnalyticsTrafficService;
use App\Support\SiteSettingsManager;

class GetGoogleAnalyticsTrafficOverview
{
    public function __construct(
        private readonly SiteSettingsManager $siteSettingsManager,
        private readonly GoogleAnalyticsTrafficService $googleAnalyticsTrafficService,
    ) {
    }

    public function handle(int $days = 7): array
    {
        $propertyId = trim((string) $this->siteSettingsManager->get('ga4_property_id', ''));
        $serviceAccountJson = trim((string) $this->siteSettingsManager->get('ga4_service_account_json', ''));

        if ($propertyId === '' || $serviceAccountJson === '') {
            return [
                'connected' => false,
                'message' => 'Bạn cần cấu hình GA4 Property ID và Service Account JSON tại mục Cấu hình chung.',
                'summary' => [],
                'daily_sessions' => [],
                'top_pages' => [],
                'top_channels' => [],
            ];
        }

        return $this->googleAnalyticsTrafficService->fetchOverview($propertyId, $serviceAccountJson, $days);
    }
}
