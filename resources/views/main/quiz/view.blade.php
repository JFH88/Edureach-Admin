<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Quiz') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit quiz') }}
        </p>

        <x-card>
            {{ __('Create new quiz here') }}
            <a href="{{ route('quiz.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($quizs) > 0)
        <x-container-card>
                @foreach ($quizs as $quiz)
                    <x-card>
                        Quiz ID: {{ $quiz['quiz_id'] }} <br>
                        Question: {{ $quiz['question'] }} <br>
                        Option a: {{ $quiz['option_a'] }} <br>
                        Option b: {{ $quiz['option_b'] }} <br>
                        Option c: {{ $quiz['option_c'] }} <br>
                        Option d: {{ $quiz['option_d'] }} <br>
                        Correct answer: {{ $quiz['correct_answer'] }} <br>
                        <a href="{{ route('quiz.update.view', ['quiz_id' => $quiz['quiz_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No quiz found or failed to fetch data.</p>
    @endif


</x-app-layout>
