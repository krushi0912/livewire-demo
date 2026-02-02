<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function render()
    {
        return view('livewire.auth.login');
    }

    public function login()
    {
        $this->validate(); // Validate the form inputs
        if (Auth::attempt(['email' => $this->email,'password' => $this->password])) {
            $user = User::find(Auth::id());
            $user->tokens()->delete();
            $token = $user->createToken("token")->plainTextToken;
            session([ 'token' => $token ]);
            if($user->role == "admin"){
                return $this->redirect('/admin/dashboard');
            }else{
                return $this->redirect('/dashboard');
            }
        } else {
            $this->addError('password', 'Invalid credentials.');
        }
    }
}
