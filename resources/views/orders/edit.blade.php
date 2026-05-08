<x-app-layout>

    <div class="py-6 px-6">

        <h1 class="text-3xl font-bold mb-6">
            Editar Pedido
        </h1>

        <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">
                    Número de pedido
                </label>

                <input
                    type="number"
                    name="order_number"
                    value="{{ $order->order_number }}"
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

                        <option
                            value="{{ $player->id }}"
                            {{ $order->player_id == $player->id ? 'selected' : '' }}>

                            {{ $player->name }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="block mb-1">
                    Nombre del cliente
                </label>

                <input
                    type="text"
                    name="client"
                    value="{{ $order->client }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Fecha
                </label>

                <input
                    type="date"
                    name="date"
                    value="{{ $order->date }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    RFC
                </label>

                <input
                    type="text"
                    name="rfc"
                    value="{{ $order->rfc }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Dirección
                </label>

                <input
                    type="text"
                    name="address"
                    value="{{ $order->address }}"
                    class="border rounded px-3 py-2 w-full">
            </div>

            <div>
                <label class="block mb-1">
                    Estado
                </label>

                <select
                    name="status"
                    class="border rounded px-3 py-2 w-full">

                    <option value="Pendiente" {{ $order->status == 'Pendiente' ? 'selected' : '' }}>
                        Pendiente
                    </option>

                    <option value="En preparación" {{ $order->status == 'En preparación' ? 'selected' : '' }}>
                        En preparación
                    </option>

                    <option value="En camino" {{ $order->status == 'En camino' ? 'selected' : '' }}>
                        En camino
                    </option>

                    <option value="Entregado" {{ $order->status == 'Entregado' ? 'selected' : '' }}>
                        Entregado
                    </option>

                    <option value="Cancelado" {{ $order->status == 'Cancelado' ? 'selected' : '' }}>
                        Cancelado
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="bg-yellow-500 text-white px-4 py-2 rounded">

                Actualizar

            </button>

        </form>

    </div>

</x-app-layout>