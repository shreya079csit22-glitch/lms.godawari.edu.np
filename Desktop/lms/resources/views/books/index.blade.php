@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-6">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Books Catalog</h2>
            <p class="text-sm text-gray-500">Manage your library collection</p>
        </div>

        <a href="{{ route('books.create') }}"
           class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800">
            + Add New Book
        </a>
    </div>

    <!-- Books Table -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-700">
                Books ({{ $books->count() }})
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Author</th>
                        <th class="px-4 py-3">ISBN</th>
                        <th class="px-4 py-3">Publisher</th>
                        <th class="px-4 py-3">Year</th>
                        <th class="px-4 py-3 text-center">Total</th>
                        <th class="px-4 py-3 text-center">Available</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse ($books as $book)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $book->title }}</td>
                        <td class="px-4 py-3">{{ $book->author }}</td>
                        <td class="px-4 py-3">{{ $book->isbn }}</td>
                        <td class="px-4 py-3">{{ $book->publisher }}</td>
                        <td class="px-4 py-3">{{ $book->publication_year }}</td>
                        <td class="px-4 py-3 text-center">{{ $book->total_copies }}</td>
                        <td class="px-4 py-3 text-center">{{ $book->items->count() }}</td>

                        <!-- Status -->
                        <td class="px-4 py-3 text-center">
                            @if ($book->items->count() == 0)
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                    Out of Stock
                                </span>
                            @elseif ($book->items->count() <= 2)
                                <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs">
                                    Low Stock
                                </span>
                            @else
                                <span class="bg-black text-white px-3 py-1 rounded-full text-xs">
                                    Available
                                </span>
                            @endif
                        </td>

                        <!-- Action -->
                        <td class="px-4 py-3 text-center space-x-2">
                            <button onclick="toggleCopies({{ $book->id }})"
                                    class="text-gray-700 text-xs underline">
                                View Copies
                            </button>

                            <a href="{{ route('books.edit', $book->id) }}"
                               class="text-blue-600 text-xs">
                                Edit
                            </a>

                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this book?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Copies Dropdown -->
                    <tr id="copies-{{ $book->id }}" class="hidden bg-gray-50">
                        <td colspan="10" class="px-6 py-4">
                            @if ($book->items->count())
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($book->items as $item)
                                        <span class="px-3 py-1 border rounded text-sm bg-white">
                                            Acc No: {{ $item->barcode }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <em class="text-gray-500">No copies available</em>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-6 text-gray-500">
                            No books found
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function toggleCopies(id) {
    document.getElementById('copies-' + id).classList.toggle('hidden');
}
</script>

@endsection
