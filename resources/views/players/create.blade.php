<x-app-layout>

    <div class="py-6 px-6">

        <h1 class="text-3xl font-bold mb-6">
            Crear Usuario
        </h1>

        <form action="{{ route('players.store') }}" method="POST" class="space-y-4">

            @csrf

            <div>
                <label class="block mb-1">
                    Usuario
                </label>

                <input
                    type="number"
                    name="player_number"
                    placeholder="Número de usuario"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Nombre
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Nombre"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Contraseña"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Rol
                </label>

                <select
                    name="role"
                    class="border rounded px-3 py-2 w-full">

                    <option value="cliente">cliente</option>
                    <option value="ventas">ventas</option>
                    <option value="ruta">ruta</option>
                    <option value="almacen">almacen</option>
                    <option value="admin">admin</option>

                </select>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">

                Guardar

            </button>

        </form>

    </div>

</x-app-layout>