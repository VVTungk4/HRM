<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Trang chủ
        </h2>
    </x-slot>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- ================= QUẢN LÝ NHÂN SỰ ================= --}}
        <a href="{{ route('employees.index') }}"
            class="group bg-white rounded-xl border p-6 hover:shadow-lg transition">

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-blue-600">
                    Quản lý nhân sự
                </h3>
                <div
                    class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-2xl group-hover:scale-110 transition">
                    👥
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $totalEmployees }}
                    </p>
                    <p class="text-sm text-gray-500">Tổng NV</p>
                </div>

                <div>
                    <p class="text-2xl font-bold text-green-600">
                        {{ $workingEmployees }}
                    </p>
                    <p class="text-sm text-gray-500">Đang làm</p>
                </div>

                <div>
                    <p class="text-2xl font-bold text-red-500">
                        {{ $resignedEmployees }}
                    </p>
                    <p class="text-sm text-gray-500">Nghỉ làm</p>
                </div>
            </div>
        </a>

        {{-- ================= QUẢN LÝ BẢNG LƯƠNG ================= --}}
        <a href="{{ route('salaries.index') }}"
            class="group bg-white rounded-xl border p-6 hover:shadow-lg transition">

            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-purple-600">
                        Quản lý bảng lương
                    </h3>
                    <p class="text-sm text-gray-500">
                        Tháng {{ $month }}/{{ $year }}
                    </p>
                </div>

                <div
                    class="w-12 h-12 flex items-center justify-center rounded-full bg-purple-100 text-purple-600 text-2xl group-hover:scale-110 transition">
                    💰
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Tổng tiền cần trả</span>
                    <span class="font-bold text-gray-800">
                        {{ number_format($totalSalary) }} đ
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-green-600">Đã thanh toán</span>
                    <span class="font-semibold text-green-600">
                        {{ $paidCount }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-red-500">Chưa thanh toán</span>
                    <span class="font-semibold text-red-500">
                        {{ $unpaidCount }}
                    </span>
                </div>
            </div>
        </a>

    </div>
</x-app-layout>