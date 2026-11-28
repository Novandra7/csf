<?php

namespace App\Http\Controllers;

use App\Contracts\CategoryRepository;
use App\Contracts\ProductRepository;
use App\Http\Requests\CatalogIndexRequest;
use Illuminate\Contracts\View\View;

class CatalogController extends Controller
{
    public function __invoke(
        CatalogIndexRequest $request,
        ProductRepository $products,
        CategoryRepository $categories,
    ): View {
        return view('catalog.index', [
            'products' => $products->paginate($request->perPage(), $request->page())->withQueryString(),
            'categories' => $categories->featured(),
            'perPageOptions' => CatalogIndexRequest::PER_PAGE_OPTIONS,
            'perPage' => $request->perPage(),
        ]);
    }
}
