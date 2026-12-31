<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"> {{ __('Capsules') }}</h2>
    </x-slot>
    <div class="max-w-7xl mx-auto">
        <div class="px-6 py-6">
            
            @if($errors->any())
            <div class="pb-3">
                @foreach ($errors->all() as $error)
                    <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded relative" role="alert">{{ $error }}</div>
                @endforeach
            </div>
            @endif
            @session("success")
            <div class="pb-3">
                <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded relative" role="alert">{{ $value }}</div>
            </div>
            @endsession
            <h3 class="font-semibold text-xl leading-tight">{{ __('Your Time Capsules') }}</h3>
            <div class="grid gap-4 mt-4 grid-auto-flow">
                @forelse ($capsules as $capsule)
                    <div class="p-4 rounded border border-gray-300 md:flex md:items-center md:gap-8">
                        <div>
                            <div class="pb-3">
                                <h4>{{ $capsule->title }}</h4>
                                <p>{{ __('Unlock Date:') }} {{ $capsule->open_date->format('d/m/Y') }}</p>
                                @if ($capsule->is_group)
                                    <p>Group Capsule</p>
                                @endif
                            </div>
                            @if (! $capsule->open_date->isFuture())
                                @if (! $capsule->userMembership?->unlocked_at)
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
                        @if ($capsule->userMembership?->role === "owner" && $capsule->open_date->isFuture() && $capsule->is_group)
                            <div>
                                <form method="POST" action="{{ route('capsules.makeInvite', [$capsule]) }}">
                                    @csrf
                                    <div class="pb-3">
                                        <x-input-label for="email-{{$capsule->id}}" :value="__('Invite Email')" />
                                        <x-text-input  id="email-{{$capsule->id}}" name="email" type="email" required />
                                    </div>
                                    <x-secondary-button type="submit">{{ __('Invite') }}</x-secondary-button>
                                </form>
                                <!-- <a href="{{ route("capsules.view", $capsule) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">{{ __('Copy invite link !!')}}</a>  -->
                            </div>
                        @endif
                        @if ($capsule->open_date->isFuture() && $capsule->is_group)
                            <div>
                                <form method="POST" action="{{ route("capsules.createEntry", [$capsule])}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="pb-1">
                                        <x-input-label  for="body-{{$capsule->id}}" :value="__('Message')" />
                                        <x-textarea  id="body-{{$capsule->id}}" rows="2" name="body" required />
                                    </div>
                                    <div class="pb-3">
                                        <x-input-label for="attachments-{{$capsule->id}}" :value="__('Upload Attachment')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150" />
                                        <x-text-input id="attachments-{{$capsule->id}}" name="attachments[]" hidden type="file" accept="image/jpeg, application/pdf, text/plain, video/mp4, audio/mpeg" multiple />
                                        <p><small>2 files per entry, 5 entries per capsule, 10MB per file</small></p>
                                    </div>
                                    <x-secondary-button type="submit">{{ __('Save Entry') }}</x-secondary-button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p>No Capsules Created Yet</p>
                @endforelse
            </div>
        </div>
        <div class=" flex items-center justify-center">
            <form method="POST" action="{{ route('capsules.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="is_group" value="0">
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
                    <x-input-label for="attachments" :value="__('Upload Attachment')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150" />
                    <x-text-input id="attachments" name="attachments[]" hidden type="file" accept="image/jpeg, application/pdf, text/plain, video/mp4, audio/mpeg" multiple />
                    <p><small>5 files per capsule, 10MB per file</small></p>
                    <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
                </div>
                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Save Capsule') }}</x-primary-button>
                </div>
            </form>
        </div>
        <div class="px-6 py-6">
            <h3 class="font-semibold text-xl leading-tight py-2">{{ __('Your Invites') }}</h3>
            @forelse ($invites as $invite)
                <div class="rounded p-4 border border-gray-300">
                    <p>{{ $invite->membershipCapsule?->owner->name }} has invited you to a capsule !!</p>
                    <p>{{ $invite->membershipCapsule?->title }}</p>
                    <p><strong>Open Date: </strong>{{ $invite->membershipCapsule?->open_date->format("d/m/Y") }}</p>
                    <p><strong>Group Capsule</strong></p>
                    @if (! $invite->membershipCapsule?->open_date->isFuture())
                        <p>Capsule unavailable. Open date has passed, sorry. :c</p>
                    @endif
                    <div class="mb-4 flex items-center gap-4">
                        @if ($invite->membershipCapsule?->open_date->isFuture())
                            <form method="POST" action="{{ route("capsules.acceptInvite", ["capsule"=> $invite->membershipCapsule]) }}">
                                @csrf
                                <x-secondary-button type="submit">{{ __('Accept Invite')}}</x-secondary-button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route("capsules.declineInvite", ["capsule"=> $invite->membershipCapsule]) }}">
                            @csrf
                            <x-secondary-button type="submit">{{ __('Decline Invite')}}</x-secondary-button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-2">No pending invites.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>