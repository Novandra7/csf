<?php

namespace App\Repositories\Placeholder;

use App\Contracts\ManufacturerRepository;
use App\Data\ManufacturerData;
use App\Data\ManufacturerSearchFilter;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Placeholder repository backed by static in-memory manufacturer data.
 *
 * Replace this binding in AppServiceProvider with an Eloquent-backed
 * implementation once the database migrations and models are active.
 */
final class PlaceholderManufacturerRepository implements ManufacturerRepository
{
    /**
     * {@inheritDoc}
     */
    public function search(ManufacturerSearchFilter $filter, int $perPage, int $page = 1): LengthAwarePaginator
    {
        $items = $this->all()->filter(function (ManufacturerData $manufacturer) use ($filter): bool {
            if ($filter->query !== '') {
                $needle = mb_strtolower($filter->query);
                $haystack = mb_strtolower($manufacturer->name.' '.$manufacturer->initials);

                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            if ($filter->letter !== '' && $manufacturer->firstLetter() !== mb_strtoupper($filter->letter)) {
                return false;
            }

            return true;
        });

        $sorted = match ($filter->sort) {
            'stock_desc' => $items->sortByDesc('stockUnits')->values(),
            'name_asc' => $items->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values(),
            'name_desc' => $items->sortByDesc('name', SORT_NATURAL | SORT_FLAG_CASE)->values(),
            default => $items->sortByDesc('productCount')->values(),
        };

        return new LengthAwarePaginator(
            $sorted->forPage($page, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ],
        );
    }

    /**
     * {@inheritDoc}
     */
    public function availableLetters(): array
    {
        return [
            'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L',
            'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'Y', 'Z',
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function summaryTotals(): array
    {
        $all = $this->all();

        return [
            'manufacturers' => $all->count(),
            'products' => $all->sum(fn (ManufacturerData $manufacturer): int => $manufacturer->productCount),
        ];
    }

    /**
     * @return Collection<int, ManufacturerData>
     */
    private function all(): Collection
    {
        return collect([
            new ManufacturerData(
                name: 'IFARS',
                slug: 'ifars',
                initials: 'IF',
                productCount: 116,
                stockUnits: 21016,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'ERELA',
                slug: 'erela',
                initials: 'ER',
                productCount: 88,
                stockUnits: 19165,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'SANBE',
                slug: 'sanbe',
                initials: 'SA',
                productCount: 66,
                stockUnits: 2963,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'LAIN-LAIN',
                slug: 'lain-lain',
                initials: 'LL',
                productCount: 57,
                stockUnits: 5108,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'DEXA',
                slug: 'dexa',
                initials: 'DE',
                productCount: 51,
                stockUnits: 2602,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'DARYA VARIA',
                slug: 'darya-varia',
                initials: 'DV',
                productCount: 41,
                stockUnits: 1227,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'LAPI ETHICAL',
                slug: 'lapi-ethical',
                initials: 'LE',
                productCount: 40,
                stockUnits: 220,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'NOVAPHARIN',
                slug: 'novapharin',
                initials: 'NO',
                productCount: 40,
                stockUnits: 13028,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'ULTRA SAKTI',
                slug: 'ultra-sakti',
                initials: 'US',
                productCount: 32,
                stockUnits: 1884,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'TEMPO',
                slug: 'tempo',
                initials: 'TE',
                productCount: 32,
                stockUnits: 4479,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'KALBE - SAKA',
                slug: 'kalbe-saka',
                initials: 'KS',
                productCount: 31,
                stockUnits: 3815,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'HEXPHARM',
                slug: 'hexpharm',
                initials: 'HE',
                productCount: 29,
                stockUnits: 2821,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'ACTAVIS',
                slug: 'actavis',
                initials: 'AC',
                productCount: 26,
                stockUnits: 1940,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'BERNOFARM',
                slug: 'bernofarm',
                initials: 'BE',
                productCount: 25,
                stockUnits: 2310,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'COMBIPHAR',
                slug: 'combiphar',
                initials: 'CO',
                productCount: 24,
                stockUnits: 1750,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'FAHRENHEIT',
                slug: 'fahrenheit',
                initials: 'FA',
                productCount: 22,
                stockUnits: 1480,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'GRAHA FARMA',
                slug: 'graha-farma',
                initials: 'GF',
                productCount: 21,
                stockUnits: 3120,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'JAYA FARMA',
                slug: 'jaya-farma',
                initials: 'JF',
                productCount: 19,
                stockUnits: 980,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'MERSIFARMA',
                slug: 'mersifarma',
                initials: 'ME',
                productCount: 18,
                stockUnits: 1640,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'OTTO',
                slug: 'otto',
                initials: 'OT',
                productCount: 17,
                stockUnits: 1290,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'PHAPROS',
                slug: 'phapros',
                initials: 'PH',
                productCount: 16,
                stockUnits: 2050,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'RAMA EMERALD',
                slug: 'rama-emerald',
                initials: 'RE',
                productCount: 15,
                stockUnits: 1120,
                tone: 'amber',
            ),
            new ManufacturerData(
                name: 'YARINDO',
                slug: 'yarindo',
                initials: 'YA',
                productCount: 14,
                stockUnits: 2460,
                tone: 'coral',
            ),
            new ManufacturerData(
                name: 'ZENITH',
                slug: 'zenith',
                initials: 'ZE',
                productCount: 12,
                stockUnits: 890,
                tone: 'amber',
            ),
        ]);
    }
}
