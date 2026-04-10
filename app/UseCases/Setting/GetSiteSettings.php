<?php

namespace App\UseCases\Setting;

use App\Support\SiteSettingsManager;

class GetSiteSettings
{
    public function __construct(
        private readonly SiteSettingsManager $siteSettingsManager,
    ) {
    }

    public function handle(): array
    {
        $sections = $this->siteSettingsManager->definitions();

        return array_map(function (array $section): array {
            $fields = array_map(function (array $field): array {
                $field['value'] = $this->siteSettingsManager->get($field['key']);

                return $field;
            }, $section['fields'] ?? []);

            $section['fields'] = $fields;

            return $section;
        }, $sections);
    }
}
