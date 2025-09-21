<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('image_source') }}
        </h2>

        <p class="mt-1 text-sm text-black">
            {{ __('You can create, view, edit image_source') }}
        </p>

        <x-card>
            {{ __('Create new image_source here') }}
            <a href="{{ route('image_source.create.view') }}">
                <x-primary-button>
                    {{ __('Create') }}
                </x-primary-button>
            </a>
        </x-card>
    </x-slot>

    @if (count($image_sources) > 0)
        <x-container-card>
                @foreach ($image_sources as $image_source)
                    <x-card>
                        image_source ID: {{ $image_source['image_source_id'] }} <br>
                        related table: {{ $image_source['related_table'] }} <br>
                        related id: {{ $image_source['related_id'] }} <br>
                        file path: {{ $image_source['file_path_name'] }} <br>
                        Description: <br> {{ $image_source['description'] }}
                        <a href="{{ route('image_source.update.view', ['image_source_id' => $image_source['image_source_id']] ) }}">
                            <x-primary-button class="ms-3">
                                {{ __('Edit') }}
                            </x-primary-button>
                        </a>
                    </x-card>
                @endforeach
        </x-container-card>
    @else
        <p>No image_source found or failed to fetch data.</p>
    @endif


</x-app-layout>
