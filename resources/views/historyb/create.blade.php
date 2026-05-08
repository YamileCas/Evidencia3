<h1>Create History</h1>

<form action="{{ route('historyb.store') }}" method="POST">
    @csrf

    <label>Client:</label>
    <select name="player_id">
        @foreach ($players as $player)
            <option value="{{ $player->id }}">{{ $player->name }}</option>
        @endforeach
    </select><br><br>

    <label>Order:</label>
    <select name="order_id">
        @foreach ($orders as $order)
            <option value="{{ $order->id }}">{{ $order->id }}</option>
        @endforeach
    </select><br><br>

    <label>Date:</label>
    <input type="date" name="purchase_date"><br><br>

    <button type="submit">Save</button>
</form>
