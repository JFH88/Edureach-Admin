<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New Placement Test') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully create new placement_test') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('placement_test.create.create') }}">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="question" :value="__('Question')" />
                    <x-text-input id="question" class="block mt-1 w-full" type="text" name="question" :value="old('question')" required autofocus autocomplete="question" />
                    <x-input-error :messages="$errors->get('question')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="option_a" :value="__('option_a')" />
                    <x-textarea-input id="option_a" class="block mt-1 w-full" name="option_a" required autocomplete="option_a">{{ old('option_a') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('option_a')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="option_b" :value="__('option_b')" />
                    <x-textarea-input id="option_b" class="block mt-1 w-full" name="option_b" required autocomplete="option_b">{{ old('option_b') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('option_b')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="option_c" :value="__('option_c')" />
                    <x-textarea-input id="option_c" class="block mt-1 w-full" name="option_c" required autocomplete="option_c">{{ old('option_c') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('option_c')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="option_d" :value="__('option_d')" />
                    <x-textarea-input id="option_d" class="block mt-1 w-full" name="option_d" required autocomplete="option_d">{{ old('option_d') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('option_d')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="correct_answer" :value="__('correct_answer')" />
                    <x-text-input id="correct_answer" class="block mt-1 w-full" type="text" name="correct_answer" :value="old('correct_answer')" required autofocus autocomplete="correct_answer" />
                    <x-input-error :messages="$errors->get('correct_answer')" class="mt-2" />
                </div>

                <label for="interest_id">Select the interest:</label>
                <select name="interest_id" id="interest_id">
                    <option value="">-- Choose subject --</option>
                    @foreach ($interests as $interest)
                        <option value="{{ $interest['interest_id'] }}">{{ $interest['interest_name'] }}</option>
                    @endforeach
                </select>

                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
