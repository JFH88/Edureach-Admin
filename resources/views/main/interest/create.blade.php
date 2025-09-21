<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Interest') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully create new interest') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('interest.create.create') }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="interest_name" :value="__('Interest name')" />
                    <x-text-input id="interest_name" class="block mt-1 w-full" type="text" name="interest_name" :value="old('interest_name')" required autofocus autocomplete="interest_name" />
                    <x-input-error :messages="$errors->get('interest_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-textarea-input id="description" class="block mt-1 w-full" name="description" required autocomplete="description">{{ old('description') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
