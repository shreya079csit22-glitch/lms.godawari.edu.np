@extends("layouts.app")
@section("content")

<!-- Backdrop -->
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <!-- Modal -->
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6 relative">

        <!-- Header -->
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Edit Student</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Update the student details.
                </p>
            </div>

            <a href="{{ route('student.index') }}"
               class="text-slate-400 hover:text-black text-2xl leading-none">
                &times;
            </a>
        </div>

        <!-- Form -->
        <form method="POST"
              action="{{ route('student.update', $student->id) }}"
              class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Student Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Student Name
                    </label>
                    <input type="text" name="name"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                        value="{{ old('name', $student->name) }}"
                        required>
                </div>

                <!-- Roll Number -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Roll Number
                    </label>
                    <input type="text" name="roll_no"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                        value="{{ old('roll_no', $student->roll_no) }}"
                        required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input type="email" name="email"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                        value="{{ old('email', $student->email) }}"
                        required>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Password
                    </label>
                    <input type="password" name="password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                        placeholder="Leave blank to keep current password">
                </div>

                <!-- Faculty -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Faculty
                    </label>
                    <select name="faculty"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        <option value="">Select Faculty</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty }}"
                                {{ old('faculty', $student->faculty) == $faculty ? 'selected' : '' }}>
                                {{ $faculty }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('student.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-black text-white hover:bg-slate-800">
                    Update Student
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
