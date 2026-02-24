<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Thêm bảng lương</h2>
    </x-slot>

    <!-- Wrapper căn giữa -->
    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">

            <form method="POST" action="{{ route('salaries.store') }}" id="salaryForm">
                @csrf

                {{-- Tháng / năm --}}
                {{-- Tháng / năm (KHÓA) --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="font-medium">Tháng</label>
                        <input type="number"
                            value="{{ $month }}"
                            class="w-full border rounded p-2 bg-gray-100 cursor-not-allowed"
                            disabled>
                        <input type="hidden" name="month" value="{{ $month }}">
                    </div>

                    <div>
                        <label class="font-medium">Năm</label>
                        <input type="number"
                            value="{{ $year }}"
                            class="w-full border rounded p-2 bg-gray-100 cursor-not-allowed"
                            disabled>
                        <input type="hidden" name="year" value="{{ $year }}">
                    </div>
                </div>


                {{-- Nhân viên --}}
                <div class="mb-6">
                    <label class="font-medium">Nhân viên</label>
                    <select name="employee_id" id="employeeSelect"
                        class="w-full border rounded p-2" required>
                        <option value="">-- Chọn nhân viên --</option>
                        @foreach($employees as $e)
                        <option
                            value="{{ $e->id }}"
                            data-code="{{ $e->employee_code }}"
                            data-name="{{ $e->full_name }}"
                            data-role="{{ $e->role }}"
                            data-salary="{{ $e->basic_salary }}">
                            {{ $e->employee_code }} - {{ $e->full_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Thông tin NV --}}
                <div class="grid grid-cols-3 gap-4 mb-6 text-sm">
                    <div>
                        <label>Mã NV</label>
                        <input id="empCode" class="w-full border rounded p-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label>Họ tên</label>
                        <input id="empName" class="w-full border rounded p-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label>Vai trò</label>
                        <input id="empRole" class="w-full border rounded p-2 bg-gray-100" readonly>
                    </div>
                </div>

                {{-- Ngày công --}}
                <div class="mb-6">
                    <label class="font-medium">Số ngày công (chuẩn 26)</label>
                    <input type="number"
                        name="working_days"
                        id="workingDays"
                        min="0" max="26"
                        value="26"
                        class="w-full border rounded p-2"
                        required>
                </div>

                {{-- Lương --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label>Lương cơ bản</label>
                        <input id="basicSalary"
                            class="w-full border rounded p-2 bg-gray-100"
                            readonly>
                    </div>
                    <div>
                        <label>Khấu trừ</label>
                        <input name="deduction"
                            id="deduction"
                            class="w-full border rounded p-2 bg-gray-100"
                            readonly>
                    </div>
                </div>

                {{-- Thưởng / thực nhận --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label>Thưởng</label>
                        <input type="number"
                            name="bonus"
                            id="bonus"
                            value="0"
                            class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label>Thực nhận</label>
                        <input id="netSalary"
                            class="w-full border rounded p-2 bg-green-100 font-semibold"
                            readonly>
                    </div>
                </div>

                {{-- Trạng thái --}}
                <div class="mb-6">
                    <label class="font-medium">Trạng thái thanh toán</label>
                    <select name="paid_status" class="w-full border rounded p-2">
                        <option value="0">Chưa thanh toán</option>
                        <option value="1">Đã thanh toán</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('salaries.index') }}"
                        class="px-4 py-2 border rounded">
                        Hủy
                    </a>

                    <button class="bg-blue-600 text-white px-6 py-2 rounded">
                        Lưu bảng lương
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- JS giữ nguyên --}}
    <script>
        const empSelect = document.getElementById('employeeSelect');
        const empCode = document.getElementById('empCode');
        const empName = document.getElementById('empName');
        const empRole = document.getElementById('empRole');
        const basicSalaryInput = document.getElementById('basicSalary');
        const workingDaysInput = document.getElementById('workingDays');
        const deductionInput = document.getElementById('deduction');
        const bonusInput = document.getElementById('bonus');
        const netSalaryInput = document.getElementById('netSalary');

        let basicSalary = 0;

        function calculate() {
            const days = Number(workingDaysInput.value);
            const bonus = Number(bonusInput.value);

            const deduction = basicSalary - (basicSalary / 26 * days);
            const net = basicSalary - deduction + bonus;

            deductionInput.value = Math.round(deduction);
            netSalaryInput.value = Math.round(net);
        }

        empSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (!opt.value) return;

            empCode.value = opt.dataset.code;
            empName.value = opt.dataset.name;
            empRole.value = opt.dataset.role;
            basicSalary = Number(opt.dataset.salary);

            basicSalaryInput.value = basicSalary;
            calculate();
        });

        workingDaysInput.addEventListener('input', calculate);
        bonusInput.addEventListener('input', calculate);
    </script>
</x-app-layout>