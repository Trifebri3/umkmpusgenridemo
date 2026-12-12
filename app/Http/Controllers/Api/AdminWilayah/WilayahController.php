<?php

namespace App\Http\Controllers\Api\AdminWilayah;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $region = $request->query('region', 'Jawa');
        $umkms = Umkm::where('region', $region)->get();

        return response()->json([
            'region' => $region,
            'umkms' => $umkms,
        ]);
    }

    public function verify(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:Terverifikasi,Perlu Pendampingan',
        ]);

        $umkm = Umkm::findOrFail($id);
        $umkm->update([
            'status' => $data['status'],
            'verification_status' => $data['status'] === 'Terverifikasi' ? 'verified' : 'pending_verification',
        ]);

        return response()->json(['umkm' => $umkm]);
    }

    public function assignMentor(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'mentorEmail' => 'required|string|max:120',
            'mentorName' => 'required|string|max:120',
        ]);

        $umkm = Umkm::findOrFail($id);
        $umkm->update([
            'assigned_mentor_email' => $data['mentorEmail'],
            'assigned_mentor_name' => $data['mentorName'],
        ]);

        return response()->json(['umkm' => $umkm->fresh()]);
    }
}
