<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Booking Management') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    @if(session('whatsapp_url'))
                        <a href="{{ session('whatsapp_url') }}" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-bold transition">
                            Send WhatsApp Notification
                        </a>
                    @endif
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2">Ref</th>
                                    <th class="px-4 py-2">Customer</th>
                                    <th class="px-4 py-2">Contact</th>
                                    <th class="px-4 py-2">Date/Time</th>
                                    <th class="px-4 py-2">Guests</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-mono">#{{ $booking->reference_number }}</td>
                                    <td class="px-4 py-3">{{ $booking->name }}</td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm">{{ $booking->email }}</div>
                                        <div class="text-xs text-gray-500">{{ $booking->phone }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $booking->booking_date }}<br><span class="text-xs text-gray-500">{{ $booking->booking_time }}</span></td>
                                    <td class="px-4 py-3 text-center">{{ $booking->guests }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold 
                                            {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $booking->status == 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                        ">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="inline-flex gap-1">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" class="text-xs border-gray-300 rounded-md py-1">
                                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirm</option>
                                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancel</option>
                                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Complete</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No bookings found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
