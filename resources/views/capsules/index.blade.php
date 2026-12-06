<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __('Create Capsule') }}</h2>
    </x-slot>
    <div class="py-12 flex items-center justify-center">
        <form method="POST" action="{{ url('/capsule/create') }}">
            @csrf
            <div class="mb-4">
                <x-input-label for="title" :value="__('Title')" />
                <x-text-input id="title" name="title" type="text" :value="old('title')" required autofocus />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>
            <div class="mb-4">
                <x-input-label for="body" :value="__('Text Contents')" />
                <x-textarea id="body" name="body" rows="4" required>{{ old("body", $model->body ?? "") }}</x-textarea>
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