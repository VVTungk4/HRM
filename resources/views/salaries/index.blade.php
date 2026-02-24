<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Bảng lương
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">

        {{-- FILTER --}}
        <div class="bg-white rounded-xl shadow p-4">
            <form method="GET"
                action="{{ route('salaries.index') }}"
                class="flex flex-wrap items-end gap-4">

                {{-- Tháng --}}
                <div class="flex flex-col">
                    <label class="text-sm mb-1">Tháng</label>
                    <input type="number"
                        name="month"
                        value="{{ $month }}"
                        min="1" max="12"
                        class="border rounded px-3 h-[40px] w-24">
                </div>

                {{-- Năm --}}
                <div class="flex flex-col">
                    <label class="text-sm mb-1">Năm</label>
                    <input type="number"
                        name="year"
                        value="{{ $year }}"
                        class="border rounded px-3 h-[40px] w-32">
                </div>

                {{-- Xem --}}
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700
                           text-white h-[40px] px-6 rounded
                           flex items-center justify-center">
                    Xem
                </button>

                {{-- Thêm bảng lương --}}
                <a href="{{ route('salaries.create', ['month'=>$month,'year'=>$year]) }}"
                    class="bg-green-600 hover:bg-green-700
                           text-white h-[40px] px-6 rounded
                           flex items-center justify-center ml-auto">
                    + Thêm bảng lương
                </a>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-3 text-left">Mã</th>
                        <th class="border p-3 text-left">Tên</th>
                        <th class="border p-3 text-left">Vai trò</th>
                        <th class="border p-3 text-center">Ngày công</th>
                        <th class="border p-3 text-right">Lương CB</th>
                        <th class="border p-3 text-right">Thưởng</th>
                        <th class="border p-3 text-right">Khấu trừ</th>
                        <th class="border p-3 text-right">Thực nhận</th>
                        <th class="border p-3 text-center">Trạng thái</th>
                        <th class="border p-3 text-center w-20">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salaries as $s)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $s->employee->employee_code }}</td>
                        <td class="border p-3">{{ $s->employee->full_name }}</td>
                        <td class="border p-3">{{ ucfirst($s->employee->role) }}</td>
                        <td class="border p-3 text-center">{{ $s->working_days }}</td>
                        <td class="border p-3 text-right">{{ number_format($s->basic_salary) }}</td>
                        <td class="border p-3 text-right">{{ number_format($s->bonus) }}</td>
                        <td class="border p-3 text-right">{{ number_format($s->deduction) }}</td>
                        <td class="border p-3 text-right font-semibold">
                            {{ number_format($s->net_salary) }}
                        </td>
                        <td class="border p-3 text-center">
                            @if($s->paid_status)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                Đã trả
                            </span>
                            @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                Chưa trả
                            </span>
                            @endif
                        </td>
                        <td class="border p-3 text-center">
                            <a href="{{ route('salaries.edit',$s) }}"
                                class="text-blue-600 hover:underline">
                                Sửa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="p-6 text-center text-gray-500">
                            Không có bảng lương trong tháng này
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>