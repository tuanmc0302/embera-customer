<?php

namespace App\Services\Analytics;

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Throwable;

class GoogleAnalyticsTrafficService
{
    public function fetchOverview(string $propertyId, string $serviceAccountJson, int $days = 7): array
    {
        $days = max(1, min(90, $days));

        $credentials = json_decode($serviceAccountJson, true);
        if (! is_array($credentials)) {
            return [
                'connected' => false,
                'message' => 'Service Account JSON không hợp lệ.',
            ];
        }

        $property = 'properties/'.trim($propertyId);

        $client = null;

        try {
            $client = new BetaAnalyticsDataClient([
                'credentials' => $credentials,
            ]);

            $dateRange = new DateRange([
                'start_date' => "{$days}daysAgo",
                'end_date' => 'today',
            ]);

            $summaryReport = $client->runReport([
                'property' => $property,
                'dateRanges' => [$dateRange],
                'metrics' => [
                    new Metric(['name' => 'activeUsers']),
                    new Metric(['name' => 'newUsers']),
                    new Metric(['name' => 'sessions']),
                    new Metric(['name' => 'screenPageViews']),
                    new Metric(['name' => 'engagementRate']),
                    new Metric(['name' => 'averageSessionDuration']),
                ],
            ]);

            $summaryValues = $summaryReport->getRows()[0]?->getMetricValues() ?? [];

            $dailyReport = $client->runReport([
                'property' => $property,
                'dateRanges' => [$dateRange],
                'dimensions' => [new Dimension(['name' => 'date'])],
                'metrics' => [new Metric(['name' => 'sessions'])],
                'orderBys' => [
                    ['dimension' => ['dimensionName' => 'date']],
                ],
            ]);

            $topPagesReport = $client->runReport([
                'property' => $property,
                'dateRanges' => [$dateRange],
                'dimensions' => [new Dimension(['name' => 'pagePath'])],
                'metrics' => [new Metric(['name' => 'screenPageViews'])],
                'limit' => 10,
                'orderBys' => [
                    ['metric' => ['metricName' => 'screenPageViews'], 'desc' => true],
                ],
            ]);

            $topChannelsReport = $client->runReport([
                'property' => $property,
                'dateRanges' => [$dateRange],
                'dimensions' => [new Dimension(['name' => 'sessionDefaultChannelGroup'])],
                'metrics' => [new Metric(['name' => 'sessions'])],
                'limit' => 10,
                'orderBys' => [
                    ['metric' => ['metricName' => 'sessions'], 'desc' => true],
                ],
            ]);

            return [
                'connected' => true,
                'message' => null,
                'summary' => [
                    'active_users' => $this->intMetric($summaryValues, 0),
                    'new_users' => $this->intMetric($summaryValues, 1),
                    'sessions' => $this->intMetric($summaryValues, 2),
                    'page_views' => $this->intMetric($summaryValues, 3),
                    'engagement_rate' => $this->percentageMetric($summaryValues, 4),
                    'avg_session_duration' => $this->durationMetric($summaryValues, 5),
                ],
                'daily_sessions' => collect($dailyReport->getRows())
                    ->map(fn ($row) => [
                        'date' => $row->getDimensionValues()[0]?->getValue() ?? '',
                        'sessions' => (int) ($row->getMetricValues()[0]?->getValue() ?? 0),
                    ])
                    ->all(),
                'top_pages' => collect($topPagesReport->getRows())
                    ->map(fn ($row) => [
                        'path' => $row->getDimensionValues()[0]?->getValue() ?: '/',
                        'views' => (int) ($row->getMetricValues()[0]?->getValue() ?? 0),
                    ])
                    ->all(),
                'top_channels' => collect($topChannelsReport->getRows())
                    ->map(fn ($row) => [
                        'channel' => $row->getDimensionValues()[0]?->getValue() ?: 'Unknown',
                        'sessions' => (int) ($row->getMetricValues()[0]?->getValue() ?? 0),
                    ])
                    ->all(),
            ];
        } catch (Throwable $exception) {
            return [
                'connected' => false,
                'message' => $exception->getMessage(),
            ];
        } finally {
            if ($client) {
                $client->close();
            }
        }
    }

    private function intMetric(array $metrics, int $index): int
    {
        return (int) ($metrics[$index]?->getValue() ?? 0);
    }

    private function percentageMetric(array $metrics, int $index): string
    {
        $value = (float) ($metrics[$index]?->getValue() ?? 0);

        return number_format($value * 100, 2, ',', '.').'%';
    }

    private function durationMetric(array $metrics, int $index): string
    {
        $seconds = (int) round((float) ($metrics[$index]?->getValue() ?? 0));
        $minutes = intdiv($seconds, 60);
        $remainSeconds = $seconds % 60;

        return sprintf('%02d:%02d', $minutes, $remainSeconds);
    }
}
