<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __("View Capsule") }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto px-6 py-6">
        <h3 class="font-semibold text-xl leading-tight pb-3">{{ $capsule->title }}</h3>
        <p><strong>Created At: </strong>{{ $capsule->created_at->format("d/m/y H:i") }}</p>
        <p><strong>Creator: </strong>{{ $capsule->owner->name }}</p>
        <h2><strong>Main Message</strong></h2>
        <div class="border border-gray-300 px-2 rounded"><p class="whitespace-pre-line">"{{ $capsule->body }}"</p></div>
        <div class="py-2 pb-6 flex gap-4 items-center">
            <h3 class="font-semibold leading-tight">Capsule's Attachments</h3>
            @foreach ($capsule->attachments->where("capsule_entry_id", null) as $attachment)
                <div>
                    <a href="{{ route('capsules.getAttachment', [$capsule, $attachment]) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ $attachment->attachment_name }}</a>
                </div>
            @endforeach
        </div>
        @if ($capsule->is_group)
            <h3 class="font-semibold text-xl leading-tight">{{ __("Entries") }}</h3>
            <div class="grid gap-4 mt-4 grid-auto-flow">
                @forelse ($entries as $entry)
                    <div class="p-4 rounded border border-gray-300">
                        <div>
                            <p><strong>Entry By: </strong>{{ $entry->creator->name }}</p>
                            <p><strong>Created At: </strong>{{ $entry->created_at->format("d/m/Y H:i") }}</p>
                            <p class="whitespace-pre-line"><strong>Entry Message: </strong>{{ $entry->body }}</p>
                        </div>
                        @if ($entry->attachments->isNotEmpty())
                        <div class="flex gap-4 items-center">
                            <h3 class="font-semibold leading-tight">Entry's Attachments</h3>
                            @foreach ($entry->attachments as $attachment)
                                <div>
                                    <a href="{{ route('capsules.getAttachment', [$capsule, $attachment]) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ $attachment->attachment_name }}</a>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                @empty
                    <p>No Entries</p>
                @endforelse
            </div>
        @endif
    </div>
</x-app-layout>