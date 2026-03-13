<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Restaurant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm uppercase font-bold">Total Bookings</div>
                    <div class="text-3xl font-bold">{{ $stats['total_bookings'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm uppercase font-bold">Pending</div>
                    <div class="text-3xl font-bold">{{ $stats['pending_bookings'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm uppercase font-bold">Confirmed</div>
                    <div class="text-3xl font-bold">{{ $stats['confirmed_bookings'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm uppercase font-bold">Menu Items</div>
                    <div class="text-3xl font-bold">{{ $stats['total_items'] }}</div>
                </div>
            </div>

            <!-- Latest Bookings Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Latest Bookings</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2">Ref</th>
                                    <th class="px-4 py-2">Guest</th>
                                    <th class="px-4 py-2">Date/Time</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($latestBookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-mono">#{{ $booking->reference_number }}</td>
                                    <td class="px-4 py-3">{{ $booking->name }} ({{ $booking->guests }})</td>
                                    <td class="px-4 py-3">{{ $booking->booking_date }} at {{ $booking->booking_time }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold 
                                            {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                        ">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.bookings') }}" class="text-blue-600 hover:text-blue-900 text-sm">View All</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
