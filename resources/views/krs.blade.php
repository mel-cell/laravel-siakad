<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kartu Rencana Studi (KRS)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-800">Kartu Rencana Studi</h3>
                    <p class="text-gray-500 mt-1">Pilih mata pelajaran untuk semester ini.</p>

                    @livewire('krs-online')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
