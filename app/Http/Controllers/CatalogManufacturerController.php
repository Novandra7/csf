<?php

namespace App\Http\Controllers;

use App\Contracts\ManufacturerRepository;
use App\Http\Requests\CatalogManufacturerRequest;
use Illuminate\Contracts\View\View;

class CatalogManufacturerController extends Controller
{
    public function __invoke(
        CatalogManufacturerRequest $request,
        ManufacturerRepository $manufacturers,
    ): View {
        $filter = $request->toFilter();
        $perPage = $request->perPage();

        $paginator = $manufacturers
            ->search($filter, $perPage, $request->page())
            ->withQueryString();

        return view('catalog.manufacturers', [
            'manufacturers' => $paginator,
            'filter' => $filter,
            'availableLetters' => $manufacturers->availableLetters(),
            'totals' => $manufacturers->summaryTotals(),
            'perPage' => $perPage,
            'perPageOptions' => $request->perPageOptions(),
            'sortOptions' => $request->sortOptions(),
        ]);
    }
}
