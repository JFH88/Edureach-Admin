<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Subject') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit subject') }}
        </p>

        <x-card>
            {{ __('Create new subject here') }}
            <a href="{{ route('subject.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($subjects) > 0)
        <x-container-card>
                @foreach ($subjects as $subject)
                    <x-card>
                        Subject ID: {{ $subject['subject_id'] }} <br>
                        Name: {{ $subject['subject_name'] }} <br>
                        Description: <br> {{ $subject['description'] }}
                        <a href="{{ route('subject.update.view', ['subject_id' => $subject['subject_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No subject found or failed to fetch data.</p>
    @endif


</x-app-layout>
