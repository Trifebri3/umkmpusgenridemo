<?php

namespace App\Http\Controllers\Api\AdminWilayah;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function listMentors(): JsonResponse
    {
        $mentors = User::where('role', 'mentor')
            ->orderByDesc('created_at')
            ->get(['id', 'name', 'email', 'title', 'region', 'avatar']);

        return response()->json(['mentors' => $mentors]);
    }

    public function createMentor(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'specialty' => 'required|string|max:120',
            'region' => 'required|string|max:60',
        ]);

        $mentor = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'mentor',
            'role_label' => 'Mentor',
            'title' => $data['specialty'] . ' • Wilayah ' . $data['region'],
            'avatar' => strtoupper(substr($data['name'], 0, 2)),
            'region' => $data['region'],
            'elderly_mode' => false,
        ]);

        return response()->json([
            'mentor' => [
                'id' => $mentor->id,
                'name' => $mentor->name,
                'email' => $mentor->email,
                'title' => $mentor->title,
                'region' => $mentor->region,
                'avatar' => $mentor->avatar,
            ],
        ], 201);
    }
}
