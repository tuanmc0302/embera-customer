<?php

namespace App\UseCases\Setting;

use App\Domain\Setting\Contracts\SettingAssetStorageInterface;
use App\Domain\Setting\Contracts\SiteSettingRepositoryInterface;
use App\Support\SiteSettingsManager;
use Illuminate\Http\UploadedFile;

class UpdateSiteSettings
{
    public function __construct(
        private readonly SiteSettingRepositoryInterface $siteSettingRepository,
        private readonly SettingAssetStorageInterface $settingAssetStorage,
        private readonly SiteSettingsManager $siteSettingsManager,
    ) {
    }

    public function handle(array $settings): void
    {
        foreach ($this->siteSettingsManager->definitions() as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                $key = $field['key'];
                $type = $field['type'] ?? 'text';
                $input = $settings[$key] ?? null;
                $value = $this->resolveValue($key, $type, $input);

                if ($value === '__KEEP__') {
                    continue;
                }

                $this->siteSettingRepository->upsert($key, $type, $value);
            }
        }

        $this->siteSettingsManager->forgetCache();
    }

    private function resolveValue(string $key, string $type, mixed $input): ?string
    {
        if ($type === 'image') {
            if ($input instanceof UploadedFile) {
                return $this->settingAssetStorage->store($input, $key)['url'];
            }

            return '__KEEP__';
        }

        if ($input === null) {
            return null;
        }

        return trim((string) $input) ?: null;
    }
}
