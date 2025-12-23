<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Edit Tentang</h2>
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
            {{ session('message') }}
        </div>
    @endif
    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Section 1 -->
        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-white">Section 1</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                <input type="text" wire:model="section1_title" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                @error('section1_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description 1</label>
                <textarea wire:model="section1_description1" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="4"></textarea>
                @error('section1_description1') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description 2</label>
                <textarea wire:model="section1_description2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="4"></textarea>
                @error('section1_description2') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image 1</label>
                <input type="file" wire:model="section1_image1" class="mt-1 block w-full text-gray-700 dark:text-gray-300" />
                @error('section1_image1') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image 2</label>
                <input type="file" wire:model="section1_image2" class="mt-1 block w-full text-gray-700 dark:text-gray-300" />
                @error('section1_image2') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <!-- Section 2: Vision -->
        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-white">Vision</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                <input type="text" wire:model="vision_title" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                @error('vision_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                <textarea wire:model="vision_description" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="4"></textarea>
                @error('vision_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image 1</label>
                <input type="file" wire:model="vision_image1" class="mt-1 block w-full text-gray-700 dark:text-gray-300" />
                @error('vision_image1') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image 2</label>
                <input type="file" wire:model="vision_image2" class="mt-1 block w-full text-gray-700 dark:text-gray-300" />
                @error('vision_image2') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <!-- Section 2: Mission -->
        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-white">Mission</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                <input type="text" wire:model="mission_title" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                @error('mission_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                <textarea wire:model="mission_description" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="4"></textarea>
                @error('mission_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image</label>
                <input type="file" wire:model="mission_image" class="mt-1 block w-full text-gray-700 dark:text-gray-300" />
                @error('mission_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-md hover:bg-indigo-600">Save Changes</button>
    </form>
</div>