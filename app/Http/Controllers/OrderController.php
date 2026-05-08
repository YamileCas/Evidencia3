<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Player;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $players = Player::where('role', 'cliente')->get();
        return view('orders.create', compact('players'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|unique:orders,order_number',
            'player_id' => 'required|exists:players,id',
            'date' => 'required|date',
            'rfc' => 'required|max:20',
            'address' => 'required|max:150',
            'status' => 'required',
        ]);

        $player = Player::findOrFail($request->player_id);

        Order::create([
            'order_number' => $request->order_number,
            'player_id' => $request->player_id,
            'client' => $player->name,
            'date' => $request->date,
            'rfc' => $request->rfc,
            'address' => $request->address,
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index');
    }

    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        $players = Player::where('role', 'cliente')->get();

        return view('orders.edit', compact('order', 'players'));
    }

    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'order_number' => 'required|unique:orders,order_number,' . $order->id,
            'player_id' => 'required|exists:players,id',
            'date' => 'required|date',
            'rfc' => 'required|max:20',
            'address' => 'required|max:150',
            'status' => 'required',
        ]);

        $player = Player::findOrFail($request->player_id);

        $order->update([
            'order_number' => $request->order_number,
            'player_id' => $request->player_id,
            'client' => $player->name,
            'date' => $request->date,
            'rfc' => $request->rfc,
            'address' => $request->address,
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index');
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index');
    }
}