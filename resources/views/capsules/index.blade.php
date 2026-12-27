<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __('Your Capsules') }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto">
        @if($errors->any())
            {!! implode('', $errors->all('<div>:message</div>')) !!}
        @endif
        <div class="px-6 py-6">
            <h3 class="font-semibold text-xl leading-tight">{{ __('Your Time Capsules') }}</h3>
            <div class="grid gap-4 mt-4 grid-auto-flow">
                @forelse ($capsules as $capsule)
                    <div class="p-4 border border-gray-300">
                        <div>
                            <h4>{{ $capsule->title }}</h4>
                            <p>{{ __('Unlock Date:') }} {{ $capsule->open_date }}</p>
                        </div>
                        @if (! $capsule->open_date->isFuture())
                            @if ($capsule->status === "sealed")
                                <form method="POST" action="{{ route('capsules.unlock', $capsule) }}">
                                    @csrf
                                    <x-secondary-button type="submit">{{ __("Unlock Now !!") }}</x-secondary-button>
                                </form>
                            @else
                            <a href="{{ route("capsules.view", $capsule) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ __('View Now !!')}}</a> 
                            @endif <!-- class taken from secoundary button component -->
                        @else
                            <p>Sealed</p>
                        @endif
                    </div>
                @empty
                    <p>No Capsules Created Yet</p>
                @endforelse
            </div>
        </div>
        <div class="py-12 flex items-center justify-center">
            <form method="POST" action="{{ route('capsules.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="is_group" id="is_group">
                <div class="mb-4 flex items-center gap-4">
                    <x-input-label for="is_group" :value="__('Group Toggle')" />
                    <x-toggle id="is_group" name="is_group" />
                    <x-input-error :messages="$errors->get('is_group')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" name="title" type="text" :value="old('title')" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>  
                <div class="mb-4">
                    <x-input-label for="body" :value="__('Main Capsule Message')" />
                    <x-textarea id="body" name="body" rows="4" required>{{ old("body") }}</x-textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label for="open_date" :value="__('Open Date')" />
                    <x-text-input id="open_date" name="open_date" type="date" :value="old('open_date')" required />
                    <x-input-error :messages="$errors->get('open_date')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label for="attachments" :value="__('Attachments')" />
                    <x-text-input id="attachments" name="attachments[]" type="file" accept="image/jpeg, application/pdf, text/plain, video/mp4, audio/mpeg" multiple />
                    <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
                </div>
                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Save Capsule') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>