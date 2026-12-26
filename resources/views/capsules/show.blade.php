<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __("Capsule: {$capsule->title}") }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto px-4 py-4">
        <h3 class="font-semibold text-xl leading-tight py-4">Created At: {{ $capsule->created_at }}</h3>
        <h3 class="font-semibold text-xl leading-tight py-4">Your Message</h3>
        <div class="border border-gray-300 px-2"><p>"{{ $capsule->body }}"</p></div>
        <div class="py-4">
            <h3 class="font-semibold text-l leading-tight">Your Attachments</h3>
            @foreach ($capsule->attachments as $attachment)
            <div class="py-2">
                <a href="{{ route('capsules.getAttachment', [$capsule, $attachment]) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ $attachment->attachment_name }}</a>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>