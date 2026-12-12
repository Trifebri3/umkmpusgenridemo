<?php

namespace App\Http\Controllers\Api\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class BuyerController extends Controller
{
    public function orders(): JsonResponse
    {
        return response()->json([
            'orders' => Order::orderByDesc('created_at')->get(),
        ]);
    }
}
