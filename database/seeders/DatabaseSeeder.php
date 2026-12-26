<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Login account for the admin panel
        User::create([
            'name' => 'Admin',
            'email' => 'admin@events.test',
            'role' => 'admin',
            'phone' => '09171234567',
            'is_active' => true,
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'staff@events.test',
            'role' => 'staff',
            'is_active' => true,
            'password' => 'password',
        ]);

        $hall = Venue::create([
            'name' => 'Grand Convention Hall',
            'city' => 'Pasay City',
            'address' => 'Diosdado Macapagal Blvd, Pasay City',
            'capacity' => 1500,
            'contact_number' => '0281234567',
        ]);

        $gym = Venue::create([
            'name' => 'University Gymnasium',
            'city' => 'Quezon City',
            'address' => 'Katipunan Ave, Quezon City',
            'capacity' => 800,
            'contact_number' => '0287654321',
        ]);

        Venue::create([
            'name' => 'Rooftop Garden Events Place',
            'city' => 'Makati City',
            'capacity' => 150,
            'is_available' => false,
        ]);

        $techConf = Event::create([
            'venue_id' => $hall->id,
            'title' => 'Tech Summit 2027',
            'description' => '<p>A one-day conference on software, AI, and startups.</p>',
            'tag_color' => '#6366f1',
            'start_date' => '2027-02-15',
            'end_date' => '2027-02-15',
            'status' => 'upcoming',
            'ticket_price' => 500,
            'max_attendees' => 1200,
        ]);

        $fair = Event::create([
            'venue_id' => $gym->id,
            'title' => 'Campus Job Fair',
            'description' => '<p>Meet employers hiring fresh graduates.</p>',
            'tag_color' => '#10b981',
            'start_date' => '2027-03-05',
            'end_date' => '2027-03-06',
            'status' => 'upcoming',
            'ticket_price' => 0,
            'max_attendees' => 700,
        ]);

        Event::create([
            'venue_id' => $gym->id,
            'title' => 'Intramurals Opening',
            'tag_color' => '#f59e0b',
            'start_date' => '2026-11-10',
            'status' => 'completed',
            'ticket_price' => 0,
        ]);

        Attendee::create(['event_id' => $techConf->id, 'full_name' => 'Maria Santos', 'email' => 'maria@example.test', 'phone' => '09181112222', 'ticket_type' => 'vip']);
        Attendee::create(['event_id' => $techConf->id, 'full_name' => 'Jose Reyes', 'email' => 'jose@example.test', 'ticket_type' => 'student']);
        Attendee::create(['event_id' => $techConf->id, 'full_name' => 'Ana Garcia', 'email' => 'ana@example.test', 'ticket_type' => 'regular', 'checked_in' => true]);
        Attendee::create(['event_id' => $fair->id, 'full_name' => 'Carlo Mendoza', 'email' => 'carlo@example.test', 'phone' => '09193334444', 'ticket_type' => 'student']);
    }
}
