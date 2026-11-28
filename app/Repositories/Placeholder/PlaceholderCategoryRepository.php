<?php

namespace App\Repositories\Placeholder;

use App\Contracts\CategoryRepository;
use App\Data\CategoryData;
use Illuminate\Support\Collection;

/**
 * Placeholder repository backed by static featured health categories.
 *
 * Replace this binding in AppServiceProvider with an Eloquent-backed
 * implementation once the database migrations and models are active.
 */
final class PlaceholderCategoryRepository implements CategoryRepository
{
    /**
     * {@inheritDoc}
     */
    public function featured(): Collection
    {
        return collect([
            new CategoryData(
                name: 'Demam & Nyeri',
                slug: 'demam-nyeri',
                iconPath: asset('images/catalog/categories/fever.svg'),
                tileClass: null,
            ),
            new CategoryData(
                name: 'Pencernaan',
                slug: 'pencernaan',
                iconPath: asset('images/catalog/categories/stomach.svg'),
                tileClass: 'bg-[#eaf6f2]',
            ),
            new CategoryData(
                name: 'Alergi',
                slug: 'alergi',
                iconPath: asset('images/catalog/categories/allergy.svg'),
                tileClass: 'bg-[#fff5e3]',
            ),
            new CategoryData(
                name: 'Vitamin',
                slug: 'vitamin',
                iconPath: asset('images/catalog/categories/vitamin.svg'),
                tileClass: 'bg-[#edf4fb]',
            ),
            new CategoryData(
                name: 'Lihat Semua',
                slug: 'semua',
                iconPath: asset('images/catalog/categories/all.svg'),
                tileClass: 'bg-[#eef3f1]',
            ),
        ]);
    }
}
