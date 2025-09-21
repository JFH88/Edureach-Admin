<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Subject') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully create new subject') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('subject.create.create') }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="subject_name" :value="__('Subject name')" />
                    <x-text-input id="subject_name" class="block mt-1 w-full" type="text" name="subject_name" :value="old('subject_name')" required autofocus autocomplete="subject_name" />
                    <x-input-error :messages="$errors->get('subject_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-textarea-input id="description" class="block mt-1 w-full" name="description" required autocomplete="description">{{ old('description') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />description
                </div>

                <label for="interest_id">Select the interest:</label>
                <select name="interest_id" id="interest_id">
                    <option value="">-- Choose interest --</option>
                    @foreach ($interests as $interest)
                        <option value="{{ $interest['interest_id'] }}">{{ $interest['interest_name'] }}</option>
                    @endforeach
                </select>

                <x-text-input id="prerequisite_id" class="block mt-1 w-full" type="hidden" name="prerequisite_id" :value="0" />

                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
