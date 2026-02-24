<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">
                Quản lý nhân sự
            </h2>

            <a href="{{ route('employees.create') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow transition">
                + Thêm nhân viên
            </a>
        </div>
    </x-slot>

    <div class="p-6">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Họ tên</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">SĐT</th>
                        <th class="px-4 py-3">Vai trò</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3 text-center w-44">Hành động</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($employees as $e)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $e->full_name }}
                        </td>

                        <td class="px-4 py-3 text-gray-600">
                            {{ $e->email }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $e->phone }}
                        </td>

                        <td class="px-4 py-3">
                            <span
                                class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-700">
                                {{ ucfirst($e->role) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            @if($e->status)
                            <span
                                class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                Đang làm
                            </span>
                            @else
                            <span
                                class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">
                                Nghỉ
                            </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-center space-x-2">
                            <a href="{{ route('employees.show', $e) }}"
                                class="text-blue-600 hover:underline">
                                Xem
                            </a>

                            <a href="{{ route('employees.edit', $e) }}"
                                class="text-yellow-600 hover:underline">
                                Sửa
                            </a>

                            <form method="POST"
                                action="{{ route('employees.destroy', $e) }}"
                                class="inline"
                                onsubmit="return confirm('Xóa nhân viên này?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="text-red-600 hover:underline">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if($employees->isEmpty())
                    <tr>
                        <td colspan="6"
                            class="text-center py-6 text-gray-500">
                            Chưa có nhân viên nào
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>