@extends('layouts.app')

@section('content')

<!-- Backdrop -->
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <!-- Modal -->
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6 relative">

        <!-- Header -->
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Edit Book</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Update the book details.
                </p>
            </div>

            <a href="{{ route('books.index') }}"
               class="text-slate-400 hover:text-black text-2xl leading-none">
                &times;
            </a>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Title -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Book Title
                    </label>
                    <input type="text" name="title"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('title', $book->title) }}" required>
                </div>

                <!-- Author -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Author
                    </label>
                    <input type="text" name="author"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('author', $book->author) }}" required>
                </div>

                <!-- ISBN -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        ISBN
                    </label>
                    <input type="text" name="isbn"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('isbn', $book->isbn) }}" required>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Category
                    </label>
                    <select name="category"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                            required>
                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                {{ old('category', $book->category) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Publisher -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Publisher
                    </label>
                    <input type="text" name="publisher"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('publisher', $book->publisher) }}" required>
                </div>

                <!-- Publication Year -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Publication Year
                    </label>
                    <input type="number" name="publication_year"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('publication_year', $book->publication_year) }}"
                           min="1900" max="{{ date('Y') }}" required>
                </div>

                <!-- Total Copies -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Total Copies
                    </label>
                    <input type="number" name="total_copies"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-black focus:outline-none"
                           value="{{ old('total_copies', $book->total_copies) }}"
                           min="1" required>
                    <p class="text-xs text-slate-500 mt-1">
                        Total copies should match the number of physical books.
                    </p>
                </div>

            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('books.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-black text-white hover:bg-slate-800">
                    Update Book
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
