<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Sửa thông tin nhân viên
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-xl shadow p-6">

                <form method="POST" action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium">Mã nhân viên</label>
                            <input name="employee_code"
                                value="{{ old('employee_code', $employee->employee_code) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Họ tên</label>
                            <input name="full_name"
                                value="{{ old('full_name', $employee->full_name) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Email</label>
                            <input type="email" name="email"
                                value="{{ old('email', $employee->email) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Số điện thoại</label>
                            <input name="phone"
                                value="{{ old('phone', $employee->phone) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Vai trò</label>
                            <select name="role" class="w-full mt-1 border rounded-lg px-3 py-2">
                                <option value="manager" {{ $employee->role == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="leader" {{ $employee->role == 'leader' ? 'selected' : '' }}>Leader</option>
                                <option value="employee" {{ $employee->role == 'employee' ? 'selected' : '' }}>Employee</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Trạng thái</label>
                            <select name="status" class="w-full mt-1 border rounded-lg px-3 py-2">
                                <option value="1" {{ $employee->status ? 'selected' : '' }}>Đang làm</option>
                                <option value="0" {{ !$employee->status ? 'selected' : '' }}>Nghỉ</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Ngày vào làm</label>
                            <input type="date" name="start_date"
                                value="{{ old('start_date', $employee->start_date) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Lương cơ bản</label>
                            <input type="number" name="basic_salary"
                                value="{{ old('basic_salary', $employee->basic_salary) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Ngân hàng</label>
                            <input name="bank_name"
                                value="{{ old('bank_name', $employee->bank_name) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="text-sm font-medium">Số tài khoản</label>
                            <input name="bank_account"
                                value="{{ old('bank_account', $employee->bank_account) }}"
                                class="w-full mt-1 border rounded-lg px-3 py-2">
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
                            Cập nhật
                        </button>

                        <a href="{{ route('employees.index') }}"
                            class="px-6 py-2 rounded-lg border hover:bg-gray-100">
                            Hủy
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>