<?php

namespace App\Http\Controllers;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\RentalDuration;
use App\Models\Service;
use App\Models\Vehicle;
use App\Models\VehiclePricing;
use App\Support\FrontendData;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function draft(Request $request)
    {
        $validated = $request->validate([
            'unit' => 'nullable|string|max:120',
            'service' => 'nullable|string|max:80',
            'location' => 'nullable|string|max:150',
            'date' => 'nullable|date',
            'duration' => 'nullable|string|max:80',
        ]);

        session(['booking_draft' => [
            'unit' => $validated['unit'] ?? null,
            'service' => $validated['service'] ?? null,
            'location' => $validated['location'] ?? null,
            'date' => $validated['date'] ?? null,
            'duration' => $validated['duration'] ?? null,
        ]]);

        return redirect()->route('booking.index');
    }

    public function index(Request $request)
    {
        $vehicles = FrontendData::vehicles();
        $contact = FrontendData::contact();
        $draft = session('booking_draft', []);

        $defaultSlug = $vehicles[1]['slug'] ?? ($vehicles[0]['slug'] ?? '');
        $selectedUnit = $request->query('unit', $draft['unit'] ?? $defaultSlug);

        $blockedBySlug = BlockedDate::with('vehicle')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->get()
            ->groupBy(fn ($bd) => $bd->vehicle?->slug ?? '')
            ->map(fn ($items) => $items->map(fn ($bd) => [
                'start' => $bd->start_date->format('Y-m-d'),
                'end' => $bd->end_date->format('Y-m-d'),
                'reason' => $bd->reason,
            ])->values())
            ->all();

        return view('pages.booking', [
            'vehicles' => $vehicles,
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'durations' => RentalDuration::where('is_active', true)->orderBy('sort_order')->get(),
            'blockedBySlug' => $blockedBySlug,
            'contact' => $contact,
            'selectedUnit' => $selectedUnit,
            'selectedService' => $request->query('service', $draft['service'] ?? 'Lepas Kunci'),
            'selectedLocation' => $request->query('location', $draft['location'] ?? ($contact['pickup_points'][0] ?? 'Bandara Hang Nadim (BTH)')),
            'selectedDate' => $request->query('date', $draft['date'] ?? '2026-12-12T09:00'),
            'selectedDuration' => $request->query('duration', $draft['duration'] ?? '24 Jam (1 Hari)'),
        ]);
    }

    public function jadwal(Request $request)
    {
        $vehicles = FrontendData::vehicles();
        $defaultSlug = $vehicles[1]['slug'] ?? ($vehicles[0]['slug'] ?? 'toyota-avanza-veloz');

        return view('pages.booking-jadwal', [
            'vehicles' => $vehicles,
            'durations' => RentalDuration::where('is_active', true)->orderBy('sort_order')->get(),
            'contact' => FrontendData::contact(),
            'draft' => session('booking_draft', [
                'unit' => $request->query('unit', $defaultSlug),
                'service' => $request->query('service', 'Lepas Kunci'),
            ]),
        ]);
    }

    public function konfirmasi()
    {
        $booking = session('last_booking', [
            'code' => 'BRB-2612-99',
            'unit_name' => 'Toyota Avanza Veloz',
            'service' => 'Lepas Kunci',
            'duration' => '24 Jam (1 Hari)',
            'pickup_location' => 'Bandara Hang Nadim (BTH)',
            'pickup_date' => '2026-12-12T09:00',
            'flight_number' => 'Lion Air JT 372',
            'customer_name' => 'Calon Penyewa Batam',
            'customer_phone' => '081270008899',
            'customer_email' => '',
            'notes' => '',
            'estimated_total' => 350000,
        ]);

        return view('pages.booking-konfirmasi', [
            'booking' => $booking,
            'contact' => FrontendData::contact(),
        ]);
    }

    private function calculateServerTotal(Vehicle $vehicle, string $service, string $durationLabel): int
    {
        $isSelf = strtolower(trim($service)) === 'lepas kunci' && $vehicle->self_drive;
        $serviceType = $isSelf ? 'self_drive' : 'with_driver';

        $dur = RentalDuration::where('label', $durationLabel)->first();
        $pkgCode = $dur?->package_code;
        $multiplier = $dur?->multiplier ?? 1;

        if (!$pkgCode) {
            $lower = strtolower($durationLabel);
            if (str_contains($lower, '12 jam')) {
                $pkgCode = '12h';
            } elseif (str_contains($lower, 'minggu')) {
                $pkgCode = 'weekly';
            } elseif (str_contains($lower, 'bulan')) {
                $pkgCode = 'monthly';
            } else {
                $pkgCode = '24h';
                if (preg_match('/(\d+)\s*hari/', $lower, $m)) {
                    $multiplier = max(1, (int) $m[1]);
                }
            }
        }

        $pricing = VehiclePricing::where('vehicle_id', $vehicle->id)
            ->where('service_type', $serviceType)
            ->where('package_code', $pkgCode)
            ->first();

        if ($pricing) {
            return (int) $pricing->price * $multiplier;
        }

        // Fallback jika paket bulanan untuk unit dengan sopir belum diinput eksplisit
        if ($pkgCode === 'monthly') {
            $weekly = VehiclePricing::where('vehicle_id', $vehicle->id)
                ->where('service_type', $serviceType)
                ->where('package_code', 'weekly')
                ->first();
            if ($weekly) {
                return (int) $weekly->price * 4 * $multiplier;
            }
        }

        $fallback = VehiclePricing::where('vehicle_id', $vehicle->id)
            ->where('service_type', $serviceType)
            ->first();

        return $fallback ? ((int) $fallback->price * $multiplier) : 0;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_slug' => 'required|string|exists:vehicles,slug',
            'service' => 'required|string|max:80',
            'duration' => 'required|string|max:80',
            'pickup_location' => 'required|string|max:150',
            'pickup_date' => 'required|date',
            'flight_number' => 'required|string|max:100',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'customer_email' => 'required|email|max:150',
            'notes' => 'required|string|max:500',
        ]);

        $dbVehicle = Vehicle::where('slug', $validated['unit_slug'])->where('is_active', true)->firstOrFail();
        $unitName = $dbVehicle->name;

        // Cek bentrok tanggal terhadap tabel blocked_dates
        $startCarbon = Carbon::parse($validated['pickup_date']);
        $startDate = $startCarbon->toDateString();

        $days = 1;
        $durLower = strtolower($validated['duration']);
        if (preg_match('/(\d+)\s*hari/', $durLower, $m)) {
            $days = max(1, (int) $m[1]);
        } elseif (str_contains($durLower, 'minggu')) {
            $days = 7;
        } elseif (str_contains($durLower, 'bulan')) {
            $days = 30;
        }
        $endDate = $startCarbon->copy()->addDays(max(0, $days - 1))->toDateString();

        $conflict = BlockedDate::where('vehicle_id', $dbVehicle->id)
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->first();

        if ($conflict) {
            return back()->withInput()->withErrors([
                'pickup_date' => "Maaf, unit {$unitName} tidak tersedia pada tanggal {$conflict->start_date->format('d/m/Y')} s/d {$conflict->end_date->format('d/m/Y')} ({$conflict->reason}). Silakan pilih tanggal atau unit lain.",
            ]);
        }

        // Hitung ulang total harga secara aman di server (abaikan input harga dari client)
        $serverTotal = $this->calculateServerTotal($dbVehicle, $validated['service'], $validated['duration']);
        do {
            $code = 'BRB-' . date('ym') . '-' . random_int(1000, 9999);
        } while (Booking::where('booking_code', $code)->exists());

        $bookingRecord = Booking::create([
            'booking_code' => $code,
            'vehicle_id' => $dbVehicle->id,
            'unit_name' => $unitName,
            'service_type' => strip_tags($validated['service']),
            'duration_label' => strip_tags($validated['duration']),
            'pickup_location' => strip_tags($validated['pickup_location']),
            'start_at' => $startCarbon,
            'flight_or_ferry_number' => !empty($validated['flight_number']) ? strip_tags($validated['flight_number']) : null,
            'customer_name' => strip_tags($validated['customer_name']),
            'customer_phone' => strip_tags($validated['customer_phone']),
            'customer_email' => $validated['customer_email'] ?? null,
            'notes' => !empty($validated['notes']) ? strip_tags($validated['notes']) : null,
            'estimated_total' => $serverTotal,
            'status' => 'Baru',
            'whatsapp_sent_at' => now(),
        ]);

        $waMessage = "Halo Bintang Rental Mobil Batam,\n"
            . "Saya baru saja melakukan booking melalui website:\n"
            . "*Kode Booking:* {$code}\n"
            . "*Unit:* {$unitName}\n"
            . "*Layanan:* " . strip_tags($validated['service']) . "\n"
            . "*Durasi:* " . strip_tags($validated['duration']) . "\n"
            . "*Lokasi Jemput:* " . strip_tags($validated['pickup_location']) . "\n"
            . "*Jadwal Mulai:* " . $startCarbon->format('d/m/Y H:i') . "\n"
            . (!empty($validated['flight_number']) ? "*Penerbangan/Kapal:* " . strip_tags($validated['flight_number']) . "\n" : '')
            . "*Nama:* " . strip_tags($validated['customer_name']) . "\n"
            . "*No. WA:* " . strip_tags($validated['customer_phone']) . "\n"
            . "*Estimasi Total:* Rp " . number_format($serverTotal, 0, ',', '.') . "\n"
            . (!empty($validated['notes']) ? "*Catatan:* " . strip_tags($validated['notes']) : '');

        session()->forget('booking_draft');
        session(['last_booking' => [
            'code' => $code,
            'unit_slug' => $validated['unit_slug'],
            'unit_name' => $unitName,
            'service' => strip_tags($validated['service']),
            'duration' => strip_tags($validated['duration']),
            'pickup_location' => strip_tags($validated['pickup_location']),
            'pickup_date' => $validated['pickup_date'],
            'flight_number' => !empty($validated['flight_number']) ? strip_tags($validated['flight_number']) : '',
            'customer_name' => strip_tags($validated['customer_name']),
            'customer_phone' => strip_tags($validated['customer_phone']),
            'customer_email' => $validated['customer_email'] ?? '',
            'notes' => !empty($validated['notes']) ? strip_tags($validated['notes']) : '',
            'estimated_total' => $serverTotal,
            'wa_url' => FrontendData::waUrl($waMessage),
            'wa_message' => $waMessage,
            'auto_open_wa' => true,
        ]]);

        return redirect()->route('booking.konfirmasi');
    }
}
