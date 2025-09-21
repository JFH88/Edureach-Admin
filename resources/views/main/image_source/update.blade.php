<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New image_source') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully update new image_source') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('image_source.update.update', ['image_source_id' => $image_source['image_source_id']] ) }}" enctype="multipart/form-data">
        @csrf
        <x-container-card>
            <x-card>
                <div>
                    <x-input-label for="file" :value="__('File')" />
                    <x-text-input type="file" id="file" class="block mt-1 w-full" name="file" placeholder="upload file here" required></x-text-input>
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Edit data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
