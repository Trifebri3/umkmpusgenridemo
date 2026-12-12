<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use App\Models\VerificationFormField;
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

    public function users(): JsonResponse
    {
        $umkmsById = Umkm::all()->keyBy('id');
        $umkmsByUserId = Umkm::whereNotNull('user_id')->get()->keyBy('user_id');
        $fieldLabels = VerificationFormField::pluck('label', 'field_key')->toArray();

        $users = User::orderByDesc('created_at')->get()->map(function (User $user) use ($umkmsById, $umkmsByUserId) {
            $umkm = $umkmsByUserId->get($user->id) ?? ($user->umkm_id ? $umkmsById->get($user->umkm_id) : null);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'roleLabel' => $user->role_label,
                'title' => $user->title,
                'avatar' => $user->avatar,
                'region' => $user->region ?? ($umkm?->region ?? '-'),
                'umkmId' => $user->umkm_id ?? $umkm?->id,
                'phone' => $umkm?->phone ?? null,
                'createdAt' => $user->created_at?->format('d M Y, H:i'),
                'umkm' => $umkm ? [
                    'id' => $umkm->id,
                    'name' => $umkm->name,
                    'owner' => $umkm->owner,
                    'phone' => $umkm->phone,
                    'province' => $umkm->province,
                    'city' => $umkm->city,
                    'region' => $umkm->region,
                    'category' => $umkm->category,
                    'status' => $umkm->status,
                    'verificationStatus' => $umkm->verification_status,
                    'storeAddress' => $umkm->store_address ?? ($umkm->city . ', ' . $umkm->province),
                    'latitude' => $umkm->latitude,
                    'longitude' => $umkm->longitude,
                    'tagline' => $umkm->tagline,
                    'story' => $umkm->story,
                    'storePhoto' => $umkm->store_photo ?? $umkm->banner_image,
                    'subdomain' => $umkm->subdomain,
                    'assignedMentorName' => $umkm->assigned_mentor_name,
                    'customFormAnswers' => $umkm->custom_form_answers ?? [],
                ] : null,
            ];
        });

        return response()->json([
            'users' => $users,
            'fieldLabels' => $fieldLabels,
        ]);
    }
}
