<?php

namespace App\Support;

use App\Data\RentalData;
use App\Models\CompanyAdvantage;
use App\Models\Contact;
use App\Models\PickupLocation;
use App\Models\TrustStatistic;
use App\Models\Vehicle;

class FrontendData
{
    public static function normalizeWaNumber(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits ?: '6281270008899';
    }

    public static function formatPhoneIntl(?string $raw): string
    {
        $digits = self::normalizeWaNumber($raw);
        if (str_starts_with($digits, '62') && strlen($digits) > 5) {
            $rest = substr($digits, 2);
            $part1 = substr($rest, 0, 3);
            $part2 = substr($rest, 3, 4);
            $part3 = strlen($rest) > 7 ? '-' . substr($rest, 7) : '';
            return '+62 ' . $part1 . ($part2 !== '' ? '-' . $part2 : '') . $part3;
        }
        return '+' . $digits;
    }

    public static function waUrl(string $message = '', ?string $customNumber = null): string
    {
        $number = self::normalizeWaNumber($customNumber ?? self::contact()['whatsapp_number']);
        return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }

    public static function contact(): array
    {
        $c = Contact::where('is_active', true)->first();
        $pickupPoints = PickupLocation::where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('name')
            ->all();

        $stats = TrustStatistic::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($s) => [
                'value' => $s->value,
                'label' => $s->label,
                'icon' => $s->icon,
            ])
            ->all();

        if (!$c) {
            $fallback = RentalData::contact();
            $fallback['logo'] = asset('images/logo-bintang.jpeg');
            return $fallback;
        }

        return [
            'brand' => $c->brand_name,
            'short_name' => $c->short_name,
            'tagline' => $c->tagline ?? 'Batam · 24 Jam',
            'logo' => $c->logo ?: asset('images/logo-bintang.jpeg'),
            'phone_display' => $c->phone_display,
            'phone_intl' => self::formatPhoneIntl($c->whatsapp_number ?: $c->phone_display),
            'whatsapp_number' => $c->whatsapp_number,
            'email' => $c->email,
            'address' => $c->address,
            'short_address' => $c->short_address,
            'hours' => $c->operating_hours,
            'map_embed_url' => $c->map_embed_url,
            'instagram_url' => $c->instagram_url ?: 'https://instagram.com/bintangrentalbatam',
            'facebook_url' => $c->facebook_url ?: 'https://facebook.com/bintangrentalbatam',
            'tiktok_url' => $c->tiktok_url ?: 'https://tiktok.com/@bintangrentalbatam',
            'pickup_points' => count($pickupPoints) > 0 ? $pickupPoints : RentalData::contact()['pickup_points'],
            'stats' => count($stats) > 0 ? $stats : RentalData::contact()['stats'],
        ];
    }

    public static function formatVehicle(Vehicle $v): array
    {
        $pricings = $v->relationLoaded('pricings') ? $v->pricings : $v->pricings()->get();

        $getPrice = function (string $svc, string $pkg) use ($pricings): int {
            $match = $pricings->first(fn ($p) => $p->service_type === $svc && $p->package_code === $pkg);
            return $match ? (int) $match->price : 0;
        };

        $selfPkg = $pricings->first(fn ($p) => $p->service_type === 'self_drive');
        $driverPkg = $pricings->first(fn ($p) => $p->service_type === 'with_driver');

        return [
            'id' => $v->id,
            'slug' => $v->slug,
            'name' => $v->name,
            'brand' => $v->brand,
            'category' => $v->category,
            'category_label' => $v->category_label,
            'year' => $v->year,
            'seats' => $v->seats,
            'transmission' => $v->transmission,
            'transmission_short' => $v->transmission_short,
            'fuel' => $v->fuel,
            'engine' => $v->engine ?? '-',
            'luggage' => $v->luggage ?? '-',
            'badge' => $v->badge ?? 'Tersedia',
            'badge_color' => $v->badge_color ?? 'primary',
            'status' => $v->status,
            'bookings_count' => (int) ($v->bookings_count ?? 0),
            'self_drive' => (bool) $v->self_drive,
            'with_driver' => (bool) $v->with_driver,
            'price_self_12h' => $getPrice('self_drive', '12h'),
            'price_self_24h' => $getPrice('self_drive', '24h'),
            'price_self_weekly' => $getPrice('self_drive', 'weekly'),
            'price_self_monthly' => $getPrice('self_drive', 'monthly'),
            'price_driver_12h' => $getPrice('with_driver', '12h'),
            'price_driver_24h' => $getPrice('with_driver', '24h'),
            'price_driver_weekly' => $getPrice('with_driver', 'weekly'),
            'image' => $v->image,
            'description' => $v->description ?? '',
            'features' => $v->features ?? [],
            'included_self' => $selfPkg?->included ?? ['Unit bersih & terawat', 'Gratis antar-jemput Bandara/Pelabuhan'],
            'excluded_self' => $selfPkg?->excluded ?? ['BBM', 'Parkir & overtime'],
            'included_driver' => $driverPkg?->included ?? ['Unit + Sopir berpengalaman Batam', 'Gratis antar-jemput Bandara/Pelabuhan'],
            'excluded_driver' => $driverPkg?->excluded ?? ['BBM sesuai pemakaian', 'Parkir & makan sopir'],
        ];
    }

    public static function vehicles(): array
    {
        return Vehicle::with('pricings')
            ->withCount('bookings')
            ->where('is_active', true)
            ->orderByDesc('bookings_count')
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($v) => self::formatVehicle($v))
            ->all();
    }

    public static function advantages(): array
    {
        return CompanyAdvantage::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($a) => [
                'title' => $a->title,
                'description' => $a->description,
                'icon' => $a->icon,
            ])
            ->all();
    }
}
