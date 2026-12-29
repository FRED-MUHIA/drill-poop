<?php

namespace App\Support;

use App\Models\Service;

class ServiceMenuLinks
{
    public static function all(): array
    {
        $services = Service::query()->get(['name', 'slug']);
        $definitions = [
            ['label' => 'Solar', 'terms' => ['solar']],
            ['label' => 'Starlink', 'terms' => ['starlink']],
            ['label' => 'Network', 'terms' => ['network', 'internet', 'wifi', 'booster']],
            ['label' => 'CCTV', 'terms' => ['cctv', 'camera']],
            ['label' => 'Electrical', 'terms' => ['electrical', 'electric', 'wiring']],
            ['label' => 'TV Mount', 'terms' => ['tv', 'mount', 'television']],
        ];

        return collect($definitions)->map(function (array $definition) use ($services): array {
            $service = $services->first(function (Service $service) use ($definition): bool {
                $searchText = strtolower($service->name . ' ' . $service->slug);

                foreach ($definition['terms'] as $term) {
                    if (str_contains($searchText, $term)) {
                        return true;
                    }
                }

                return false;
            });

            $currentService = request()->route('service');

            return [
                'label' => $definition['label'],
                'slug' => $service?->slug,
                'url' => $service ? route('services.show', $service->slug) : route('services'),
                'active' => request()->routeIs('services.show')
                    && $currentService instanceof Service
                    && $currentService->slug === $service?->slug,
            ];
        })->all();
    }
}
