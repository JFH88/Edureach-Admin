<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Learning Material') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully create new learning material') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('learning_material.create.create') }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="content" :value="__('content')" />
                    <x-textarea-input id="content" class="block mt-1 w-full" name="content" required autocomplete="content">{{ old('content') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <label for="subject_id">Select the subject:</label>
                <select name="subject_id" id="subject_id">
                    <option value="">-- Choose subject --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject['subject_id'] }}">{{ $subject['subject_name'] }}</option>
                    @endforeach
                </select>

                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
