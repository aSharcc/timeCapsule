<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __('Your Capsules') }}</h2>
    </x-slot>
    <div class="px-6 py-6">
        <h3 class="font-semibold text-xl leading-tight">{{ __('Your Time Capsules') }}</h3>
        @forelse ($capsules as $capsule)
            <div class="py-2 container">
                <h4>{{ $capsule->title }}</h4>
                <p>{{ __('Unlock Date:') }} {{ $capsule->open_date }}</p>
                <p>Status: {{ $capsule->status }}</p>
            </div>
            @if ($capsule->open_date <= now()->toDateString())
                @if ($capsule->status === "sealed")
                    <form method="POST" action="{{ route('capsules.unlock', $capsule) }}">
                        @csrf
                        <x-secondary-button type="submit">{{ __("Unlock Now !!") }}</x-secondary-button>
                    </form>
                @else
                   <a href="{{ route("capsules.view", $capsule) }}">{{ __('View Now !!')}}</a>
                @endif
            @endif
        @empty
            <p>No Capsules Created Yet</p>
        @endforelse
    </div>
    <div class="py-12 flex items-center justify-center">
        <form method="POST" action="{{ route('capsules.store') }}">
            @csrf
            <div class="mb-4">
                <x-input-label for="title" :value="__('Title')" />
                <x-text-input id="title" name="title" type="text" :value="old('title')" required autofocus />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>  
            <div class="mb-4">
                <x-input-label for="body" :value="__('Message To Your Future Self')" />
                <x-textarea id="body" name="body" rows="4" required>{{ old("body") }}</x-textarea>
                <x-input-error :messages="$errors->get('body')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="open_date" :value="__('Open Date')" />
                <x-text-input id="open_date" name="open_date" type="date" :value="old('open_date')" required />
                <x-input-error :messages="$errors->get('open_date')" class="mt-2" />
            </div>
            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Save Capsule') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>