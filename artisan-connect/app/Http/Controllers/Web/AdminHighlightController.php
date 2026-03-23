<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminHighlight;
use App\Models\Post;
use App\Models\Product;
use App\Models\PromotionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminHighlightController extends Controller
{
    public function index()
    {
        $highlights = AdminHighlight::with('highlightable')->orderBy('priority')->latest('id')->paginate(12);
        $products = Product::where('is_active', true)->orderBy('name')->take(20)->get();
        $posts = Post::with('author')->latest()->take(20)->get();
        $artisans = User::where('role', UserRole::Artisan->value)->orderBy('name')->take(20)->get();
        $vendors = User::where('role', UserRole::Vendor->value)->orderBy('name')->take(20)->get();
        $promotionRequests = PromotionRequest::with(['user', 'approvedHighlight'])->latest()->paginate(12, ['*'], 'requests_page');

        return view('admin.highlights', compact('highlights', 'products', 'posts', 'artisans', 'vendors', 'promotionRequests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'target_type' => ['required', Rule::in(['product', 'post', 'artisan', 'vendor'])],
            'target_id' => ['required', 'integer'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'media_url' => ['nullable', 'string', 'max:2048'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        [$type, $id] = $this->resolveHighlightable($data['target_type'], (int) $data['target_id']);

        AdminHighlight::create([
            'highlightable_type' => $type,
            'highlightable_id' => $id,
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'media_url' => $data['media_url'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'priority' => $data['priority'] ?? 100,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Mise en avant creee.');
    }

    public function update(Request $request, AdminHighlight $highlight)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'media_url' => ['nullable', 'string', 'max:2048'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $highlight->update([
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'media_url' => $data['media_url'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'priority' => $data['priority'] ?? 100,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Mise en avant mise a jour.');
    }

    public function destroy(AdminHighlight $highlight)
    {
        $highlight->delete();

        return back()->with('status', 'Mise en avant supprimee.');
    }

    protected function resolveHighlightable(string $targetType, int $targetId): array
    {
        return match ($targetType) {
            'product' => [Product::class, Product::findOrFail($targetId)->id],
            'post' => [Post::class, Post::findOrFail($targetId)->id],
            'artisan' => [User::class, User::where('role', UserRole::Artisan->value)->findOrFail($targetId)->id],
            'vendor' => [User::class, User::where('role', UserRole::Vendor->value)->findOrFail($targetId)->id],
        };
    }
}
