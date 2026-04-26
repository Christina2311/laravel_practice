<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Services</h2>
            <a href="{{ route('services.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded">
                Add Service
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-   auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-white-800 shadow rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white-200 dark:divide-white-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Service Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Duration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($services as $service)
                                <tr>
                                    <td class="px-6 py-3 text-sm text-white-600 dark:text-white-400">{{ $services->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-3">
                                        <div class="text-sm font-medium text-white-900 dark:text-white-100">{{ $service->name }}</div>
                                        <div class="text-xs text-white-500 dark:text-white-400">{{ Str::limit($service->description, 60) }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-white-800 dark:text-white-200">&#8369;{{ number_format($service->price, 2) }}</td>
                                    <td class="px-6 py-3 text-sm text-white-600 dark:text-white-400">{{ $service->duration_label }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        @if($service->is_active)
                                            <span class="px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Active</span>
                                        @else
                                            <span class="px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-sm space-x-2">
                                        <a href="{{ route('services.edit', $service) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete this service?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        No services found. <a href="{{ route('services.create') }}" class="text-indigo-600 hover:underline">Add one</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($services->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
