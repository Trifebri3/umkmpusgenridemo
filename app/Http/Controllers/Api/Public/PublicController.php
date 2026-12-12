<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;

class PublicController extends Controller
{
    public function catalog(): JsonResponse
    {
        return response()->json([
            'umkms' => Umkm::all(),
            'products' => Product::where('status', 'published')->orderByDesc('sold')->get(),
        ]);
    }
}
