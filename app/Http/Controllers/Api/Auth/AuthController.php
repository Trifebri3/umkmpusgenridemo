<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'message' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'message' => 'Email atau kata sandi tidak sesuai. Silakan periksa kembali.',
            ], 422);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'user' => $this->formatUser($user),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'businessName' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
        ]);

        $umkmId = Str::slug($data['businessName']) . '-' . rand(100, 999);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'public',
            'role_label' => 'Public / UMKM Binaan',
            'title' => $data['businessName'] . ' • Menunggu Verifikasi',
            'avatar' => strtoupper(substr($data['name'], 0, 2)),
            'umkm_id' => $umkmId,
            'region' => 'Jawa',
            'elderly_mode' => false,
        ]);

        Umkm::create([
            'id' => $umkmId,
            'user_id' => $user->id,
            'name' => $data['businessName'],
            'subdomain' => Str::slug($data['businessName']) . '.pusgenri.id',
            'owner' => $data['name'],
            'province' => 'Jawa Barat',
            'city' => 'Garut',
            'region' => 'Jawa',
            'category' => 'kehutanan',
            'status' => 'Belum Lengkapi Formulir',
            'verification_status' => 'unverified_form',
            'mentorship_stage' => 'Verifikasi Awal',
            'mentorship_progress' => 10,
            'map_x' => 35,
            'map_y' => 74,
            'template' => 'natural',
            'brand_color' => '#164B32',
            'tagline' => 'Produk Unggulan ' . $data['businessName'],
            'story' => 'UMKM binaan PUSGENRI yang sedang dalam proses verifikasi usaha.',
            'phone' => $data['phone'],
            'banner_image' => '/images/prod-madu.jpg',
        ]);

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'user' => $this->formatUser($user),
        ], 201);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['user' => null]);
        }

        return response()->json(['user' => $this->formatUser($user)]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json(['loggedOut' => true]);
    }

    public function demoAccounts(): JsonResponse
    {
        $users = User::orderBy('id')->get()->map(fn (User $u) => $this->formatUser($u));

        return response()->json(['users' => $users]);
    }

    public function formatUser(User $u): array
    {
        $umkm = $u->umkm_id ? Umkm::find($u->umkm_id) : null;
        $verificationStatus = $umkm?->verification_status ?? 'verified';

        $defaultPortal = match ($u->role) {
            'public' => $verificationStatus === 'verified' ? 'umkm-dashboard' : 'umkm-verification',
            'admin_wilayah' => 'admin-wilayah',
            'superadmin' => 'superadmin',
            'mentor' => 'mentor',
            'mitra' => 'mitra',
            default => 'public',
        };

        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role,
            'roleLabel' => $u->role_label,
            'title' => $u->title,
            'avatar' => $u->avatar,
            'umkmId' => $u->umkm_id,
            'region' => $u->region,
            'elderlyMode' => (bool) $u->elderly_mode,
            'verificationStatus' => $verificationStatus,
            'defaultPortal' => $defaultPortal,
        ];
    }
}
