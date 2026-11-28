<?php

namespace App\View\Components\Catalog;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SearchModal extends Component
{
    public function render(): View
    {
        return view('components.catalog.search-modal', [
            'defaultRecentSearches' => [],
            'popularSearches' => [
                'Paracetamol',
                'Vitamin C',
                'Obat Maag',
                'Obat Batuk',
                'Antasida',
                'Vitamin D',
            ],
            'categoryChips' => [
                ['label' => 'Demam & Nyeri', 'url' => route('catalog.search', ['categories' => ['demam-nyeri']])],
                ['label' => 'Pencernaan', 'url' => route('catalog.search', ['categories' => ['pencernaan']])],
                ['label' => 'Alergi', 'url' => route('catalog.search', ['categories' => ['alergi']])],
                ['label' => 'Vitamin', 'url' => route('catalog.search', ['categories' => ['vitamin']])],
                ['label' => 'Lihat Semua', 'url' => route('catalog.search')],
            ],
            'relatedKeywords' => [
                'paracetamol 500 mg',
                'paracetamol sirup',
                'parasetamol anak',
            ],
            'searchUrl' => route('catalog.search'),
            'suggestionsUrl' => route('catalog.suggestions'),
        ]);
    }
}
