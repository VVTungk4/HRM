<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Sửa bảng lương</h2>
    </x-slot>

    <!-- Wrapper căn giữa -->
    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">

            <form method="POST" action="{{ route('salaries.update', $salary->id) }}">
                @csrf
                @method('PUT')

                <!-- Thông tin cố định -->
                <div class="mb-6 space-y-2">
                    <p>
                        <span class="font-semibold">Nhân viên:</span>
                        {{ $salary->employee->full_name }}
                    </p>
                    <p>
                        <span class="font-semibold">Tháng:</span>
                        {{ $salary->month }}/{{ $salary->year }}
                    </p>
                </div>

                <!-- Ngày công -->
                <div class="mb-4">
                    <label class="font-medium">Số ngày công</label>
                    <input type="number"
                        name="working_days"
                        value="{{ $salary->working_days }}"
                        class="w-full border rounded p-2">
                </div>

                <!-- Thưởng -->
                <div class="mb-4">
                    <label class="font-medium">Thưởng</label>
                    <input type="number"
                        name="bonus"
                        value="{{ $salary->bonus }}"
                        class="w-full border rounded p-2">
                </div>

                <!-- Trạng thái -->
                <div class="mb-6">
                    <label class="font-medium">Trạng thái thanh toán</label>
                    <select name="paid_status" class="w-full border rounded p-2">
                        <option value="0" {{ !$salary->paid_status ? 'selected' : '' }}>
                            Chưa thanh toán
                        </option>
                        <option value="1" {{ $salary->paid_status ? 'selected' : '' }}>
                            Đã thanh toán
                        </option>
                    </select>
                </div>

                <!-- Action -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('salaries.index') }}"
                        class="px-4 py-2 border rounded">
                        Hủy
                    </a>

                    <button class="bg-blue-600 text-white px-6 py-2 rounded">
                        Cập nhật
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>