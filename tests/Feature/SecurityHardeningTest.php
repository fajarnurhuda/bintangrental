<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_login_page_does_not_expose_default_credentials(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertDontSee('bintang123');
        $response->assertDontSee('Akun Demo Operasional');
    }

    public function test_guest_is_redirected_to_admin_login_when_accessing_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->post('/admin/booking/1/status', ['status' => 'Selesai'])->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_panel_or_login(): void
    {
        $nonAdmin = User::create([
            'name' => 'Regular User',
            'email' => 'customer@example.com',
            'password' => Hash::make('secret12345'),
        ]);

        $this->actingAs($nonAdmin)
            ->get('/admin')
            ->assertStatus(403);

        $this->post('/admin/login', [
            'email' => 'customer@example.com',
            'password' => 'secret12345',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_is_admin_attribute_is_not_mass_assignable(): void
    {
        $user = new User([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'secret12345',
            'is_admin' => true,
        ]);

        $this->assertFalse((bool) $user->is_admin);
    }

    public function test_admin_status_updates_reject_invalid_values_and_accept_valid_values(): void
    {
        $admin = User::where('email', 'admin@bintangrentalbatam.id')->firstOrFail();
        $booking = Booking::firstOrFail();
        $vehicle = Vehicle::firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.booking.status', $booking->id), ['status' => 'InvalidStatus'])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->post(route('admin.booking.status', $booking->id), ['status' => 'Dikonfirmasi'])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.armada.status', $vehicle->id), ['status' => 'Hacked'])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->post(route('admin.armada.status', $vehicle->id), ['status' => 'Tersedia'])
            ->assertSessionHasNoErrors();
    }
}
