<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-white-800 rounded-lg shadow p-5">
                    <p class="text-sm text-black-500 dark:text-black-400">Total Services</p>
                    <p class="text-3xl font-bold text-black-800 dark:text-black-100 mt-1">{{ $totalServices }}</p>
                </div>
                <div class="bg-white dark:bg-white-800 rounded-lg shadow p-5">
                    <p class="text-sm text-black-500 dark:text-black-400">Total Appointments</p>
                    <p class="text-3xl font-bold text-black-800 dark:text-black-100 mt-1">{{ $totalAppointments }}</p>
                </div>
                <div class="bg-white dark:bg-white-800 rounded-lg shadow p-5">
                    <p class="text-sm text-black-500 dark:text-black-400">Pending Appointments</p>
                    <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $pendingCount }}</p>
                </div>
                <div class="bg-white dark:bg-white-800 rounded-lg shadow p-5">
                    <p class="text-sm text-black-500 dark:text-black-400">Total Revenue</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">&#8369;{{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>

            {{-- Recent Appointments --}}
            <div class="bg-white dark:bg-white-800 rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-black-800 dark:text-black-100">Recent Appointments</h3>
                    <a href="{{ route('appointments.create') }}"
                       class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                        New Appointment
                    </a>
                </div>
                @if($recentAppointments->isEmpty())
                    <p class="px-6 py-8 text-center text-black-500 dark:text-black-400">No appointments yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">Service</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">Schedule</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($recentAppointments as $appointment)
                                    <tr>
                                        <td class="px-6 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $appointment->customer_name }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $appointment->service->name }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $appointment->scheduled_at->format('M d, Y h:i A') }}</td>
                                        <td class="px-6 py-3 text-sm">
                                            @include('partials.status-badge', ['status' => $appointment->status])
                                        </td>
                                        <td class="px-6 py-3 text-sm">
                                            <a href="{{ route('appointments.show', $appointment) }}" class="text-indigo-600 hover:underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
