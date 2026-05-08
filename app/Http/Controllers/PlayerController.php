<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::all();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        return view('players.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'player_number' => 'required|unique:players,player_number',
            'name' => 'required|max:100',
            'password' => 'required|min:4',
            'role' => 'required|in:cliente,ventas,ruta,almacen,admin',
        ]);

        Player::create([
            'player_number' => $request->player_number,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'client_code' => $request->role === 'cliente'
                ? 'CLI-' . strtoupper(Str::random(8))
                : null,
        ]);

        return redirect()->route('players.index');
    }

    public function show(string $id)
    {
        $player = Player::findOrFail($id);
        return view('players.show', compact('player'));
    }

    public function edit(string $id)
    {
        $player = Player::findOrFail($id);
        return view('players.edit', compact('player'));
    }

    public function update(Request $request, string $id)
    {
        $player = Player::findOrFail($id);

        $request->validate([
            'player_number' => 'required|unique:players,player_number,' . $player->id,
            'name' => 'required|max:100',
            'role' => 'required|in:cliente,ventas,ruta,almacen,admin',
        ]);

        $data = [
            'player_number' => $request->player_number,
            'name' => $request->name,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->role === 'cliente' && !$player->client_code) {
            $data['client_code'] = 'CLI-' . strtoupper(Str::random(8));
        }

        if ($request->role !== 'cliente') {
            $data['client_code'] = null;
        }

        $player->update($data);

        return redirect()->route('players.index');
    }

    public function destroy(string $id)
    {
        $player = Player::findOrFail($id);
        $player->delete();

        return redirect()->route('players.index');
    }
}