<?php

namespace App\Http\Controllers\Api\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Material;
use Illuminate\Http\JsonResponse;

class MentorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'consultations' => Consultation::orderByDesc('created_at')->get(),
            'materials' => Material::all(),
        ]);
    }
}
