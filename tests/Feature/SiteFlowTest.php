<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible(): void
    {
        $this->seed();

        $routes = [
            route('home'),
            route('about'),
            route('services.index'),
            route('appointments.create'),
            route('contacts'),
            route('articles.index'),
            route('reviews.index'),
            route('sitemap'),
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_authenticated_user_can_create_appointment(): void
    {
        $this->seed();

        $user = User::factory()->create(['role' => 'client']);
        $service = Service::query()->firstOrFail();

        $response = $this->actingAs($user)->post(route('appointments.store'), [
            'service_id' => $service->id,
            'appointment_date' => now()->addDays(3)->toDateString(),
            'appointment_time' => '11:30',
            'customer_name' => 'Иван Клиент',
            'customer_phone' => '+7 (900) 111-22-33',
            'customer_email' => 'ivan@example.com',
            'car_model' => 'Toyota Camry',
            'notes' => 'Проверить ходовую часть.',
        ]);

        $response->assertRedirect(route('appointments.index'));
        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'service_id' => $service->id,
            'customer_name' => 'Иван Клиент',
            'status' => Appointment::STATUS_NEW,
        ]);
    }

    public function test_admin_panel_is_available_only_for_admins(): void
    {
        $this->seed();

        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($client)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
