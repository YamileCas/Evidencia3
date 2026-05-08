<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Player;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'player_number' => ['required', 'numeric', 'unique:players,player_number'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Player::create([
            'name' => $request->name,
            'player_number' => $request->player_number,
            'password' => Hash::make($request->password),
            'role' => 'cliente',
            'client_code' => 'CLI-' . strtoupper(Str::random(8)),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}