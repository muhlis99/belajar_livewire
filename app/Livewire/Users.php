<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Users extends Component
{

    public $nama;

    public $email;

    public $password;

    public function createUser(){
        $this->nama=$this->nama;
        $this->email=$this->email;
        $this->password=$this->password;

        User::create([
            'name'=> $this->nama,
            'email'=> $this->email,
            'password'=>Hash::make($this->password),
        ]);

        $this->reset(['nama','email','password']);
    }

    public function render()
    {
        return view('livewire.users',[
            'title'=>'Usersku',
            'users'=>User::all()
        ]);
    }
}
