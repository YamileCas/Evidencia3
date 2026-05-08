<h1>Client</h1>

<p>ID: {{ $player->id }}</p>
<p>Client Number: {{ $player->player_number }}</p>
<p>Name: {{ $player->name }}</p>
<p>Role: {{ $player->role }}</p>

<a href="{{ route('players.index') }}">Back</a>
