<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __("Capsule Invite") }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="rounded border border-gray-300 p-4">
            <p><strong>Invite to Capsule: </strong>{{$capsule->title}}</p>
            <p><strong>Invite From: </strong>{{ $capsule->owner->name }}</p>
            <p><strong>Open Date: </strong>{{ $capsule->open_date->format("d/m/Y") }}</p>
            <!-- British format date > american -->
            <p><strong>Group Capsule</strong></p>
            <p><small>Once you are a member of a capsule you can add entries including text and attachments, then view everyones submissions once the open date arrives.</small></p>
            <div class="mb-4 flex items-center gap-4 pt-4">
                @if (! $capsule->open_date->isFuture())
                    <p>Capsule unavailable. Open date has passed, sorry. :c</p>
                @endif
                @if ($capsule->open_date->isFuture())
                    <form method="POST" action="{{ route("capsules.acceptInvite", [$capsule]) }}">
                        @csrf
                        <input type="hidden" name="token" id="token" value="{{ $capsule->invite_token }}">
                        <x-secondary-button type="submit">{{ __('Accept Invite')}}</x-secondary-button>
                    </form>
                @endif
                <a href="{{ route("capsules.index") }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ __('Decline Invite')}}</a>
            </div>
        </div>
    </div>
</x-app-layout>