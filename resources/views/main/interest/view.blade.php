<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Interest') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit interest') }}
        </p>

        <x-card>
            {{ __('Create new interest here') }}
            <a href="{{ route('interest.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($interests) > 0)
        <x-container-card>
                @foreach ($interests as $interest)
                    <x-card>
                        Interest ID: {{ $interest['interest_id'] }} <br>
                        Name: {{ $interest['interest_name'] }} <br>
                        Description: <br> {{ $interest['description'] }}
                        <a href="{{ route('interest.update.view', ['interest_id' => $interest['interest_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No interest found or failed to fetch data.</p>
    @endif
</x-app-layout>
