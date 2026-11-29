<?php

namespace App\Http\Controllers;

use App\Contracts\ProductRepository;
use Illuminate\Contracts\View\View;

class CatalogProductController extends Controller
{
    public function __invoke(string $slug, ProductRepository $products): View
    {
        $product = $products->findBySlug($slug);

        abort_if($product === null, 404);

        return view('catalog.show', [
            'product' => $product,
        ]);
    }
}
