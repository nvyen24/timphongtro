@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Quản lý đặt phòng</h1>

        <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Mã ĐP</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Khách hàng</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Phòng</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Giá thuê</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Đặt cọc</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Ngày vào</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-white uppercase">Trạng thái</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-white uppercase">Hành động</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4">{{ $booking->code }}</td>

                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $booking->customer->name }}</div>
                                <div class="text-gray-500">{{ $booking->customer->phone }}</div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $booking->room->name }}</div>
                                <div class="text-gray-500">{{ $booking->room->area }}</div>
                            </td>

                            <td class="px-6 py-4">
                                ₫{{ number_format($booking->rental_price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                ₫{{ number_format($booking->deposit_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $booking->check_in_date->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($booking->status === 'Chờ duyệt')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Chờ duyệt</span>
                                @elseif ($booking->status === 'Đã xác nhận')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Đã xác nhận</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Từ chối</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($booking->status === 'Chờ duyệt')
                                    <div class="flex justify-center gap-2">

                                        {{-- DUYỆT --}}
                                        <form method="POST" action="{{ route('bookings.approve', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                                ✓ Duyệt
                                            </button>
                                        </form>

                                        {{-- TỪ CHỐI --}}
                                        <form method="POST" action="{{ route('bookings.reject', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="bg-gray-400 text-white px-3 py-1 rounded text-xs hover:bg-gray-500">
                                                ✗ Từ chối
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    <span class="text-gray-400 italic text-xs">Đã xử lý</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    @if ($bookings->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center py-6 text-gray-500">
                                Chưa có đơn đặt phòng nào.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection