<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Subject') }}

            @if ($subject)
                <p>{{ $subject['subject_name'] }}</p>
            @else
                <p>Failed to fetch data.</p>
            @endif
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully update new subject') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('subject.update.update', ['subject_id' => $subject['subject_id']] ) }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-textarea-input id="description" class="block mt-1 w-full" name="description" required autocomplete="description">{{ old('description', $subject['description']) }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Edit data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
