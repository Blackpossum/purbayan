<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_jadwal_page_renders_schedule_table_and_filter_controls(): void
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Ruang Rapat A',
            'capacity' => 20,
            'description' => 'Ruang rapat utama',
        ]);

        $tomorrow = today()->addDay()->format('Y-m-d');

        Booking::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'renter_name' => $user->name,
            'renter_phone' => '08123456789',
            'department' => 'IT',
            'date' => $tomorrow,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Rapat koordinasi mingguan',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($user)->get(route('jadwal.page'));

        $response->assertOk();
        $response->assertSee('id="scheduleTableBody"', false);
        $response->assertSee('id="scheduleEmptyRow"', false);
        $response->assertSee('id="datePickerFilter"', false);
        $response->assertSee('data-date="' . $tomorrow . '"', false);
        $response->assertSee('Ruang Rapat A');
    }

    public function test_completed_bookings_appear_in_calendar_but_not_in_schedule_table(): void
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Aula Utama',
            'capacity' => 50,
            'description' => 'Aula serbaguna',
        ]);

        $yesterday = today()->subDay()->format('Y-m-d');

        Booking::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'renter_name' => 'Budi Selesai',
            'renter_phone' => '08123456780',
            'department' => 'Umum',
            'date' => $yesterday,
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'purpose' => 'Acara kemarin yang sudah selesai',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($user)->get(route('jadwal.page'));

        $response->assertOk();
        $response->assertSee('Acara kemarin yang sudah selesai');
        $response->assertDontSee('data-date="' . $yesterday . '"', false);
    }
}
