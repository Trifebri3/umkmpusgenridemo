<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\VerificationFormField;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function fields(): JsonResponse
    {
        $fields = VerificationFormField::where('active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json(['fields' => $fields]);
    }

    public function storeField(Request $request): JsonResponse
    {
        $data = $request->validate([
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,textarea,select',
            'placeholder' => 'nullable|string|max:255',
            'options' => 'nullable|array',
            'required' => 'boolean',
        ]);

        $field = VerificationFormField::create([
            'field_key' => 'custom_' . now()->timestamp,
            'label' => $data['label'],
            'type' => $data['type'],
            'placeholder' => $data['placeholder'] ?? '',
            'options' => $data['options'] ?? null,
            'required' => $data['required'] ?? true,
            'sort_order' => (VerificationFormField::max('sort_order') ?? 0) + 1,
            'active' => true,
        ]);

        return response()->json(['field' => $field], 201);
    }

    public function deleteField(int $id): JsonResponse
    {
        VerificationFormField::findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }

    public function submit(Request $request, string $umkmId): JsonResponse
    {
        $umkm = Umkm::findOrFail($umkmId);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'owner' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'region' => 'required|string|max:60',
            'category' => 'required|string|max:60',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'tagline' => 'required|string|max:255',
            'story' => 'required|string',
            'customAnswers' => 'nullable|array',
            'storePhotoUrl' => 'nullable|string',
            'storePhoto' => 'nullable|image|max:5120',
        ]);

        $photoPath = $data['storePhotoUrl'] ?? $umkm->store_photo ?? $umkm->banner_image;
        if ($request->hasFile('storePhoto')) {
            $stored = $request->file('storePhoto')->store('umkm', 'public');
            $photoPath = '/storage/' . $stored;
        }

        // Map lat/lng roughly onto SVG map percentage so newly registered UMKMs appear on the national map!
        $mapX = max(10, min(92, (int) round((($data['longitude'] - 95) / (141 - 95)) * 82 + 8)));
        $mapY = max(15, min(88, (int) round(((6 - $data['latitude']) / (6 - (-11))) * 68 + 14)));

        $umkm->update([
            'name' => $data['name'],
            'owner' => $data['owner'],
            'phone' => $data['phone'],
            'province' => $data['province'],
            'city' => $data['city'],
            'region' => $data['region'],
            'category' => $data['category'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'map_x' => $mapX,
            'map_y' => $mapY,
            'tagline' => $data['tagline'],
            'story' => $data['story'],
            'store_photo' => $photoPath,
            'banner_image' => $photoPath,
            'custom_form_answers' => $data['customAnswers'] ?? [],
            'status' => 'Menunggu Verifikasi',
            'verification_status' => 'pending_verification',
            'mentorship_stage' => 'Menunggu Verifikasi PUSGENRI',
            'mentorship_progress' => 25,
        ]);

        return response()->json([
            'umkm' => $umkm->fresh(),
        ]);
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $path = $request->file('image')->store('uploads', 'public');

        return response()->json([
            'url' => '/storage/' . $path,
        ], 201);
    }
}
