<?php

namespace Tests\Feature;

use App\Models\AquaDevice;
use App\Models\PilotRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquaSmartAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_primary_device_telemetry(): void
    {
        AquaDevice::create([
            'code' => 'AQ-101',
            'name' => 'Test Rezervuar',
            'location_type' => 'school',
            'water_level' => 83,
            'filter_efficiency' => 96,
            'pipe_status' => 'stable',
            'is_primary' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('83%');
        $response->assertSee('96%');
        $response->assertSee('AQ-101');
    }

    public function test_guest_can_submit_pilot_request_as_json(): void
    {
        $response = $this->postJson(route('pilot-requests.store'), [
            'name' => 'Jasur Toshmatov',
            'phone' => '+998 90 111 22 33',
            'org' => 'school',
            'note' => 'Maktabda sinab ko\'rmoqchimiz',
        ]);

        $response->assertCreated();
        $response->assertJson(['ok' => true]);
        $this->assertDatabaseHas('pilot_requests', [
            'name' => 'Jasur Toshmatov',
            'organization_type' => 'school',
            'status' => 'new',
        ]);
    }

    public function test_admin_can_view_dashboard_and_manage_devices_and_requests(): void
    {
        $admin = User::factory()->create();

        $device = AquaDevice::create([
            'code' => 'AQ-001',
            'name' => 'Asosiy stend',
            'location_type' => 'school',
            'water_level' => 78,
            'filter_efficiency' => 94,
            'pipe_status' => 'stable',
            'is_primary' => true,
        ]);

        $pilot = PilotRequest::create([
            'name' => 'Aziza',
            'phone' => '@aziza_uz',
            'organization_type' => 'home',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('AQ-001')
            ->assertSee('Aziza');

        $this->actingAs($admin)
            ->patch(route('admin.devices.update', $device), [
                'name' => 'Asosiy stend yangilandi',
                'location_type' => 'school',
                'water_level' => 65,
                'filter_efficiency' => 91,
                'pipe_status' => 'leak',
                'ultrasonic_status' => 'faol',
                'moisture_status' => 'faol',
                'filter_module_status' => 'tayyor',
                'wifi_status' => 'ulangan',
                'reclaimed_liters' => 20000,
                'is_primary' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('aqua_devices', [
            'id' => $device->id,
            'water_level' => 65,
            'pipe_status' => 'leak',
            'moisture_status' => 'ogohlantirish',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.devices.refresh-filter', $device))
            ->assertRedirect();

        $this->assertDatabaseHas('aqua_devices', [
            'id' => $device->id,
            'filter_efficiency' => 99,
            'pipe_status' => 'stable',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.requests.update', $pilot), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertDatabaseHas('pilot_requests', [
            'id' => $pilot->id,
            'status' => 'approved',
        ]);
    }
}
