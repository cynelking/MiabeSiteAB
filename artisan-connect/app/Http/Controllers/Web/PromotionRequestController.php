<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminHighlight;
use App\Models\Post;
use App\Models\Product;
use App\Models\PromotionRequest;
use App\Models\User;
use App\Notifications\InAppNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionRequestController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        $role = $user->role?->value ?? $user->role;

        abort_unless(in_array($role, [UserRole::Artisan->value, UserRole::Vendor->value], true), 403);

        $data = $request->validate([
            'target_type' => ['required', Rule::in($this->allowedTargetTypes($role))],
            'target_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'media_url' => ['nullable', 'string', 'max:2048'],
            'cta_label' => ['nullable', 'string', 'max:80'],
        ]);

        $targetId = $this->resolveOwnedTargetId($user, $data['target_type'], isset($data['target_id']) ? (int) $data['target_id'] : null);

        PromotionRequest::create([
            'user_id' => $user->id,
            'target_type' => $data['target_type'],
            'target_id' => $targetId,
            'title' => $data['title'],
            'description' => $data['description'],
            'media_url' => $data['media_url'] ?? null,
            'cta_label' => $data['cta_label'] ?? null,
            'status' => 'pending',
        ]);

        User::query()
            ->where('role', UserRole::Admin->value)
            ->where('is_suspended', false)
            ->get()
            ->each(function (User $admin) use ($user) {
                $admin->notify(new InAppNotification(
                    'Nouvelle demande de publicite',
                    $user->name . ' a envoye une demande de mise en avant.',
                    route('admin.highlights.index'),
                    'promotion_request'
                ));
            });

        return back()->with('status', 'Demande de mise en avant envoyee a l administrateur.');
    }

    public function update(Request $request, PromotionRequest $promotionRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $promotionRequest->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        if ($data['status'] === 'approved' && ! $promotionRequest->approved_highlight_id) {
            [$highlightableType, $highlightableId] = $this->resolveHighlightableFromRequest($promotionRequest);

            $highlight = AdminHighlight::create([
                'highlightable_type' => $highlightableType,
                'highlightable_id' => $highlightableId,
                'title' => $promotionRequest->title,
                'subtitle' => $promotionRequest->description,
                'media_url' => $promotionRequest->media_url,
                'cta_label' => $promotionRequest->cta_label,
                'priority' => 80,
                'is_active' => true,
            ]);

            $promotionRequest->update([
                'approved_highlight_id' => $highlight->id,
            ]);
        }

        $promotionRequest->user?->notify(new InAppNotification(
            'Demande de publicite mise a jour',
            'Votre demande de mise en avant est maintenant ' . $data['status'] . '.',
            route('account'),
            'promotion_request'
        ));

        return back()->with('status', 'Demande de publicite mise a jour.');
    }

    protected function allowedTargetTypes(string $role): array
    {
        return $role === UserRole::Vendor->value
            ? ['profile', 'product', 'post']
            : ['profile', 'post'];
    }

    protected function resolveOwnedTargetId(User $user, string $targetType, ?int $targetId): int
    {
        return match ($targetType) {
            'profile' => $user->id,
            'product' => Product::query()->where('vendor_id', $user->id)->findOrFail($targetId)->id,
            'post' => Post::query()->where('user_id', $user->id)->findOrFail($targetId)->id,
        };
    }

    protected function resolveHighlightableFromRequest(PromotionRequest $promotionRequest): array
    {
        return match ($promotionRequest->target_type) {
            'profile' => [User::class, $promotionRequest->user_id],
            'product' => [Product::class, $promotionRequest->target_id],
            'post' => [Post::class, $promotionRequest->target_id],
        };
    }
}
