<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;

class MitraController extends Controller
{
    public function opportunities(): JsonResponse
    {
        $umkms = Umkm::all()->map(function (Umkm $u) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'province' => $u->province,
                'region' => $u->region,
                'mentorshipStage' => $u->mentorship_stage,
                'mentorshipProgress' => $u->mentorship_progress,
                'totalSales' => Order::where('umkm_id', $u->id)->sum('total'),
            ];
        });

        return response()->json(['opportunities' => $umkms]);
    }
}
