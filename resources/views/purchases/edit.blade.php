<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Purchase #{{ $purchase->id }}</h2>
    </x-slot>

    <livewire:purchase-form :purchase="$purchase" />
</x-app-layout>