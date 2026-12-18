<?php

namespace App\Http\Controllers;

use App\Models\AdminLog;
use App\Models\Article;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\CompanyAdvantage;
use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\PickupLocation;
use App\Models\RentalDuration;
use App\Models\Service;
use App\Models\Term;
use App\Models\Testimonial;
use App\Models\TrustStatistic;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Models\VehiclePricing;
use App\Support\FrontendData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function logActivity(string $action, string $module, string $description): void
    {
        AdminLog::create([
            'user_id' => Auth::id(),
            'admin_name' => Auth::user()?->name ?? 'Admin',
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 250),
        ]);
    }

    public function loginForm()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (!Auth::user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun ini tidak memiliki akses ke panel admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $this->logActivity('Login', 'Auth', 'Admin masuk ke panel operasional (' . $credentials['email'] . ')');
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi admin tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            $this->logActivity('Logout', 'Auth', 'Admin keluar dari panel operasional (' . Auth::user()->email . ')');
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    private function ensureAuth()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Khusus administrator.');
        }
        return null;
    }

    // 1. Dashboard & Booking (bookings table)
    public function dashboard(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;

        $statusFilter = $request->query('status', 'all');
        $query = Booking::latest();
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return view('admin.dashboard', [
            'bookings' => $query->get(),
            'statusFilter' => $statusFilter,
            'kpi' => [
                'baru' => Booking::where('status', 'Baru')->count(),
                'berjalan' => Booking::whereIn('status', ['Dikonfirmasi', 'Berjalan'])->count(),
                'armada_aktif' => Vehicle::where('is_active', true)->count(),
                'blokir' => BlockedDate::count(),
            ],
        ]);
    }

    public function updateBookingStatus(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;

        $v = $request->validate([
            'status' => 'required|in:Baru,Dikonfirmasi,Berjalan,Selesai,Batal',
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->status;
        $newStatus = $v['status'];
        $booking->update(['status' => $newStatus]);

        $this->logActivity('Status', 'Booking', "Mengubah status booking {$booking->booking_code} ({$booking->customer_name}) dari {$oldStatus} menjadi {$newStatus}");
        return back()->with('success', "Status booking {$booking->booking_code} berhasil diperbarui menjadi {$booking->status}.");
    }

    public function deleteBooking(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $booking = Booking::findOrFail($id);
        $code = $booking->booking_code;
        $booking->delete();

        $this->logActivity('Hapus', 'Booking', "Menghapus data booking {$code}");
        return back()->with('success', 'Data booking berhasil dihapus.');
    }

    // 2. Master Armada & Galeri (vehicles + vehicle_images)
    public function armada()
    {
        if ($r = $this->ensureAuth()) return $r;
        $usedUnitNames = Booking::pluck('unit_name')->unique()->all();
        $vehicles = Vehicle::with('images')
            ->withCount(['bookings', 'blockedDates'])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($v) use ($usedUnitNames) {
                $v->has_history = $v->bookings_count > 0 || $v->blocked_dates_count > 0 || in_array($v->name, $usedUnitNames, true);
                return $v;
            });

        return view('admin.armada', [
            'vehicles' => $vehicles,
            'images' => VehicleImage::with('vehicle')->latest()->get(),
        ]);
    }

    public function storeArmada(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;

        $v = $request->validate([
            'name' => 'required|string|max:120',
            'brand' => 'required|string|max:60',
            'category' => 'required|string|max:32',
            'year' => 'required|integer|min:2015|max:2030',
            'seats' => 'required|integer|min:2|max:30',
            'transmission_short' => 'required|string|max:32',
            'fuel' => 'required|string|max:32',
            'engine' => 'nullable|string|max:64',
            'luggage' => 'nullable|string|max:64',
            'features_text' => 'nullable|string',
            'status' => 'required|string|max:32',
            'badge' => 'nullable|string|max:40',
            'description' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $catLabels = [
            'city_car' => 'City Car',
            'mpv' => 'MPV Keluarga',
            'suv' => 'SUV',
            'premium' => 'VIP Luxury',
            'van' => 'Minibus Rombongan',
        ];

        $features = !empty($v['features_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $v['features_text']))))
            : ['AC Dingin', 'Audio Bluetooth', 'USB Charger'];

        $imageUrl = '/storage/vehicles/toyota-avanza-veloz.jpg';
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('vehicles', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $vehicle = Vehicle::create([
            'slug' => Str::slug($v['name']) . '-' . rand(10, 99),
            'name' => $v['name'],
            'brand' => $v['brand'],
            'category' => $v['category'],
            'category_label' => $catLabels[$v['category']] ?? 'MPV',
            'year' => $v['year'],
            'seats' => $v['seats'],
            'transmission' => $v['transmission_short'] === 'Matic' ? 'Automatic (CVT)' : 'Manual',
            'transmission_short' => $v['transmission_short'],
            'fuel' => $v['fuel'],
            'engine' => $v['engine'] ?: '1.5L',
            'luggage' => $v['luggage'] ?: '3 Koper',
            'badge' => !empty($v['badge']) ? $v['badge'] : 'Baru',
            'status' => $v['status'],
            'self_drive' => $request->boolean('self_drive'),
            'with_driver' => true,
            'image' => $imageUrl,
            'description' => $v['description'] ?? null,
            'features' => $features,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'sort_order' => Vehicle::count() + 1,
        ]);

        VehicleImage::create([
            'vehicle_id' => $vehicle->id,
            'image_url' => $vehicle->image,
            'caption' => $vehicle->name . ' — Eksterior',
            'type' => 'eksterior',
            'is_primary' => true,
        ]);

        // Buat paket harga awal otomatis agar langsung tampil di website
        if ($vehicle->self_drive) {
            VehiclePricing::create([
                'vehicle_id' => $vehicle->id,
                'service_type' => 'self_drive',
                'package_code' => '24h',
                'package_label' => 'Lepas Kunci 24 Jam',
                'price' => 350000,
                'included' => ['Unit bersih & terawat', 'Gratis antar-jemput Bandara/Pelabuhan'],
                'excluded' => ['BBM', 'Parkir & overtime'],
            ]);
        }
        VehiclePricing::create([
            'vehicle_id' => $vehicle->id,
            'service_type' => 'with_driver',
            'package_code' => '12h',
            'package_label' => 'Dengan Sopir 12 Jam',
            'price' => 550000,
            'included' => ['Unit + Sopir berpengalaman Batam', 'Gratis antar-jemput Bandara/Pelabuhan'],
            'excluded' => ['BBM sesuai pemakaian', 'Parkir & makan sopir'],
        ]);

        $this->logActivity('Tambah', 'Armada', "Menambahkan unit armada baru: {$vehicle->name}");
        return back()->with('success', "Unit {$vehicle->name} berhasil ditambahkan ke database.");
    }

    public function updateArmada(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $vehicle = Vehicle::findOrFail($id);

        $v = $request->validate([
            'name' => 'required|string|max:120',
            'brand' => 'required|string|max:60',
            'category' => 'required|string|max:32',
            'year' => 'required|integer|min:2015|max:2030',
            'seats' => 'required|integer|min:2|max:30',
            'transmission_short' => 'required|string|max:32',
            'fuel' => 'required|string|max:32',
            'engine' => 'nullable|string|max:64',
            'luggage' => 'nullable|string|max:64',
            'features_text' => 'nullable|string',
            'status' => 'required|string|max:32',
            'badge' => 'nullable|string|max:40',
            'description' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $catLabels = [
            'city_car' => 'City Car',
            'mpv' => 'MPV Keluarga',
            'suv' => 'SUV',
            'premium' => 'VIP Luxury',
            'van' => 'Minibus Rombongan',
        ];

        $features = isset($v['features_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $v['features_text']))))
            : ($vehicle->features ?? []);

        $imageUrl = $vehicle->image;
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('vehicles', 'public');
            $imageUrl = '/storage/' . $path;

            VehicleImage::updateOrCreate(
                ['vehicle_id' => $vehicle->id, 'is_primary' => true],
                ['image_url' => $imageUrl, 'caption' => $v['name'] . ' — Eksterior', 'type' => 'eksterior']
            );
        }

        $vehicle->update([
            'name' => $v['name'],
            'brand' => $v['brand'],
            'category' => $v['category'],
            'category_label' => $catLabels[$v['category']] ?? 'MPV',
            'year' => $v['year'],
            'seats' => $v['seats'],
            'transmission' => $v['transmission_short'] === 'Matic' ? 'Automatic (CVT)' : 'Manual',
            'transmission_short' => $v['transmission_short'],
            'fuel' => $v['fuel'],
            'engine' => $v['engine'] ?? $vehicle->engine,
            'luggage' => $v['luggage'] ?? $vehicle->luggage,
            'features' => $features,
            'status' => $v['status'],
            'badge' => $v['badge'] ?? $vehicle->badge,
            'description' => $v['description'] ?? $vehicle->description,
            'image' => $imageUrl,
            'self_drive' => $request->boolean('self_drive'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Armada', "Memperbarui unit armada: {$vehicle->name}");
        return back()->with('success', "Unit {$vehicle->name} berhasil diperbarui.");
    }

    public function updateArmadaStatus(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;

        $v = $request->validate([
            'status' => 'required|in:Tersedia,Terbatas,Penuh,Maintenance',
        ]);

        $vehicle = Vehicle::findOrFail($id);
        $newStatus = $v['status'];
        $vehicle->update(['status' => $newStatus]);

        $this->logActivity('Edit', 'Armada', "Mengubah status unit {$vehicle->name} menjadi {$newStatus}");
        return back()->with('success', "Status unit {$vehicle->name} diperbarui.");
    }

    public function deleteArmada(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $vehicle = Vehicle::findOrFail($id);

        $used = $vehicle->bookings()->exists()
            || $vehicle->blockedDates()->exists()
            || Booking::where('unit_name', $vehicle->name)->exists();

        if ($used) {
            return back()->with('error', "Unit \"{$vehicle->name}\" tidak dapat dihapus karena sudah pernah digunakan pada riwayat booking atau blokir tanggal. Silakan nonaktifkan melalui tombol Edit.");
        }

        $name = $vehicle->name;
        $vehicle->delete();

        $this->logActivity('Hapus', 'Armada', "Menghapus unit armada: {$name}");
        return back()->with('success', 'Unit armada berhasil dihapus.');
    }

    public function storeArmadaImage(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|in:eksterior,interior,bagasi',
            'caption' => 'nullable|string|max:150',
            'image_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image_file')->store('vehicles', 'public');
        $vehicle = Vehicle::find($v['vehicle_id']);

        VehicleImage::create([
            'vehicle_id' => $v['vehicle_id'],
            'image_url' => '/storage/' . $path,
            'caption' => $v['caption'] ?: ($vehicle->name . ' — ' . ucfirst($v['type'])),
            'type' => $v['type'],
            'is_primary' => false,
            'sort_order' => VehicleImage::where('vehicle_id', $v['vehicle_id'])->count() + 1,
        ]);

        $this->logActivity('Tambah', 'Galeri Armada', "Menambahkan foto {$v['type']} untuk {$vehicle->name}");
        return back()->with('success', "Foto galeri {$vehicle->name} berhasil ditambahkan.");
    }

    public function updateArmadaImage(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $img = VehicleImage::with('vehicle')->findOrFail($id);
        $v = $request->validate([
            'type' => 'required|in:eksterior,interior,bagasi',
            'caption' => 'nullable|string|max:150',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageUrl = $img->image_url;
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('vehicles', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $img->update([
            'type' => $v['type'],
            'caption' => $v['caption'] ?: $img->caption,
            'image_url' => $imageUrl,
        ]);

        $this->logActivity('Edit', 'Galeri Armada', 'Memperbarui foto galeri ' . ($img->vehicle?->name ?? '-'));
        return back()->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function deleteArmadaImage(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $img = VehicleImage::with('vehicle')->findOrFail($id);
        $unitName = $img->vehicle?->name ?? '-';
        $img->delete();

        $this->logActivity('Hapus', 'Galeri Armada', "Menghapus foto galeri {$unitName}");
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    // 3. Master Daftar Harga (vehicle_pricings)
    private function durationPackageMap(): array
    {
        return RentalDuration::pluck('package_code', 'label')->all();
    }

    private function inferBookingPackageCode(string $durationLabel, array $durationMap): string
    {
        if (isset($durationMap[$durationLabel])) {
            return $durationMap[$durationLabel];
        }
        $lower = strtolower($durationLabel);
        if (str_contains($lower, '12 jam')) return '12h';
        if (str_contains($lower, 'minggu') || str_contains($lower, '7 hari')) return 'weekly';
        if (str_contains($lower, 'bulan') || str_contains($lower, '30 hari')) return 'monthly';
        return '24h';
    }

    private function isPricingUsed(VehiclePricing $p, $bookings, array $durationMap): bool
    {
        $unitName = $p->vehicle?->name;
        foreach ($bookings as $b) {
            $sameVehicle = ($b->vehicle_id && $b->vehicle_id === $p->vehicle_id)
                || ($unitName && $b->unit_name === $unitName);
            if (!$sameVehicle) continue;

            $bService = strtolower((string) $b->service_type) === 'lepas kunci' ? 'self_drive' : 'with_driver';
            if ($bService !== $p->service_type) continue;

            $bPkg = $this->inferBookingPackageCode((string) $b->duration_label, $durationMap);
            if ($bPkg === $p->package_code) {
                return true;
            }
        }
        return false;
    }

    public function harga()
    {
        if ($r = $this->ensureAuth()) return $r;
        $bookings = Booking::select(['vehicle_id', 'unit_name', 'service_type', 'duration_label'])->get();
        $durationMap = $this->durationPackageMap();

        $pricings = VehiclePricing::with('vehicle')
            ->orderBy('vehicle_id')
            ->orderBy('service_type')
            ->get()
            ->map(function ($p) use ($bookings, $durationMap) {
                $p->has_history = $this->isPricingUsed($p, $bookings, $durationMap);
                return $p;
            });

        return view('admin.harga', [
            'pricings' => $pricings,
            'vehicles' => Vehicle::orderBy('sort_order')->get(),
        ]);
    }

    public function storeHarga(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_type' => 'required|in:self_drive,with_driver',
            'package_code' => 'required|in:12h,24h,weekly,monthly',
            'price' => 'required|integer|min:0',
            'included_text' => 'nullable|string',
            'excluded_text' => 'nullable|string',
        ]);

        $svcLabel = $v['service_type'] === 'self_drive' ? 'Lepas Kunci' : 'Dengan Sopir';
        $pkgLabels = ['12h' => '12 Jam', '24h' => '24 Jam', 'weekly' => 'Mingguan (7 Hari)', 'monthly' => 'Bulanan (30 Hari)'];
        $packageLabel = $svcLabel . ' ' . ($pkgLabels[$v['package_code']] ?? $v['package_code']);

        $included = !empty($v['included_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $v['included_text']))))
            : ['Unit bersih & terawat', 'Gratis antar-jemput Bandara/Pelabuhan'];
        $excluded = !empty($v['excluded_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $v['excluded_text']))))
            : ['BBM', 'Parkir & overtime'];

        $pricing = VehiclePricing::updateOrCreate(
            ['vehicle_id' => $v['vehicle_id'], 'service_type' => $v['service_type'], 'package_code' => $v['package_code']],
            ['package_label' => $packageLabel, 'price' => (int) $v['price'], 'included' => $included, 'excluded' => $excluded, 'is_active' => true]
        );

        $unitName = Vehicle::find($v['vehicle_id'])?->name ?? '-';
        $this->logActivity('Tambah', 'Harga', "Menambahkan/memperbarui paket {$unitName} ({$packageLabel})");
        return back()->with('success', "Paket harga {$unitName} ({$packageLabel}) berhasil ditambahkan.");
    }

    public function updateHarga(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $pricing = VehiclePricing::with('vehicle')->findOrFail($id);
        $v = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_type' => 'required|in:self_drive,with_driver',
            'package_code' => 'required|in:12h,24h,weekly,monthly',
            'price' => 'required|integer|min:0',
            'included_text' => 'nullable|string',
            'excluded_text' => 'nullable|string',
        ]);

        $duplicate = VehiclePricing::where('vehicle_id', $v['vehicle_id'])
            ->where('service_type', $v['service_type'])
            ->where('package_code', $v['package_code'])
            ->where('id', '!=', $id)
            ->exists();

        if ($duplicate) {
            return back()->with('error', 'Kombinasi unit, skema sewa, dan paket waktu tersebut sudah ada.');
        }

        $svcLabel = $v['service_type'] === 'self_drive' ? 'Lepas Kunci' : 'Dengan Sopir';
        $pkgLabels = ['12h' => '12 Jam', '24h' => '24 Jam', 'weekly' => 'Mingguan (7 Hari)', 'monthly' => 'Bulanan (30 Hari)'];
        $packageLabel = $svcLabel . ' ' . ($pkgLabels[$v['package_code']] ?? $v['package_code']);

        $newPrice = (int) $v['price'];
        $updateData = [
            'vehicle_id' => $v['vehicle_id'],
            'service_type' => $v['service_type'],
            'package_code' => $v['package_code'],
            'package_label' => $packageLabel,
            'price' => $newPrice,
            'is_active' => true,
        ];
        if (array_key_exists('included_text', $v) && $v['included_text'] !== null) {
            $updateData['included'] = array_values(array_filter(array_map('trim', explode("\n", $v['included_text']))));
        }
        if (array_key_exists('excluded_text', $v) && $v['excluded_text'] !== null) {
            $updateData['excluded'] = array_values(array_filter(array_map('trim', explode("\n", $v['excluded_text']))));
        }

        $pricing->update($updateData);
        $pricing->refresh();

        $unitName = $pricing->vehicle?->name ?? '-';
        $this->logActivity('Edit', 'Harga', "Memperbarui tarif {$unitName} ({$pricing->package_label}) menjadi Rp " . number_format($newPrice, 0, ',', '.'));
        return back()->with('success', "Tarif {$pricing->package_label} berhasil diperbarui.");
    }

    public function deleteHarga(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $pricing = VehiclePricing::with('vehicle')->findOrFail($id);
        $label = ($pricing->vehicle?->name ?? '-') . " ({$pricing->package_label})";

        $bookings = Booking::select(['vehicle_id', 'unit_name', 'service_type', 'duration_label'])->get();
        if ($this->isPricingUsed($pricing, $bookings, $this->durationPackageMap())) {
            return back()->with('error', "Paket harga {$label} tidak dapat dihapus karena sudah pernah digunakan pada riwayat booking.");
        }

        $pricing->delete();

        $this->logActivity('Hapus', 'Harga', "Menghapus paket harga {$label}");
        return back()->with('success', "Paket harga {$label} berhasil dihapus.");
    }

    // 4. Master Layanan (services)
    public function layanan()
    {
        if ($r = $this->ensureAuth()) return $r;
        $usedServices = Booking::pluck('service_type')
            ->map(fn ($v) => strtolower(trim((string) $v)))
            ->unique()
            ->all();

        $services = Service::orderBy('sort_order')->get()->map(function ($svc) use ($usedServices) {
            $svc->has_history = in_array(strtolower(trim($svc->short_title)), $usedServices, true)
                || in_array(strtolower(trim($svc->title)), $usedServices, true);
            return $svc;
        });

        return view('admin.layanan', [
            'services' => $services,
        ]);
    }

    public function storeLayanan(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'short_title' => 'required|string|max:60',
            'icon' => 'required|string|max:64',
            'price_from' => 'required|string|max:80',
            'summary' => 'required|string',
            'highlights_text' => 'nullable|string',
        ]);
        $highlights = !empty($data['highlights_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $data['highlights_text']))))
            : ['Layanan resmi Bintang Rental Batam'];

        $service = Service::create([
            'slug' => Str::slug($data['short_title']) . '-' . rand(10, 99),
            'title' => $data['title'],
            'short_title' => $data['short_title'],
            'icon' => $data['icon'],
            'price_from' => $data['price_from'],
            'summary' => $data['summary'],
            'highlights' => $highlights,
            'is_active' => true,
            'sort_order' => Service::count() + 1,
        ]);

        $this->logActivity('Tambah', 'Layanan', "Menambahkan layanan baru: {$service->title}");
        return back()->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function updateLayanan(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $service = Service::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'short_title' => 'required|string|max:60',
            'icon' => 'required|string|max:64',
            'price_from' => 'required|string|max:80',
            'summary' => 'required|string',
            'highlights_text' => 'nullable|string',
        ]);

        $highlights = !empty($data['highlights_text'])
            ? array_values(array_filter(array_map('trim', explode("\n", $data['highlights_text']))))
            : ($service->highlights ?? []);

        $service->update([
            'title' => $data['title'],
            'short_title' => $data['short_title'],
            'icon' => $data['icon'],
            'price_from' => $data['price_from'],
            'summary' => $data['summary'],
            'highlights' => $highlights,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Layanan', "Memperbarui layanan: {$service->title}");
        return back()->with('success', "Layanan \"{$service->title}\" berhasil diperbarui.");
    }

    public function deleteLayanan(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $service = Service::findOrFail($id);

        $used = Booking::where('service_type', $service->short_title)
            ->orWhere('service_type', $service->title)
            ->exists();

        if ($used) {
            return back()->with('error', "Layanan \"{$service->title}\" tidak dapat dihapus karena sudah digunakan pada riwayat booking. Silakan nonaktifkan melalui tombol Edit.");
        }

        $title = $service->title;
        $service->delete();

        $this->logActivity('Hapus', 'Layanan', "Menghapus layanan: {$title}");
        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    // 4b. Master Durasi Sewa (rental_durations)
    public function durasi()
    {
        if ($r = $this->ensureAuth()) return $r;
        return view('admin.durasi', [
            'durations' => RentalDuration::orderBy('sort_order')->get(),
        ]);
    }

    public function storeDurasi(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'label' => 'required|string|max:80',
            'package_code' => 'required|in:12h,24h,weekly,monthly',
            'multiplier' => 'required|integer|min:1|max:365',
        ]);
        $dur = RentalDuration::create([
            'label' => $v['label'],
            'package_code' => $v['package_code'],
            'multiplier' => $v['multiplier'],
            'sort_order' => RentalDuration::count() + 1,
            'is_active' => true,
        ]);

        $this->logActivity('Tambah', 'Durasi Sewa', "Menambahkan durasi sewa: {$dur->label} ({$dur->package_code} x{$dur->multiplier})");
        return back()->with('success', "Durasi \"{$v['label']}\" berhasil ditambahkan.");
    }

    public function updateDurasi(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $duration = RentalDuration::findOrFail($id);
        $v = $request->validate([
            'label' => 'required|string|max:80',
            'package_code' => 'required|in:12h,24h,weekly,monthly',
            'multiplier' => 'required|integer|min:1|max:365',
        ]);
        $duration->update([
            'label' => $v['label'],
            'package_code' => $v['package_code'],
            'multiplier' => $v['multiplier'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Durasi Sewa', "Memperbarui durasi sewa: {$duration->label}");
        return back()->with('success', "Durasi \"{$duration->label}\" berhasil diperbarui.");
    }

    public function deleteDurasi(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $dur = RentalDuration::findOrFail($id);
        $label = $dur->label;
        $dur->delete();

        $this->logActivity('Hapus', 'Durasi Sewa', "Menghapus durasi sewa: {$label}");
        return back()->with('success', 'Durasi sewa berhasil dihapus.');
    }

    // 5. Blokir Tanggal (blocked_dates)
    public function blokirTanggal()
    {
        if ($r = $this->ensureAuth()) return $r;
        return view('admin.blokir-tanggal', [
            'vehicles' => Vehicle::orderBy('sort_order')->get(),
            'blockedDates' => BlockedDate::with('vehicle')->latest()->get(),
        ]);
    }

    public function storeBlokirTanggal(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:200',
        ]);
        $bd = BlockedDate::create([
            'vehicle_id' => $v['vehicle_id'],
            'start_date' => $v['start_date'],
            'end_date' => $v['end_date'],
            'reason' => $v['reason'],
            'created_by' => Auth::id(),
        ]);
        $unitName = Vehicle::find($v['vehicle_id'])?->name ?? '-';
        $this->logActivity('Tambah', 'Blokir Tanggal', "Memblokir {$unitName} ({$v['start_date']} s/d {$v['end_date']}): {$v['reason']}");
        return back()->with('success', 'Jadwal blokir tanggal unit berhasil disimpan ke database.');
    }

    public function updateBlokirTanggal(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $bd = BlockedDate::findOrFail($id);
        $v = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:200',
        ]);

        $bd->update([
            'vehicle_id' => $v['vehicle_id'],
            'start_date' => $v['start_date'],
            'end_date' => $v['end_date'],
            'reason' => $v['reason'],
        ]);

        $unitName = Vehicle::find($v['vehicle_id'])?->name ?? '-';
        $this->logActivity('Edit', 'Blokir Tanggal', "Memperbarui blokir {$unitName} ({$v['start_date']} s/d {$v['end_date']}): {$v['reason']}");
        return back()->with('success', 'Jadwal blokir tanggal unit berhasil diperbarui.');
    }

    public function deleteBlokirTanggal(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $bd = BlockedDate::with('vehicle')->findOrFail($id);
        $desc = ($bd->vehicle?->name ?? '-') . " ({$bd->start_date->format('Y-m-d')} s/d {$bd->end_date->format('Y-m-d')})";
        $bd->delete();

        $this->logActivity('Hapus', 'Blokir Tanggal', "Menghapus blokir tanggal {$desc}");
        return back()->with('success', 'Jadwal blokir berhasil dihapus.');
    }

    // 6. Panduan Wisata & Testimoni (articles + testimonials)
    public function konten()
    {
        if ($r = $this->ensureAuth()) return $r;
        return view('admin.konten', [
            'articles' => Article::latest()->get(),
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }

    public function storeArticle(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:64',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image_files' => 'nullable|array',
            'image_files.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gallery = [];
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $gallery[] = '/storage/' . $file->store('articles', 'public');
            }
        }
        $mainImage = $gallery[0] ?? '/storage/articles/hero-batam.jpg';
        if (empty($gallery)) {
            $gallery = [$mainImage];
        }

        $article = Article::create([
            'slug' => Str::slug($v['title']) . '-' . rand(10, 99),
            'category' => $v['category'],
            'title' => $v['title'],
            'excerpt' => $v['excerpt'],
            'content' => $v['content'],
            'image' => $mainImage,
            'gallery' => $gallery,
            'published_at' => now(),
        ]);

        $this->logActivity('Tambah', 'Artikel', "Menerbitkan artikel: {$article->title}");
        return back()->with('success', 'Artikel panduan wisata berhasil ditambahkan.');
    }

    public function updateArticle(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $article = Article::findOrFail($id);
        $v = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:64',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'image_files' => 'nullable|array',
            'image_files.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string',
        ]);

        $gallery = $article->gallery ?? ($article->image ? [$article->image] : []);

        // Hapus foto tertentu jika dicentang untuk dihapus
        $toRemove = $v['remove_gallery'] ?? [];
        if (!empty($toRemove)) {
            $gallery = array_values(array_filter($gallery, fn ($path) => !in_array($path, $toRemove, true)));
        }

        // Tambahkan foto baru ke galeri yang sudah ada
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $gallery[] = '/storage/' . $file->store('articles', 'public');
            }
        }

        $mainImage = $gallery[0] ?? ($article->image ?: '/storage/articles/hero-batam.jpg');
        if (empty($gallery)) {
            $gallery = [$mainImage];
        }

        $article->update([
            'category' => $v['category'],
            'title' => $v['title'],
            'excerpt' => $v['excerpt'],
            'content' => $v['content'],
            'image' => $mainImage,
            'gallery' => $gallery,
        ]);

        $this->logActivity('Edit', 'Artikel', "Memperbarui artikel: {$article->title}");
        return back()->with('success', "Artikel \"{$article->title}\" berhasil diperbarui.");
    }

    public function deleteArticle(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $art = Article::findOrFail($id);
        $title = $art->title;
        $art->delete();

        $this->logActivity('Hapus', 'Artikel', "Menghapus artikel: {$title}");
        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    public function storeTestimonial(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_role' => 'nullable|string|max:120',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoUrl = null;
        if ($request->hasFile('photo_file')) {
            $photoUrl = '/storage/' . $request->file('photo_file')->store('testimonials', 'public');
        }

        Testimonial::create([
            'customer_name' => $v['customer_name'],
            'customer_role' => $v['customer_role'] ?? null,
            'rating' => $v['rating'],
            'content' => $v['content'],
            'photo' => $photoUrl,
            'source' => 'Google Review',
            'reviewed_at' => now(),
        ]);

        $this->logActivity('Tambah', 'Testimoni', "Menambahkan testimoni dari {$v['customer_name']}");
        return back()->with('success', 'Testimoni pelanggan berhasil ditambahkan.');
    }

    public function updateTestimonial(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $t = Testimonial::findOrFail($id);
        $v = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_role' => 'nullable|string|max:120',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoUrl = $t->photo;
        if ($request->hasFile('photo_file')) {
            $photoUrl = '/storage/' . $request->file('photo_file')->store('testimonials', 'public');
        }

        $t->update([
            'customer_name' => $v['customer_name'],
            'customer_role' => $v['customer_role'] ?? null,
            'rating' => $v['rating'],
            'content' => $v['content'],
            'photo' => $photoUrl,
        ]);

        $this->logActivity('Edit', 'Testimoni', "Memperbarui testimoni dari {$t->customer_name}");
        return back()->with('success', "Testimoni dari {$t->customer_name} berhasil diperbarui.");
    }

    public function deleteTestimonial(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $t = Testimonial::findOrFail($id);
        $name = $t->customer_name;
        $t->delete();

        $this->logActivity('Hapus', 'Testimoni', "Menghapus testimoni dari {$name}");
        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    // 7. Master FAQ & Syarat (faqs + terms)
    public function faq()
    {
        if ($r = $this->ensureAuth()) return $r;
        return view('admin.faq', [
            'faqs' => Faq::orderBy('sort_order')->get(),
            'terms' => Term::orderBy('sort_order')->get(),
        ]);
    }

    public function storeFaq(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:64',
        ]);
        Faq::create([
            'question' => $v['question'],
            'answer' => $v['answer'],
            'category' => $v['category'] ?? 'Umum',
            'sort_order' => Faq::count() + 1,
        ]);

        $this->logActivity('Tambah', 'FAQ', "Menambahkan FAQ: {$v['question']}");
        return back()->with('success', 'FAQ baru berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $faq = Faq::findOrFail($id);
        $v = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:64',
        ]);
        $faq->update([
            'question' => $v['question'],
            'answer' => $v['answer'],
            'category' => $v['category'] ?? 'Umum',
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'FAQ', "Memperbarui FAQ: {$faq->question}");
        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function deleteFaq(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $faq = Faq::findOrFail($id);
        $q = $faq->question;
        $faq->delete();

        $this->logActivity('Hapus', 'FAQ', "Menghapus FAQ: {$q}");
        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function storeTerm(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'title' => 'required|string|max:150',
            'items_text' => 'required|string',
        ]);
        $items = array_values(array_filter(array_map('trim', explode("\n", $v['items_text']))));
        Term::create([
            'title' => $v['title'],
            'icon' => 'description',
            'items' => $items,
            'sort_order' => Term::count() + 1,
        ]);

        $this->logActivity('Tambah', 'Syarat & Ketentuan', "Menambahkan syarat: {$v['title']}");
        return back()->with('success', 'Syarat & Ketentuan berhasil ditambahkan.');
    }

    public function updateTerm(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $term = Term::findOrFail($id);
        $v = $request->validate([
            'title' => 'required|string|max:150',
            'items_text' => 'required|string',
        ]);
        $items = array_values(array_filter(array_map('trim', explode("\n", $v['items_text']))));
        $term->update([
            'title' => $v['title'],
            'items' => $items,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Syarat & Ketentuan', "Memperbarui syarat: {$term->title}");
        return back()->with('success', 'Syarat & Ketentuan berhasil diperbarui.');
    }

    public function deleteTerm(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $term = Term::findOrFail($id);
        $title = $term->title;
        $term->delete();

        $this->logActivity('Hapus', 'Syarat & Ketentuan', "Menghapus syarat: {$title}");
        return back()->with('success', 'Syarat & Ketentuan berhasil dihapus.');
    }

    // 8. Master Kontak, Lokasi Jemput & Pesan (contacts + pickup_locations + contact_messages)
    public function kontak()
    {
        if ($r = $this->ensureAuth()) return $r;
        $usedLocations = Booking::pluck('pickup_location')->unique()->all();
        $locations = PickupLocation::orderBy('sort_order')->get()->map(function ($loc) use ($usedLocations) {
            $loc->has_history = in_array($loc->name, $usedLocations, true);
            return $loc;
        });

        return view('admin.kontak', [
            'contact' => Contact::first(),
            'locations' => $locations,
            'messages' => ContactMessage::latest()->get(),
        ]);
    }

    public function updateKontak(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $contact = Contact::firstOrFail();
        $v = $request->validate([
            'brand_name' => 'required|string|max:150',
            'phone_display' => 'required|string|max:32',
            'whatsapp_number' => 'required|string|max:32',
            'email' => 'required|email',
            'address' => 'required|string',
            'operating_hours' => 'required|string',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'brand_name' => $v['brand_name'],
            'phone_display' => $v['phone_display'],
            'phone_intl' => FrontendData::formatPhoneIntl($v['whatsapp_number']),
            'whatsapp_number' => $v['whatsapp_number'],
            'email' => $v['email'],
            'address' => $v['address'],
            'operating_hours' => $v['operating_hours'],
            'instagram_url' => $v['instagram_url'] ?? null,
            'facebook_url' => $v['facebook_url'] ?? null,
            'tiktok_url' => $v['tiktok_url'] ?? null,
        ];

        if ($request->hasFile('logo_file')) {
            $data['logo'] = '/storage/' . $request->file('logo_file')->store('brand', 'public');
        }

        $contact->update($data);

        $this->logActivity('Edit', 'Kontak', 'Memperbarui profil kontak, logo & alamat garasi Batam');
        return back()->with('success', 'Informasi kontak & logo berhasil diperbarui.');
    }

    public function storeLocation(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:32',
            'notes' => 'nullable|string|max:255',
        ]);
        $loc = PickupLocation::create([
            'name' => $v['name'],
            'slug' => Str::slug($v['name']) . '-' . rand(10, 99),
            'category' => $v['category'],
            'delivery_fee' => 0,
            'notes' => !empty($v['notes']) ? $v['notes'] : 'Gratis antar-jemput',
            'sort_order' => PickupLocation::count() + 1,
        ]);

        $this->logActivity('Tambah', 'Lokasi Jemput', "Menambahkan titik jemput baru: {$loc->name}");
        return back()->with('success', 'Lokasi antar-jemput baru berhasil ditambahkan.');
    }

    public function updateLocation(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $location = PickupLocation::findOrFail($id);
        $v = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:32',
            'notes' => 'nullable|string|max:255',
        ]);

        $location->update([
            'name' => $v['name'],
            'category' => $v['category'],
            'notes' => !empty($v['notes']) ? $v['notes'] : 'Gratis antar-jemput',
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Lokasi Jemput', "Memperbarui titik jemput: {$location->name}");
        return back()->with('success', "Lokasi \"{$location->name}\" berhasil diperbarui.");
    }

    public function deleteLocation(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $location = PickupLocation::findOrFail($id);

        if (Booking::where('pickup_location', $location->name)->exists()) {
            return back()->with('error', "Lokasi \"{$location->name}\" tidak dapat dihapus karena sudah memiliki riwayat booking. Silakan nonaktifkan melalui tombol Edit.");
        }

        $name = $location->name;
        $location->delete();

        $this->logActivity('Hapus', 'Lokasi Jemput', "Menghapus titik jemput: {$name}");
        return back()->with('success', 'Lokasi antar-jemput berhasil dihapus.');
    }

    // 9. Konten Beranda: Statistik & Keunggulan (trust_statistics + company_advantages)
    public function beranda()
    {
        if ($r = $this->ensureAuth()) return $r;
        return view('admin.beranda', [
            'stats' => TrustStatistic::orderBy('sort_order')->get(),
            'advantages' => CompanyAdvantage::orderBy('sort_order')->get(),
        ]);
    }

    public function storeStat(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'value' => 'required|string|max:64',
            'label' => 'required|string|max:120',
            'icon' => 'nullable|string|max:64',
        ]);
        TrustStatistic::create($v + ['sort_order' => TrustStatistic::count() + 1]);

        $this->logActivity('Tambah', 'Statistik', "Menambahkan statistik beranda: {$v['value']} — {$v['label']}");
        return back()->with('success', 'Statistik kepercayaan berhasil ditambahkan.');
    }

    public function updateStat(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $stat = TrustStatistic::findOrFail($id);
        $v = $request->validate([
            'value' => 'required|string|max:64',
            'label' => 'required|string|max:120',
            'icon' => 'nullable|string|max:64',
        ]);
        $stat->update([
            'value' => $v['value'],
            'label' => $v['label'],
            'icon' => $v['icon'] ?? $stat->icon,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Statistik', "Memperbarui statistik beranda: {$stat->value} — {$stat->label}");
        return back()->with('success', "Statistik \"{$stat->label}\" berhasil diperbarui.");
    }

    public function deleteStat(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $st = TrustStatistic::findOrFail($id);
        $label = "{$st->value} ({$st->label})";
        $st->delete();

        $this->logActivity('Hapus', 'Statistik', "Menghapus statistik beranda: {$label}");
        return back()->with('success', 'Statistik berhasil dihapus.');
    }

    public function storeAdvantage(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;
        $v = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:64',
        ]);
        CompanyAdvantage::create($v + ['sort_order' => CompanyAdvantage::count() + 1]);

        $this->logActivity('Tambah', 'Keunggulan', "Menambahkan keunggulan layanan: {$v['title']}");
        return back()->with('success', 'Keunggulan layanan berhasil ditambahkan.');
    }

    public function updateAdvantage(Request $request, int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $adv = CompanyAdvantage::findOrFail($id);
        $v = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:64',
        ]);
        $adv->update([
            'title' => $v['title'],
            'description' => $v['description'],
            'icon' => $v['icon'] ?: ($adv->icon ?? 'verified'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->logActivity('Edit', 'Keunggulan', "Memperbarui keunggulan layanan: {$adv->title}");
        return back()->with('success', "Keunggulan \"{$adv->title}\" berhasil diperbarui.");
    }

    public function deleteAdvantage(int $id)
    {
        if ($r = $this->ensureAuth()) return $r;
        $adv = CompanyAdvantage::findOrFail($id);
        $title = $adv->title;
        $adv->delete();

        $this->logActivity('Hapus', 'Keunggulan', "Menghapus keunggulan layanan: {$title}");
        return back()->with('success', 'Keunggulan berhasil dihapus.');
    }

    // 10. Log Aktivitas Admin (admin_logs)
    public function logs(Request $request)
    {
        if ($r = $this->ensureAuth()) return $r;

        $actionFilter = $request->query('action', 'all');
        $query = AdminLog::latest();
        if ($actionFilter !== 'all') {
            $query->where('action', $actionFilter);
        }

        return view('admin.log', [
            'logs' => $query->limit(200)->get(),
            'actionFilter' => $actionFilter,
        ]);
    }
}
