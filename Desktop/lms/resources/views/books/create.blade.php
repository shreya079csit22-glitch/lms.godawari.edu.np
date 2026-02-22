@extends('layouts.app')

@section('content')
    <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

        <div class="bg-white w-full max-w-2xl rounded-xl shadow-xl p-6 relative">

            <!-- Close Button -->
            <a href="{{ route('books.index') }}"
                class="absolute top-3 right-3 text-gray-500 hover:text-black text-xl">&times;</a>

            <!-- Title -->
            <h2 class="text-xl font-bold">Add New Book</h2>
            <p class="text-gray-500 text-sm mt-1">Enter the details of the new book.</p>

            <form action="{{ route('books.store') }}" method="POST" class="mt-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Book Title -->
                    <div>
                        <label class="text-sm font-semibold">Book Title</label>
                        <input type="text" name="title" placeholder="Enter book title" value="{{ old('title') }}"
                            class=" form-control mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400 ">
                        @error('title')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div>
                        <label class="text-sm font-semibold">Author</label>
                        <input type="text" name="author" placeholder="Enter author name" value="{{ old('author') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                        @error('author')
                            <div class=" text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label class="text-sm font-semibold">ISBN</label>
                        <input type="text" name="isbn" placeholder="978-XXXXXXXXXX" value="{{ old('isbn') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">

                        @error('isbn')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="text-sm font-semibold">Faculty</label>
                        <select name="category"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                            <option value="{{ old('category') }}">Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Publisher -->
                    <div>
                        <label class="text-sm font-semibold">Publisher</label>
                        <input type="text" name="publisher" placeholder="Enter publisher" value="{{ old('publisher') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                        @error('publisher')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Publication Year -->
                    <div>
                        <label class="text-sm font-semibold">Publication Year</label>
                        <input type="number" name="publication_year" placeholder="2024"
                            value="{{ old('publication_year') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                        @error('publication_year')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                       <!-- Edition  -->
                    <div>
                        <label class="text-sm font-semibold">Edition</label>
                        <input type="text" name="edition" 
                            value="{{ old('edition') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                        @error('edition')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total Copies -->
                    <div>
                        <label class="text-sm font-semibold">Total Copies</label>
                        <input type="number" name="total_copies" id="total_copies" placeholder="5"
                            value="{{ old('total_copies') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400">
                        @error('total_copies')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- this is for acc no --}}
                    <div>
                        <label class="text-sm font-semibold">Accession No From</label>
                        <input type="number" name="acc_no_start" id="acc_no_start" placeholder="100"
                            value="{{ old('acc_no_start', $next_acc_no) }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400"
                            readonly>
                        @error('acc_no_start')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Accession No TO</label>
                        <input type="number" name="acc_no_end" id="acc_no_end" placeholder="103"
                            value="{{ old('acc_no_end') }}"
                            class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400"
                            readonly>
                        @error('acc_no_end')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror

                    </div>



                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('books.index') }}"
                        class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-100 text-sm">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-2 rounded-lg bg-black text-white text-sm font-semibold hover:opacity-90">
                        Add Book
                    </button>
                </div>

            </form>
        </div>
    </div>
    <script>
        // Auto-focus the first input field when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[name="title"]');
            if (firstInput) {
                firstInput.focus();
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const copiesInput = document.getElementById('total_copies');
            const startInput = document.getElementById('acc_no_start');
            const endInput = document.getElementById('acc_no_end');

            function calculateAccessionEnd() {
                const copies = parseInt(copiesInput.value);
                const start = parseInt(startInput.value);

                if (!isNaN(copies) && !isNaN(start) && copies > 0) {
                    endInput.value = start + copies - 1;
                } else {
                    endInput.value = '';
                }
            }

            copiesInput.addEventListener('input', calculateAccessionEnd);
            startInput.addEventListener('input', calculateAccessionEnd);

        });
    </script>
@endsection
