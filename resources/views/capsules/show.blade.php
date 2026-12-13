<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __("Capsule: {$capsule->title}") }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto px-4 py-4">
        <h3 class="font-semibold text-xl leading-tight py-4">Created At: {{ $capsule->created_date }}</h3>
        <h3 class="font-semibold text-xl leading-tight py-4">Your Message</h3>
        <div class="border border-gray-300 px-2"><p>"{{ $capsule->body }}"</p></div>
    </div>
</x-app-layout>