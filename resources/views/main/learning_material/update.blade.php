<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Learning Material') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully update new learning_material') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('learning_material.update.update', ['learning_material_id' => $learning_material['learning_material_id']] ) }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="content" :value="__('content')" />
                    <x-textarea-input id="content" class="block mt-1 w-full" name="content" required autocomplete="content">{{ old('content', $learning_material['content']) }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Edit data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
