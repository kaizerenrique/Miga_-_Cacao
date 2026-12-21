<?php

namespace Tests\Feature;

use App\Livewire\Profile\UpdateProfileInformationForm as ProfileUpdateForm;
use App\Models\PhoneNumber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_profile_information_is_available(): void
    {
        $this->actingAs($user = User::factory()->create());

        $component = Livewire::test(UpdateProfileInformationForm::class);

        $this->assertEquals($user->name, $component->state['name']);
        $this->assertEquals($user->email, $component->state['email']);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $this->actingAs($user = User::factory()->create());

        Livewire::test(UpdateProfileInformationForm::class)
            ->set('state', ['name' => 'Test Name', 'email' => 'test@example.com'])
            ->call('updateProfileInformation');

        $this->assertEquals('Test Name', $user->fresh()->name);
        $this->assertEquals('test@example.com', $user->fresh()->email);
    }

    public function test_current_phone_information_is_available_and_can_be_updated(): void
    {
        $this->actingAs($user = User::factory()->create());

        PhoneNumber::create([
            'user_id' => $user->id,
            'prefix' => '0426',
            'number' => '5551234',
        ]);

        $component = Livewire::test(ProfileUpdateForm::class);

        $this->assertEquals('0426', $component->state['phone_prefix']);
        $this->assertEquals('5551234', $component->state['phone_number']);

        $component
            ->set('state.phone_prefix', '0412')
            ->set('state.phone_number', '1234567')
            ->call('updateProfileInformation');

        $this->assertDatabaseHas('phone_numbers', [
            'user_id' => $user->id,
            'prefix' => '0412',
            'number' => '1234567',
        ]);
    }
}
