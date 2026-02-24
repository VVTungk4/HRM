<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Thêm nhân viên
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">

            <form method="POST" action="{{ route('employees.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Mã nhân viên --}}
                    <div>
                        <label class="text-sm font-medium">Mã nhân viên</label>
                        <input name="employee_code"
                            value="{{ old('employee_code') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('employee_code') border-red-500 @enderror"
                            required>
                        @error('employee_code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Họ tên --}}
                    <div>
                        <label class="text-sm font-medium">Họ tên</label>
                        <input name="full_name"
                            value="{{ old('full_name') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('full_name') border-red-500 @enderror"
                            required>
                        @error('full_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SĐT --}}
                    <div>
                        <label class="text-sm font-medium">Số điện thoại</label>
                        <input name="phone"
                            value="{{ old('phone') }}"
                            placeholder="0123456789"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('phone') border-red-500 @enderror">
                        @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ngày sinh --}}
                    <div>
                        <label class="text-sm font-medium">Ngày sinh</label>
                        <input name="birthday"
                            value="{{ old('birthday') }}"
                            placeholder="dd/mm/yyyy"
                            class="date-mask w-full mt-1 border rounded-lg px-3 py-2
                                   @error('birthday') border-red-500 @enderror">
                        @error('birthday')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ngày vào làm --}}
                    <div>
                        <label class="text-sm font-medium">Ngày vào làm</label>
                        <input name="start_date"
                            value="{{ old('start_date') }}"
                            placeholder="dd/mm/yyyy"
                            class="date-mask w-full mt-1 border rounded-lg px-3 py-2
                                   @error('start_date') border-red-500 @enderror">
                        @error('start_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Vai trò --}}
                    <div>
                        <label class="text-sm font-medium">Vai trò</label>
                        <select name="role"
                            class="w-full mt-1 border rounded-lg px-3 py-2"
                            required>
                            <option value="">-- Chọn vai trò --</option>
                            <option value="manager" {{ old('role')=='manager' ? 'selected' : '' }}>Manager</option>
                            <option value="leader" {{ old('role')=='leader' ? 'selected' : '' }}>Leader</option>
                            <option value="employee" {{ old('role')=='employee' ? 'selected' : '' }}>Employee</option>
                        </select>
                    </div>

                    {{-- Trạng thái --}}
                    <div>
                        <label class="text-sm font-medium">Trạng thái</label>
                        <select name="status"
                            class="w-full mt-1 border rounded-lg px-3 py-2"
                            required>
                            <option value="1" {{ old('status')=='1' ? 'selected' : '' }}>Đang làm</option>
                            <option value="0" {{ old('status')=='0' ? 'selected' : '' }}>Nghỉ</option>
                        </select>
                    </div>

                    {{-- Lương --}}
                    <div>
                        <label class="text-sm font-medium">Lương cơ bản</label>
                        <input type="number" name="basic_salary"
                            value="{{ old('basic_salary') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('basic_salary') border-red-500 @enderror"
                            required>
                        @error('basic_salary')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ngân hàng --}}
                    <div>
                        <label class="text-sm font-medium">Tên ngân hàng</label>
                        <input name="bank_name"
                            value="{{ old('bank_name') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2">
                    </div>

                    {{-- STK --}}
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Số tài khoản</label>
                        <input type="number" name="bank_account"
                            value="{{ old('bank_account') }}"
                            class="w-full mt-1 border rounded-lg px-3 py-2
                                   @error('bank_account') border-red-500 @enderror">
                        @error('bank_account')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-6 flex gap-3">
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                        Lưu
                    </button>

                    <a href="{{ route('employees.index') }}"
                        class="px-6 py-2 rounded-lg border hover:bg-gray-100">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Input mask ngày dd/mm/yyyy --}}
    <script src="https://cdn.jsdelivr.net/npm/inputmask@5/dist/inputmask.min.js"></script>
    <script>
        Inputmask("99/99/9999").mask(document.querySelectorAll(".date-mask"));
    </script>
</x-app-layout>