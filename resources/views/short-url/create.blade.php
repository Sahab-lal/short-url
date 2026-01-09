<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Generate Short URL') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('short-url.store') }}" class="space-y-6">
                        @csrf

                        <!-- Original URL -->
                        <div>
                            <label for="original_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Original URL
                            </label>
                            <input type="url" 
                                   name="original_url" 
                                   id="original_url" 
                                   value="{{ old('original_url') }}"
                                   required
                                   placeholder="https://example.com/very-long-url"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                            @error('original_url')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(false) <!-- Set to true to enable advanced options -->
                            <!-- Short Code (Optional) -->
                            <div>
                                <label for="short_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Custom Short Code (Optional)
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 dark:bg-gray-600 dark:border-gray-600 dark:text-gray-400 sm:text-sm">
                                        {{ url('/') }}/
                                    </span>
                                    <input type="text" 
                                        name="short_code" 
                                        id="short_code" 
                                        value="{{ old('short_code') }}"
                                        placeholder="custom-code"
                                        pattern="[a-zA-Z0-9-_]+"
                                        class="flex-1 min-w-0 block w-full rounded-none rounded-r-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Leave empty to auto-generate. Only alphanumeric characters, hyphens, and underscores allowed.
                                </p>
                                @error('short_code')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Title (Optional) -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Title (Optional)
                                </label>
                                <input type="text" 
                                    name="title" 
                                    id="title" 
                                    value="{{ old('title') }}"
                                    placeholder="A descriptive title for this URL"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description (Optional) -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Description (Optional)
                                </label>
                                <textarea name="description" 
                                        id="description" 
                                        rows="3"
                                        placeholder="Add notes or description for this URL"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Expiration Date (Optional) -->
                            <div>
                                <label for="expires_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Expiration Date (Optional)
                                </label>
                                <input type="datetime-local" 
                                    name="expires_at" 
                                    id="expires_at" 
                                    value="{{ old('expires_at') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Leave empty for permanent URL
                                </p>
                                @error('expires_at')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Active Status -->
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" 
                                        name="is_active" 
                                        id="is_active" 
                                        value="1"
                                        {{ old('is_active', true) ? 'checked' : '' }}
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="is_active" class="font-medium text-gray-700 dark:text-gray-300">
                                        Active
                                    </label>
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Uncheck to create an inactive URL
                                    </p>
                                </div>
                            </div>
                        @endif

                        <!-- Buttons -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('dashboard') }}" 
                               class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Generate Short URL
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
