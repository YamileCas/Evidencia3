<x-app-layout>

    <div class="py-6 px-6">

        <h1 class="text-3xl font-bold mb-6">
            Crear Pedido
        </h1>

        <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">

            @csrf

            <div>
                <label class="block mb-1">
                    Número de pedido
                </label>

                <input
                    type="number"
                    name="order_number"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Cliente
                </label>

                <select
                    name="player_id"
                    class="border rounded px-3 py-2 w-full">

                    @foreach ($players as $player)

                        <option value="{{ $player->id }}">
                            {{ $player->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="block mb-1">
                    Fecha
                </label>

                <input
                    type="date"
                    name="date"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    RFC
                </label>

                <input
                    type="text"
                    name="rfc"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Dirección
                </label>

                <input
                    type="text"
                    name="address"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Estado
                </label>

                <select
                    name="status"
                    class="border rounded px-3 py-2 w-full">

                    <option value="Pendiente">Pendiente</option>
                    <option value="En preparación">En preparación</option>
                    <option value="En camino">En camino</option>
                    <option value="Entregado">Entregado</option>
                    <option value="Cancelado">Cancelado</option>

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