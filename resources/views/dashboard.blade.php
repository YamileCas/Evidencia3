<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel principal
        </h2>

    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 space-y-4">

                    <h1 class="text-2xl font-bold">
                        Has iniciado sesión
                    </h1>

                    <p>
                        Usuario:
                        <strong>{{ auth()->user()->name }}</strong>
                    </p>

                    <p>
                        Rol:
                        <strong>{{ auth()->user()->role }}</strong>
                    </p>

                    @if(auth()->user()->role == 'admin')

                        <a href="{{ route('players.index') }}"
                           class="text-blue-600 underline block">
                            Ir a usuarios
                        </a>

                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'ventas', 'ruta']))

                        <a href="{{ route('orders.index') }}"
                           class="text-blue-600 underline block">
                            Ir a pedidos
                        </a>

                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'almacen', 'ventas']))

                        <a href="{{ route('catalog.index') }}"
                           class="text-blue-600 underline block">
                            Ir a catálogo
                        </a>

                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded">

                            Cerrar sesión

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>