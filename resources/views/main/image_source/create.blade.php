<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Create New image_source') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully create new image_source') }}
            </x-card>
        @endif
    </x-slot>

    <form method="POST" action="{{ route('image_source.create.create') }}" enctype="multipart/form-data">
        @csrf
        <x-container-card>
            <x-card>
                <label for="folder">Select what the image for:</label>
                <select name="folder" id="folder">
                    <option value="">-- Choose image for --</option>
                    <option value="interest">interest</option>
                    <option value="subject">subject</option>
                    <option value="test">test</option>
                </select>
                <div>
                    <x-input-label for="related_id" :value="__('related_id')" />
                    <x-text-input id="related_id" class="block mt-1 w-full" type="text" name="related_id" :value="old('related_id')" required autofocus autocomplete="related_id" />
                    <x-input-error :messages="$errors->get('related_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="file" :value="__('File')" />
                    <x-text-input type="file" id="file" class="block mt-1 w-full" name="file" placeholder="upload file here" required></x-text-input>
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <x-textarea-input id="description" class="block mt-1 w-full" name="description" required autocomplete="description">{{ old('description') }}</x-textarea-input>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
