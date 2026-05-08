<h1>Edit Client</h1>

<form action="{{ route('players.update', $player->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Usuario</label><br>
    <input type="number" name="player_number" value="{{ old('player_number', $player->player_number) }}"><br>

    <label>Nombre</label><br>
    <input type="text" name="name" value="{{ old('name', $player->name) }}"><br>

    <label>Nueva contraseña</label><br>
    <input type="password" name="password" placeholder="New Password"><br>

    <label>Rol</label><br>
    <select name="role">
        <option value="cliente" {{ $player->role == 'cliente' ? 'selected' : '' }}>Cliente</option>
        <option value="ventas" {{ $player->role == 'ventas' ? 'selected' : '' }}>Ventas</option>
        <option value="ruta" {{ $player->role == 'ruta' ? 'selected' : '' }}>Ruta</option>
        <option value="almacen" {{ $player->role == 'almacen' ? 'selected' : '' }}>Almacén</option>
        <option value="admin" {{ $player->role == 'admin' ? 'selected' : '' }}>Admin</option>
    </select><br>

    @if($player->client_code)
        <p>Código de cliente: {{ $player->client_code }}</p>
    @endif

    <button type="submit">Update</button>
</form>