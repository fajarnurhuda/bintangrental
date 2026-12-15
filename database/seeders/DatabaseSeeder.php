<?php

namespace Database\Seeders;

use App\Data\RentalData;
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
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Models\VehiclePricing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $adminEmail = env('ADMIN_EMAIL', 'admin@bintangrentalbatam.id');
        $adminPassword = env('ADMIN_PASSWORD');
        $existingAdmin = User::where('email', $adminEmail)->first();

        $adminData = [
            'name' => 'Admin Batam Centre',
            'email_verified_at' => now(),
        ];

        if ($adminPassword) {
            $adminData['password'] = Hash::make($adminPassword);
        } elseif (! $existingAdmin) {
            $adminData['password'] = Hash::make(Str::random(24));
        }

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            $adminData
        );

        if (! $admin->is_admin) {
            $admin->forceFill(['is_admin' => true])->save();
        }

        // 2. Vehicles, Pricings, Images
        foreach (RentalData::vehicles() as $idx => $v) {
            $vehicle = Vehicle::updateOrCreate(
                ['slug' => $v['slug']],
                [
                    'name' => $v['name'],
                    'brand' => $v['brand'],
                    'category' => $v['category'],
                    'category_label' => $v['category_label'],
                    'year' => $v['year'],
                    'seats' => $v['seats'],
                    'transmission' => $v['transmission'],
                    'transmission_short' => $v['transmission_short'],
                    'fuel' => $v['fuel'],
                    'engine' => $v['engine'],
                    'luggage' => $v['luggage'],
                    'badge' => $v['badge'],
                    'badge_color' => $v['badge_color'],
                    'status' => $v['status'],
                    'self_drive' => $v['self_drive'],
                    'with_driver' => $v['with_driver'],
                    'image' => $v['image'],
                    'gallery' => [$v['image']],
                    'description' => $v['description'],
                    'features' => $v['features'],
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                ]
            );

            VehicleImage::updateOrCreate(
                ['vehicle_id' => $vehicle->id, 'type' => 'eksterior'],
                [
                    'image_url' => $v['image'],
                    'caption' => $v['name'] . ' — Tampak Eksterior',
                    'is_primary' => true,
                    'sort_order' => 1,
                ]
            );

            $packages = [];
            if ($v['self_drive']) {
                $packages[] = ['self_drive', '12h', 'Lepas Kunci 12 Jam', $v['price_self_12h'], $v['included_self'], $v['excluded_self']];
                $packages[] = ['self_drive', '24h', 'Lepas Kunci 24 Jam', $v['price_self_24h'], $v['included_self'], $v['excluded_self']];
                $packages[] = ['self_drive', 'weekly', 'Lepas Kunci Mingguan (7 Hari)', $v['price_self_weekly'], $v['included_self'], $v['excluded_self']];
                $packages[] = ['self_drive', 'monthly', 'Lepas Kunci Bulanan (30 Hari)', $v['price_self_monthly'], $v['included_self'], $v['excluded_self']];
            }
            if ($v['with_driver']) {
                $packages[] = ['with_driver', '12h', 'Dengan Sopir 12 Jam', $v['price_driver_12h'], $v['included_driver'], $v['excluded_driver']];
                $packages[] = ['with_driver', '24h', 'Dengan Sopir 24 Jam', $v['price_driver_24h'], $v['included_driver'], $v['excluded_driver']];
                $packages[] = ['with_driver', 'weekly', 'Dengan Sopir Mingguan (7 Hari)', $v['price_driver_weekly'], $v['included_driver'], $v['excluded_driver']];
            }

            foreach ($packages as [$svcType, $pkgCode, $pkgLabel, $price, $inc, $exc]) {
                VehiclePricing::updateOrCreate(
                    ['vehicle_id' => $vehicle->id, 'service_type' => $svcType, 'package_code' => $pkgCode],
                    [
                        'package_label' => $pkgLabel,
                        'price' => $price,
                        'included' => $inc,
                        'excluded' => $exc,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 3. Services
        foreach (RentalData::services() as $idx => $s) {
            Service::updateOrCreate(
                ['slug' => $s['slug']],
                [
                    'title' => $s['title'],
                    'short_title' => $s['short_title'],
                    'icon' => $s['icon'],
                    'price_from' => $s['price_from'],
                    'summary' => $s['summary'],
                    'highlights' => $s['highlights'],
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 4. Bookings
        foreach (RentalData::defaultBookings() as $b) {
            $vehicle = Vehicle::where('name', $b['unit'])->first();
            Booking::updateOrCreate(
                ['booking_code' => $b['code']],
                [
                    'vehicle_id' => $vehicle?->id,
                    'unit_name' => $b['unit'],
                    'service_type' => $b['service'],
                    'duration_label' => $b['duration'],
                    'pickup_location' => $b['pickup'],
                    'start_at' => $b['date'],
                    'customer_name' => $b['customer'],
                    'customer_phone' => $b['phone'],
                    'estimated_total' => $b['total'],
                    'status' => $b['status'],
                ]
            );
        }

        // 5. Blocked Dates
        foreach (RentalData::defaultBlockedDates() as $bd) {
            $vehicle = Vehicle::where('name', $bd['unit'])->first();
            if ($vehicle) {
                BlockedDate::updateOrCreate(
                    ['vehicle_id' => $vehicle->id, 'start_date' => $bd['start'], 'end_date' => $bd['end']],
                    [
                        'reason' => $bd['reason'],
                        'created_by' => $admin->id,
                    ]
                );
            }
        }

        // 6. Testimonials
        foreach (RentalData::testimonials() as $t) {
            Testimonial::updateOrCreate(
                ['customer_name' => $t['name']],
                [
                    'customer_role' => $t['role'],
                    'rating' => $t['rating'],
                    'content' => $t['text'],
                    'source' => 'Google Review',
                    'reviewed_at' => now()->subDays(rand(2, 20))->toDateString(),
                    'is_featured' => true,
                ]
            );
        }

        // 7. Articles (Panduan Wisata)
        foreach (RentalData::articles() as $a) {
            Article::updateOrCreate(
                ['slug' => $a['slug']],
                [
                    'category' => $a['category'],
                    'title' => $a['title'],
                    'excerpt' => $a['excerpt'],
                    'content' => implode("\n\n", $a['content']),
                    'image' => $a['image'],
                    'read_time' => $a['read_time'],
                    'tags' => [$a['category'], 'Batam'],
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }

        // 8. FAQs
        foreach (RentalData::faqs() as $idx => $f) {
            Faq::updateOrCreate(
                ['question' => $f['q']],
                [
                    'answer' => $f['a'],
                    'category' => 'Umum',
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        // 9. Terms (Syarat & Ketentuan)
        foreach (RentalData::terms() as $idx => $term) {
            Term::updateOrCreate(
                ['title' => $term['title']],
                [
                    'icon' => $term['icon'],
                    'items' => $term['items'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        // 10. Contacts & Pickup Locations & Contact Messages
        $c = RentalData::contact();
        Contact::updateOrCreate(
            ['email' => $c['email']],
            [
                'brand_name' => $c['brand'],
                'short_name' => $c['short_name'],
                'tagline' => $c['tagline'],
                'phone_display' => $c['phone_display'],
                'phone_intl' => $c['phone_intl'],
                'whatsapp_number' => $c['whatsapp_number'],
                'address' => $c['address'],
                'short_address' => $c['short_address'],
                'operating_hours' => $c['hours'],
                'map_embed_url' => 'https://www.google.com/maps?q=Batam+Centre,+Kota+Batam,+Kepulauan+Riau&output=embed',
                'is_active' => true,
            ]
        );

        foreach ($c['pickup_points'] as $idx => $pt) {
            $cat = str_contains(strtolower($pt), 'bandara') ? 'bandara'
                : (str_contains(strtolower($pt), 'pelabuhan') ? 'pelabuhan'
                : (str_contains(strtolower($pt), 'wisata') ? 'wisata' : 'hotel'));

            PickupLocation::updateOrCreate(
                ['slug' => Str::slug($pt)],
                [
                    'name' => $pt,
                    'category' => $cat,
                    'delivery_fee' => 0,
                    'notes' => 'Gratis antar-jemput sesuai jadwal konfirmasi',
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        ContactMessage::updateOrCreate(
            ['phone' => '0812-8899-1122', 'subject' => 'Tanya Sewa Bulanan Korporat'],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi@batamtech.co.id',
                'message' => 'Halo admin, kami butuh 2 unit Avanza/Xpander untuk kontrak 3 bulan di Batamindo. Mohon penawaran resminya.',
                'status' => 'Baru',
            ]
        );

        // 11. Trust Statistics & Company Advantages
        $statIcons = ['history', 'directions_car', 'groups', 'star'];
        foreach ($c['stats'] as $idx => $st) {
            TrustStatistic::updateOrCreate(
                ['label' => $st['label']],
                [
                    'value' => $st['value'],
                    'icon' => $statIcons[$idx] ?? 'verified',
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        $advantages = [
            ['Unit Tahun Muda & Terawat', 'Seluruh armada rutin diservis di bengkel resmi, bersih, dan wangi sebelum serah terima.', 'verified'],
            ['Gratis Antar-Jemput Bandara', 'Layanan pengantaran dan penjemputan gratis di Bandara Hang Nadim dan pelabuhan utama Batam.', 'flight_land'],
            ['Harga Jelas Tanpa Biaya Tersembunyi', 'Tarif transparan untuk lepas kunci maupun dengan sopir, lengkap dengan rincian apa yang termasuk.', 'payments'],
            ['Layanan Darurat & Admin 24 Jam', 'Tim operasional siap membantu koordinasi penjemputan maupun kendala perjalanan kapan saja.', 'support_agent'],
        ];
        foreach ($advantages as $idx => $adv) {
            CompanyAdvantage::updateOrCreate(
                ['title' => $adv[0]],
                [
                    'description' => $adv[1],
                    'icon' => $adv[2],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }

        // 12. Rental Durations (Master Waktu / Durasi Sewa)
        $durations = [
            ['12 Jam', '12h', 1],
            ['24 Jam (1 Hari)', '24h', 1],
            ['2 Hari', '24h', 2],
            ['3 Hari', '24h', 3],
            ['Mingguan (7 Hari)', 'weekly', 1],
            ['Bulanan (30 Hari)', 'monthly', 1],
        ];
        foreach ($durations as $idx => $d) {
            RentalDuration::updateOrCreate(
                ['label' => $d[0]],
                [
                    'package_code' => $d[1],
                    'multiplier' => $d[2],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
