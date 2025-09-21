<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Upload New File') }}
        </h2>

        @if(session('success'))
            <x-card>
                {{ __('Succesfully upload new file') }}
            </x-card>
        @endif
    </x-slot>

    <form action="{{ route('test-upload.upload') }}" method="post" enctype="multipart/form-data">
        @csrf
        <x-container-card>
            <x-card>
                <label for="folder">Select what the image for:</label>
                <select name="folder" id="folder">
                    <option value="">-- Choose image for --</option>
                    <option value="interest">interest</option>
                    <option value="subject">subject</option>
                    <option value="learning_material">learning material</option>
                    <option value="test">test</option>
                </select>
                <div>
                    <x-input-label for="file" :value="__('File')" />
                    <x-text-input type="file" id="file" class="block mt-1 w-full" name="file" placeholder="upload file here" required></x-textarea-input>
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>
                <x-primary-button class="ms-3">
                    {{ __('Add data') }}
                </x-primary-button>
            </x-card>
        </x-container-card>
    </form>
</x-app-layout>
