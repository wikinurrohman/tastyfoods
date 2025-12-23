{{-- resources/views/livewire/tentang-edit.blade.php --}}
<div>
    <form wire:submit.prevent="save" class="space-y-6">
        <div>
            <label for="visi" class="block font-medium text-gray-700">Visi</label>
            <textarea wire:model.defer="visi" id="visi" rows="3" class="w-full border rounded p-2"></textarea>
            @error('visi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="misi" class="block font-medium text-gray-700">Misi</label>
            <textarea wire:model.defer="misi" id="misi" rows="3" class="w-full border rounded p-2"></textarea>
            @error('misi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="photo" class="block font-medium text-gray-700">Foto</label>
            <input type="file" wire:model="photo" class="block w-full text-sm">
            @if ($photoPreview)
                <img src="{{ $photoPreview }}" alt="Preview" class="h-40 mt-2">
            @endif
            @error('photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>

        @if (session()->has('message'))
            <div class="mt-4 text-green-600">{{ session('message') }}</div>
        @endif
    </form>
</div>
