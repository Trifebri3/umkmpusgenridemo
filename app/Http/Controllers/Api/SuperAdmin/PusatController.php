<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;

class PusatController extends Controller
{
    public function summary(): JsonResponse
    {
        return response()->json([
            'totalUmkms' => Umkm::count(),
            'verifiedUmkms' => Umkm::where('status', 'Terverifikasi')->count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalGmv' => Order::sum('total'),
        ]);
    }
}
