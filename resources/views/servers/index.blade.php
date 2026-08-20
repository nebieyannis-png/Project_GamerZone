<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mes Serveurs') }}
            </h2>
            <a href="{{ route('servers.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm">
                + Créer un serveur
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                @if($servers->isEmpty())
                    <p class="text-gray-500">Vous ne faites partie d'aucun serveur pour l'instant.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($servers as $server)
                            <a href="{{ route('servers.show', $server->id) }}"
                                class="block border p-4 rounded-lg shadow-sm hover:border-indigo-500 transition">
                                <h3 class="font-bold text-lg">{{ $server->server_name }}</h3>
                                <p class="text-gray-600 text-sm mt-1">{{ $server->description ?: 'Pas de description' }}</p>
                                <span class="text-xs text-indigo-500 block mt-3">Lien : {{ $server->server_link }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>