<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use DatabaseTransactions;
    public function test_all_public_pages_return_200(): void
    {
        $routes = [
            '/',
            '/armada',
            '/armada/toyota-avanza-veloz',
            '/layanan',
            '/layanan/lepas-kunci',
            '/harga',
            '/artikel',
            '/artikel/rute-wisata-jembatan-barelang-batam',
            '/faq',
            '/syarat-ketentuan',
            '/kontak',
            '/booking',
            '/booking/jadwal',
            '/booking/konfirmasi',
            '/admin/login',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_all_admin_pages_return_200_when_authenticated(): void
    {
        $admin = User::where('email', 'admin@bintangrentalbatam.id')->firstOrFail();

        $adminRoutes = [
            '/admin',
            '/admin/armada',
            '/admin/harga',
            '/admin/layanan',
            '/admin/durasi',
            '/admin/blokir-tanggal',
            '/admin/konten',
            '/admin/faq',
            '/admin/kontak',
            '/admin/beranda',
            '/admin/log',
        ];

        foreach ($adminRoutes as $uri) {
            $response = $this->actingAs($admin)->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_booking_rejects_blocked_dates(): void
    {
        // Toyota Fortuner VRZ diblokir pada 2026-12-15 s/d 2026-12-17 di seeder
        $response = $this->post('/booking', [
            'unit_slug' => 'toyota-fortuner-vrz',
            'service' => 'Dengan Sopir',
            'duration' => '24 Jam (1 Hari)',
            'pickup_location' => 'Bandara Hang Nadim (BTH)',
            'pickup_date' => '2026-12-16T09:00',
            'flight_number' => 'Lion Air JT 372',
            'customer_name' => 'Test User',
            'customer_phone' => '081200001111',
            'customer_email' => 'test@example.com',
            'notes' => 'Antar ke hotel',
            'estimated_total' => 1300000,
        ]);

        $response->assertSessionHasErrors('pickup_date');
    }

    public function test_booking_draft_redirects_cleanly_and_server_computes_price(): void
    {
        $draftRes = $this->post('/booking/draft', [
            'service' => 'Lepas Kunci',
            'location' => 'Bandara Hang Nadim (BTH)',
            'date' => '2026-12-28T09:00',
            'duration' => '24 Jam (1 Hari)',
        ]);
        $draftRes->assertRedirect('/booking');

        // Simulasi penyerang mengirim estimated_total=1 (manipulasi harga)
        $bookRes = $this->post('/booking', [
            'unit_slug' => 'honda-brio-rs',
            'service' => 'Lepas Kunci',
            'duration' => '24 Jam (1 Hari)',
            'pickup_location' => 'Bandara Hang Nadim (BTH)',
            'pickup_date' => '2026-12-28T09:00',
            'flight_number' => 'Batik Air ID 6860',
            'customer_name' => 'Budi Aman',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'notes' => 'Standar',
            'estimated_total' => 1,
        ]);

        $bookRes->assertRedirect('/booking/konfirmasi');
        $last = session('last_booking');
        $this->assertEquals(300000, $last['estimated_total']);
    }
}
