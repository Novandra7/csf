<?php

namespace App\Repositories\Placeholder;

use App\Contracts\CategoryRepository;
use App\Data\CategoryData;
use Illuminate\Support\Collection;

/**
 * Placeholder repository backed by static featured product categories.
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
                iconPath: asset('images/catalog/categories/fever-csf.svg'),
                tileClass: null,
                arrowIconPath: asset('images/catalog/categories/arrow-coral.svg'),
            ),
            new CategoryData(
                name: 'Pencernaan',
                slug: 'pencernaan',
                iconPath: asset('images/catalog/categories/stomach-csf.svg'),
                tileClass: 'bg-[#ffeedd]',
                arrowIconPath: asset('images/catalog/categories/arrow-orange.svg'),
            ),
            new CategoryData(
                name: 'Obat Herbal',
                slug: 'obat-herbal',
                iconPath: asset('images/catalog/categories/herbal.svg'),
                tileClass: 'bg-[#e3f4ea]',
                arrowIconPath: asset('images/catalog/categories/arrow-green.svg'),
                iconSizeClass: 'size-[30px]',
            ),
            new CategoryData(
                name: 'Alergi',
                slug: 'alergi',
                iconPath: asset('images/catalog/categories/allergy-csf.svg'),
                tileClass: 'bg-[#fff5e3]',
                arrowIconPath: asset('images/catalog/categories/arrow-amber.svg'),
            ),
            new CategoryData(
                name: 'Vitamin',
                slug: 'vitamin',
                iconPath: asset('images/catalog/categories/vitamin-csf.svg'),
                tileClass: 'bg-[#eaeef6]',
                arrowIconPath: asset('images/catalog/categories/arrow-blue.svg'),
            ),
        ]);
    }
}
