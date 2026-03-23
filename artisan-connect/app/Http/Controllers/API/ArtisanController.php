<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ArtisanProfile;
use App\Models\User;
use Illuminate\Http\Request;

class ArtisanController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', UserRole::Artisan->value)
            ->with('artisanProfile');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhereHas('artisanProfile', function ($p) use ($q) {
                        $p->where('category', 'like', "%{$q}%");
                    });
            });
        }

        return response()->json($query->paginate(15));
    }

    public function show(User $artisan)
    {
        if ($artisan->role !== UserRole::Artisan) {
            return response()->json(['message' => 'Not an artisan'], 404);
        }

        return response()->json([
            'artisan' => $artisan->load(['artisanProfile', 'artisanProfile.services']),
        ]);
    }

    public function nearby(Request $request)
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['nullable', 'numeric', 'min:0.1', 'max:200'],
        ]);

        $lat = (float) $data['lat'];
        $lng = (float) $data['lng'];
        $radius = (float) ($data['radius_km'] ?? 10);

        $distanceSql = '(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat))))';

        $profiles = ArtisanProfile::query()
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->select('artisan_profiles.*')
            ->selectRaw("{$distanceSql} as distance_km", [$lat, $lng, $lat])
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km')
            ->with('user')
            ->paginate(15);

        return response()->json($profiles);
    }
}
