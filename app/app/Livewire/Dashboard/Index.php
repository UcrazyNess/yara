<?php

namespace App\Livewire\Dashboard;

use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $profile = Profile::query()
            ->with('user:id,name')
            ->first();
        return view('livewire.dashboard.index', [
            'profile' => $profile
                ? ProfileResource::make($profile)->resolve()
                : null,
        ]);
    }
}
