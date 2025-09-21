<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Placement Test') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit Placement Test') }}
        </p>

        <x-card>
            {{ __('Create new placement_test here') }}
            <a href="{{ route('placement_test.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($placement_tests) > 0)
        <x-container-card>
                @foreach ($placement_tests as $placement_test)
                    <x-card>
                        placement_test ID: {{ $placement_test['placement_test_id'] }} <br>
                        Question: {{ $placement_test['question'] }} <br>
                        Option a: {{ $placement_test['option_a'] }} <br>
                        Option b: {{ $placement_test['option_b'] }} <br>
                        Option c: {{ $placement_test['option_c'] }} <br>
                        Option d: {{ $placement_test['option_d'] }} <br>
                        Correct answer: {{ $placement_test['correct_answer'] }} <br>
                        <a href="{{ route('placement_test.update.view', ['placement_test_id' => $placement_test['placement_test_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No placement_test found or failed to fetch data.</p>
    @endif


</x-app-layout>
