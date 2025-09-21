<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Interest') }}

            @if ($interest)
                <p>{{ $interest['interest_name'] }}</p>
            @else
                <p>Failed to fetch data.</p>
            @endif
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully update new interest') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('interest.update.update', ['interest_id' => $interest['interest_id']] ) }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-textarea-input id="description" class="block mt-1 w-full" name="description" required autocomplete="description">{{ old('description', $interest['description']) }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Edit data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
