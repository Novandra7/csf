<?php

namespace App\Http\Controllers;

use App\Contracts\ProductRepository;
use App\Data\CatalogSearchFilter;
use App\Data\ProductData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogSuggestionController extends Controller
{
    public function __invoke(Request $request, ProductRepository $products): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'total' => 0,
            ]);
        }

        $paginator = $products->search(
            new CatalogSearchFilter(query: $query),
            perPage: 4,
            page: 1,
        );

        $items = collect($paginator->items())
            ->values()
            ->map(fn (ProductData $product): array => [
                'name' => $product->name,
                'slug' => $product->slug,
                'composition' => $product->composition,
                'shortComposition' => $this->shortenComposition($product),
                'drugClassLabel' => mb_strtoupper($product->drugClass->label()),
                'dosageForm' => mb_strtoupper($product->dosageForm),
                'unit' => $product->unit,
                'manufacturer' => $product->manufacturer,
                'stockLevel' => $product->stockLevel(),
                'stockBadgeLabel' => $product->stockBadgeLabel(),
                'stockCountLabel' => $product->stockCountLabel(),
                'imageUrl' => $product->imageUrl,
                'url' => route('catalog.show', $product->slug),
            ])
            ->all();

        return response()->json([
            'products' => $items,
            'total' => $paginator->total(),
        ]);
    }

    private function shortenComposition(ProductData $product): string
    {
        $baseWord = explode(' ', trim($product->name))[0] ?? '';

        if ($baseWord !== '' && str_starts_with(mb_strtolower($product->composition), mb_strtolower($baseWord.' '))) {
            return trim(mb_substr($product->composition, mb_strlen($baseWord) + 1));
        }

        return $product->composition;
    }
}
