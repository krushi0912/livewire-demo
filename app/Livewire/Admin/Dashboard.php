<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard');
    }

    public function logout()
    {
        $user = User::find(Auth::id());
        \Log::info($user);
        $user->tokens()->delete();
        return $this->redirect('/');
    }
}
