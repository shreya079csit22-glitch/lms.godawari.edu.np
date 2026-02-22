@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Departments</h2>
            <p class="text-sm text-gray-500">Manage college departments</p>
        </div>

        <a href="{{ route('departments.create') }}"
           class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800">
            + Add Department
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Department Name</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($departments as $department)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>

                            <td class="px-4 py-3 font-medium">
                                {{ $department->name }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-4">

                                    <a href="{{ route('departments.edit', $department->id) }}"
                                       class="text-blue-600 hover:underline text-xs">
                                        Edit
                                    </a>

                                    <form action="{{ route('departments.destroy', $department->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this department?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:underline text-xs">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"
                                class="text-center py-6 text-gray-500">
                                No departments found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
