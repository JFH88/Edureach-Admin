<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Learning Material') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit learning material') }}
        </p>

        <x-card>
            {{ __('Create new learning material here') }}
            <a href="{{ route('learning_material.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($learning_materials) > 0)
        <x-container-card>
                @foreach ($learning_materials as $learning_material)
                    <x-card>
                        Learning material ID: {{ $learning_material['learning_material_id'] }} <br>
                        Content: {{ $learning_material['content'] }} <br>
                        <a href="{{ route('learning_material.update.view', ['learning_material_id' => $learning_material['learning_material_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No learning_material found or failed to fetch data.</p>
    @endif
</x-app-layout>
