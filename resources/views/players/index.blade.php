<x-app-layout>

    <div class="py-6 px-6">

        <h1 class="text-3xl font-bold mb-6">
            Usuarios
        </h1>

        <a href="{{ route('players.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Crear Usuario
        </a>

        <div class="mt-6 overflow-x-auto">

            <table class="w-full border border-gray-300">

                <thead class="bg-gray-100">

                    <tr>
                        <th class="border p-2">ID</th>
                        <th class="border p-2">Usuario</th>
                        <th class="border p-2">Nombre</th>
                        <th class="border p-2">Rol</th>
                        <th class="border p-2">Código Cliente</th>
                        <th class="border p-2">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($players as $player)

                        <tr>

                            <td class="border p-2">
                                {{ $player->id }}
                            </td>

                            <td class="border p-2">
                                {{ $player->player_number }}
                            </td>

                            <td class="border p-2">
                                {{ $player->name }}
                            </td>

                            <td class="border p-2">
                                {{ $player->role }}
                            </td>

                            <td class="border p-2">
                                {{ $player->client_code }}
                            </td>

                            <td class="border p-2 space-x-2">

                                <a href="{{ route('players.show', $player->id) }}"
                                   class="text-blue-600">
                                    Ver
                                </a>

                                <a href="{{ route('players.edit', $player->id) }}"
                                   class="text-yellow-600">
                                    Editar
                                </a>

                                <form action="{{ route('players.destroy', $player->id) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600">
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>