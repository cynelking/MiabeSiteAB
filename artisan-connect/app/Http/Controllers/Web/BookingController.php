<?php

namespace App\Http\Controllers\Web;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\InAppNotification;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, User $artisan)
    {
        abort_unless(($artisan->role?->value ?? $artisan->role) === UserRole::Artisan->value, 404);

        $data = $request->validate([
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'scheduled_at' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $serviceId = $data['service_id'] ?? null;

        if ($serviceId) {
            $service = Service::find($serviceId);
            abort_if(!$service || $service->artisan_id !== $artisan->id, 422);
        }

        Booking::create([
            'client_id' => $request->user()->id,
            'artisan_id' => $artisan->id,
            'service_id' => $serviceId,
            'status' => BookingStatus::Pending,
            'scheduled_at' => $data['scheduled_at'] ?? null,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $artisan->notify(new InAppNotification(
            'Nouvelle demande de devis',
            $request->user()->name . ' a envoye une demande de devis.',
            route('artisans.show', $artisan),
            'booking'
        ));

        return back()->with('status', 'Demande de devis envoyee.');
    }
}
