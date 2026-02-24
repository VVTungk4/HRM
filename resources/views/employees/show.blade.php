<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Chi tiết nhân viên
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white rounded-xl shadow p-6">
                {{-- HEADER --}}
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-semibold">
                            {{ $employee->full_name }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            Mã NV: {{ $employee->employee_code }}
                        </p>
                    </div>

                    @if($employee->status)
                    <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                        Đang làm
                    </span>
                    @else
                    <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">
                        Nghỉ
                    </span>
                    @endif
                </div>

                {{-- THÔNG TIN --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><b>Email:</b> {{ $employee->email }}</div>
                    <div><b>SĐT:</b> {{ $employee->phone }}</div>

                    <div><b>Ngày sinh:</b> {{ $employee->birthday }}</div>
                    <div><b>Ngày vào làm:</b> {{ $employee->start_date }}</div>

                    <div><b>Vai trò:</b> {{ ucfirst($employee->role) }}</div>
                    <div><b>Lương cơ bản:</b> {{ number_format($employee->basic_salary) }} đ</div>

                    <div><b>Ngân hàng:</b> {{ $employee->bank_name }}</div>
                    <div><b>Số tài khoản:</b> {{ $employee->bank_account }}</div>
                </div>

                {{-- ACTION --}}
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('employees.edit', $employee) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg transition">
                        Sửa
                    </a>

                    <a href="{{ route('employees.index') }}"
                        class="px-5 py-2 rounded-lg border hover:bg-gray-100 transition">
                        ← Quay lại
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>