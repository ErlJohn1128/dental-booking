<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase; 

    public function test_user_can_store_appointment(): void
    {
        $user = User::factory()->create();

        $data = [
            'name' => 'Jose Mercado',
            'email' => 'bonifacio@gmail.com',
            'phone_number' => '09112299333',
            'purpose' => 'consultation',
            'concern' => 'My Teeth hurt so much',
            'start_time' => '2026-12-25 09:00:00',
            'contact_consent' => '1',
        ];

        $response = $this->actingAsGuest()
            ->post(route('appointment.store'), $data);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'name'       => 'Jose Mercado',
            'purpose'    => 'consultation',
            'start_time' => '2026-12-25 09:00:00',
            'end_time'   => '2026-12-25 09:30:00',
        ]);
    }

    // Invalid Email
   
    // Appointment on Holiday
    
    // Appointment on Invalid Hours

    // Purpose not in Rule

    // Contact Consent Unsigned

    // Email Invalid Email, and Appointment

    // Race Condition check
    // public function test_two_user_cannot_store_same_appointment(): void 
    // {
        
    // }
}