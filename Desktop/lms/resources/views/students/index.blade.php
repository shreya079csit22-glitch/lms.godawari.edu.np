@extends('layouts.app')

@section('content')
@if (session('success'))
    <div class="max-w-6xl mx-auto px-4 pt-6">
        <div id="successMessage"
             class="bg-green-100 text-green-700 p-3 rounded mb-4 transition-opacity duration-500">
            {{ session('success') }}
        </div>
    </div>

    <script>
        setTimeout(function () {
            let msg = document.getElementById('successMessage');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }, 5000); // 5 seconds
    </script>
@endif

<div class="max-w-6xl mx-auto px-4 py-8">

   <div class="mb-6 flex justify-between items-center">

    <!-- Page Title -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Students</h2>
        <p class="text-slate-500 text-sm">Manage student records</p>
    </div>

    <!-- Add Student Button -->
    <a href="{{ route('student.create') }}"
       class="px-6 py-2 rounded-lg
              bg-red-500 text-white font-semibold
              hover:bg-green-500 transition duration-300">
        + Add Student
    </a>

</div>


    <!-- Table Card -->
    <div class="relative -mx-4 sm:-mx-0 overflow-x-auto">
        <div class="bg-white shadow-lg rounded-xl min-w-[700px]">

            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-slate-700">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">S.N</th>
                        <th class="px-6 py-3 text-left font-semibold">Name</th>
                        <th class="px-6 py-3 text-left font-semibold">Roll No</th>
                        <th class="px-6 py-3 text-left font-semibold">Email</th>
                        <th class="px-6 py-3 text-left font-semibold">Faculty</th>
                        <th class="px-6 py-3 text-left font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @php $i = 1; @endphp

                    @forelse ($students as $student)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-sm">{{ $i }}</td>
                            <td class="px-6 py-4 text-sm font-medium">{{ $student->name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $student->roll_no }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $student->email }}</td>
                            <td class="px-6 py-4 text-sm">{{ $student->faculty }}</td>

                            <!-- Action -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <!-- Edit -->
                                    <a href="{{ route('student.edit', $student->id) }}"
                                       class="bg-amber-200 p-2 rounded
                                              hover:bg-green-500 hover:text-white transition">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('student.destroy', $student->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-200 p-2 rounded
                                                       hover:bg-red-500 hover:text-white transition">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        @php $i++; @endphp
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-500">
                                No students found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
