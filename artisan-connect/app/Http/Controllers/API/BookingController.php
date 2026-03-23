<?php

namespace App\Http\Controllers\API;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Booking::query()->with(['client', 'artisan', 'service']);

        if ($user->role === UserRole::Artisan) {
            $query->where('artisan_id', $user->id);
        } else {
            $query->where('client_id', $user->id);
        }

        return response()->json($query->orderByDesc('id')->paginate(15));
    }

    public function store(Request $request)
    {
        if ($request->user()->role === UserRole::Artisan) {
            return response()->json(['message' => 'Artisans cannot create bookings'], 403);
        }

        $data = $request->validate([
            'artisan_id' => ['required', 'integer', 'exists:users,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'scheduled_at' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string'],
        ]);

        $artisan = User::find($data['artisan_id']);
        if (!$artisan || $artisan->role !== UserRole::Artisan) {
            return response()->json(['message' => 'artisan_id must belong to an artisan'], 422);
        }

        $booking = Booking::create([
            'client_id' => $request->user()->id,
            'artisan_id' => $data['artisan_id'],
            'service_id' => $data['service_id'] ?? null,
            'status' => BookingStatus::Pending,
            'scheduled_at' => $data['scheduled_at'] ?? null,
            'address' => $data['address'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json(['booking' => $booking->load(['client', 'artisan', 'service'])], 201);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $user = $request->user();

        if ($user->role === UserRole::Artisan && $booking->artisan_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($user->role !== UserRole::Artisan && $booking->client_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending,accepted,refused,canceled,completed'],
        ]);

        $booking->status = BookingStatus::from($data['status']);
        $booking->save();

        return response()->json(['booking' => $booking->load(['client', 'artisan', 'service'])]);
    }
}
