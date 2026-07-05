<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Service;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('pages.booking', [
            'services' => Schema::hasTable('services')
                ? Service::query()->orderBy('sort_order')->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'location' => ['required', 'string', 'max:190'],
            'preferred_date' => ['nullable', 'date'],
            'preferred_time' => ['nullable', 'string', 'max:50'],
            'message' => ['nullable', 'string', 'max:1200'],
        ]);

        $validated['status'] = 'new';

        Booking::create($validated);

        return redirect()
            ->back()
            ->with('booking_success', 'Your request has been received. Our team will call you shortly.');
    }
}
