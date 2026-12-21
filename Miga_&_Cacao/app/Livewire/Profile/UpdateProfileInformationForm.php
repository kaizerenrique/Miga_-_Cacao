<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm as JetstreamUpdateProfileInformationForm;

class UpdateProfileInformationForm extends JetstreamUpdateProfileInformationForm
{
    public function mount()
    {
        parent::mount();

        $phone = Auth::user()->phone;

        $this->state['phone_prefix'] = $phone?->prefix ?? '';
        $this->state['phone_number'] = $phone?->number ?? '';
    }
}
