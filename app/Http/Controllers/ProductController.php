<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Services\SearchService;
use App\Models\Product;
use App\Models\product as ModelsProduct;
use Illuminate\Http\Request;

class ProductController extends Controller
{



    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(Request $request)
    {
        // 1. نبدأ بـ Query أساسي
        $query =Product::query();

        // 2. نمرر الـ Query للخدمة لتطبيق الفلاتر والـ Scopes
        $filteredQuery = $this->searchService->apply($query, $request->all());

        // 3. الترجيع مع Pagination (القيمة 10 يمكن جعلها ديناميكية أيضاً)
        return response()->json($filteredQuery->paginate($request->get('per_page', 10)));
    }
}
