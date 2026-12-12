<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\Umkm;
use Database\Seeders\EcosystemSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EcosystemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'umkms' => Umkm::all()->map(fn (Umkm $u) => $this->formatUmkm($u)),
            'products' => Product::orderByDesc('created_at')->get()->map(fn (Product $p) => $this->formatProduct($p)),
            'orders' => Order::orderByDesc('created_at')->get()->map(fn (Order $o) => $this->formatOrder($o)),
            'consultations' => Consultation::orderByDesc('created_at')->get()->map(fn (Consultation $c) => $this->formatConsultation($c)),
            'materials' => Material::all(),
        ]);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $data = $request->validate([
            'umkmId' => 'required|exists:umkms,id',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:60',
            'price' => 'required|integer|min:100',
            'stock' => 'required|integer|min:0',
            'image' => 'required|string',
            'description' => 'nullable|string',
            'region' => 'required|string',
            'status' => 'required|in:published,draft',
        ]);

        $product = Product::create([
            'id' => 'p-' . now()->timestamp . '-' . rand(10, 99),
            'umkm_id' => $data['umkmId'],
            'name' => $data['name'],
            'category' => $data['category'],
            'price' => $data['price'],
            'original_price' => null,
            'stock' => $data['stock'],
            'sold' => 0,
            'rating' => 5.0,
            'reviews_count' => 1,
            'badge' => 'Produk Baru',
            'image' => $data['image'],
            'description' => $data['description'] ?: 'Produk unggulan langsung dari UMKM binaan PUSGENRI.',
            'region' => $data['region'],
            'status' => $data['status'],
        ]);

        return response()->json($this->formatProduct($product), 201);
    }

    public function deleteProduct(string $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['deleted' => true]);
    }

    public function updateStock(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->update(['stock' => $data['stock']]);

        return response()->json($this->formatProduct($product));
    }

    public function updateWebsite(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'template' => 'required|in:natural,modern,artisan,terracotta,royal,fresh',
            'brandColor' => 'required|string|max:20',
            'tagline' => 'required|string|max:255',
            'story' => 'required|string',
            'bannerImage' => 'nullable|string',
            'websiteConfig' => 'nullable|array',
        ]);

        $umkm = Umkm::findOrFail($id);
        $umkm->update([
            'template' => $data['template'],
            'brand_color' => $data['brandColor'],
            'tagline' => $data['tagline'],
            'story' => $data['story'],
            'banner_image' => $data['bannerImage'] ?? $umkm->banner_image,
            'website_config' => $data['websiteConfig'] ?? $umkm->website_config,
        ]);

        return response()->json($this->formatUmkm($umkm->fresh()));
    }

    public function updateProgress(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'mentorshipProgress' => 'required|integer|min:0|max:100',
        ]);

        $umkm = Umkm::findOrFail($id);
        $umkm->update(['mentorship_progress' => $data['mentorshipProgress']]);

        return response()->json($this->formatUmkm($umkm));
    }

    public function checkout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'buyerName' => 'required|string|max:120',
            'buyerCity' => 'required|string|max:120',
            'paymentMethod' => 'required|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.productId' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $createdOrders = DB::transaction(function () use ($data) {
            $grouped = [];
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['productId']);
                $qty = min($item['qty'], max(1, $product->stock));

                $product->decrement('stock', $qty);
                $product->increment('sold', $qty);

                $grouped[$product->umkm_id][] = [
                    'productId' => $product->id,
                    'name' => $product->name,
                    'qty' => $qty,
                    'price' => $product->price,
                    'image' => $product->image,
                ];
            }

            $orders = [];
            foreach ($grouped as $umkmId => $items) {
                $total = collect($items)->sum(fn ($i) => $i['price'] * $i['qty']);
                $order = Order::create([
                    'id' => 'ORD-2026-' . rand(1000, 9999),
                    'buyer_name' => $data['buyerName'],
                    'buyer_city' => $data['buyerCity'],
                    'umkm_id' => $umkmId,
                    'items' => $items,
                    'total' => $total,
                    'payment_method' => $data['paymentMethod'],
                    'status' => 'Pesanan Baru',
                    'created_label' => 'Baru saja',
                ]);
                $orders[] = $this->formatOrder($order);
            }

            return $orders;
        });

        return response()->json([
            'orders' => $createdOrders,
            'products' => Product::orderByDesc('created_at')->get()->map(fn (Product $p) => $this->formatProduct($p)),
        ], 201);
    }

    public function updateOrderStatus(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|string|max:60',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $data['status']]);

        return response()->json($this->formatOrder($order));
    }

    public function storeConsultation(Request $request): JsonResponse
    {
        $data = $request->validate([
            'umkmId' => 'required|exists:umkms,id',
            'mentorName' => 'required|string|max:120',
            'topic' => 'required|string|max:255',
            'date' => 'required|string|max:120',
            'note' => 'nullable|string',
        ]);

        $consultation = Consultation::create([
            'id' => 'c-' . now()->timestamp,
            'umkm_id' => $data['umkmId'],
            'mentor_name' => $data['mentorName'],
            'topic' => $data['topic'],
            'date_label' => $data['date'],
            'type' => 'Video Call Singkat',
            'status' => 'Terjadwal',
            'note' => $data['note'] ?: 'Silakan bergabung tepat waktu.',
        ]);

        return response()->json($this->formatConsultation($consultation), 201);
    }

    public function resetDemo(): JsonResponse
    {
        (new EcosystemSeeder())->run();

        return $this->index();
    }

    private function formatUmkm(Umkm $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'subdomain' => $u->subdomain,
            'owner' => $u->owner,
            'province' => $u->province,
            'city' => $u->city,
            'storeAddress' => $u->store_address ?? ($u->city . ', ' . $u->province),
            'region' => $u->region,
            'category' => $u->category,
            'businessType' => $u->business_type ?? 'Produksi',
            'status' => $u->status,
            'verificationStatus' => $u->verification_status ?? 'verified',
            'assignedMentorEmail' => $u->assigned_mentor_email,
            'assignedMentorName' => $u->assigned_mentor_name,
            'mentorshipStage' => $u->mentorship_stage,
            'mentorshipProgress' => $u->mentorship_progress,
            'mapPos' => ['x' => $u->map_x, 'y' => $u->map_y],
            'latitude' => $u->latitude,
            'longitude' => $u->longitude,
            'template' => $u->template,
            'brandColor' => $u->brand_color,
            'tagline' => $u->tagline,
            'story' => $u->story,
            'phone' => $u->phone,
            'bannerImage' => $u->banner_image,
            'storePhoto' => $u->store_photo ?? $u->banner_image,
            'testimonials' => $u->testimonials ?? [],
            'articles' => $u->articles ?? [],
            'websiteConfig' => $u->website_config,
            'customFormAnswers' => $u->custom_form_answers ?? [],
        ];
    }

    private function formatProduct(Product $p): array
    {
        return [
            'id' => $p->id,
            'umkmId' => $p->umkm_id,
            'name' => $p->name,
            'category' => $p->category,
            'price' => $p->price,
            'originalPrice' => $p->original_price,
            'stock' => $p->stock,
            'sold' => $p->sold,
            'rating' => $p->rating,
            'reviewsCount' => $p->reviews_count,
            'badge' => $p->badge,
            'image' => $p->image,
            'description' => $p->description,
            'region' => $p->region,
            'status' => $p->status,
        ];
    }

    private function formatOrder(Order $o): array
    {
        return [
            'id' => $o->id,
            'buyerName' => $o->buyer_name,
            'buyerCity' => $o->buyer_city,
            'umkmId' => $o->umkm_id,
            'items' => $o->items,
            'total' => $o->total,
            'paymentMethod' => $o->payment_method,
            'status' => $o->status,
            'createdAt' => $o->created_label,
        ];
    }

    private function formatConsultation(Consultation $c): array
    {
        return [
            'id' => $c->id,
            'umkmId' => $c->umkm_id,
            'mentorName' => $c->mentor_name,
            'topic' => $c->topic,
            'date' => $c->date_label,
            'type' => $c->type,
            'status' => $c->status,
            'note' => $c->note,
        ];
    }
}
