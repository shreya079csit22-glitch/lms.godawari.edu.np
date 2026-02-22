<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BooksItem;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /* ================= INDEX (SEARCH ENABLED) ================= */
    public function index(Request $request)
    {
        $search = $request->search;

        $books = Book::with('items')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%$search%")
                    ->orWhere('author', 'like', "%$search%")
                    ->orWhere('isbn', 'like', "%$search%")
                    ->orWhere('category', 'like', "%$search%");
            })
            ->latest()
            ->get();

        return view('books.index', compact('books'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $department = Department::all();
        $categories = Department::all();
        $max_acc_no = BooksItem::max('barcode') ?? 0;
        $next_acc_no = $max_acc_no + 1;
        return view('books.create', compact('categories', 'next_acc_no', 'department'));
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'required|string|unique:books',
            'category' => 'required',
            'publisher' => 'required|string',
            'publication_year' => 'required|digits:4|integer',
            'total_copies' => 'required|integer|min:1',
            'acc_no_start' => 'required|integer',
            'acc_no_end' => 'required|integer|gte:acc_no_start',
        ], [
            'isbn.required' => 'The ISBN field cannot be empty.',
            'isbn.unique' => 'A book with this ISBN already exists.',
            'acc_no_end.gte' => 'The ending accession number must be greater than or equal to the starting accession number.',

        ]);

        // ✅ CREATE BOOK (NO available_copies)
        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'category_id' => $request->category,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'total_copies' => $request->total_copies,
            'edition'=>$request->edition,
            'accnofrom' => $request->acc_no_start,
            'accnoto' => $request->acc_no_end
        ]);

        // ✅ CREATE BOOK ITEMS (BARCODES)
        $items = [];
        for ($i = $request->acc_no_start; $i <= $request->acc_no_end; $i++) {
            $items[] = [
                'book_id' => $book->id,
                'barcode' => $i,

            ];
        }

        BooksItem::insertOrIgnore($items);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        $categories = [
            '11 Science',
            '11 Management',
            '11 Hotel Management',
            '12 Science',
            '12 Management',
            '12 Hotel Management',
            'BBS',
            'BCA',
            'BSCCSIT',
            'MBA',
            'BBA'
        ];

        return view('books.edit', compact('book', 'categories'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'category' => 'required|string',
            'publisher' => 'required|string',
            'publication_year' => 'required|digits:4|integer',
            'total_copies' => 'required|integer|min:1',
        ]);

        // ✅ UPDATE BOOK (NO available_copies)
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'category' => $request->category,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'total_copies' => $request->total_copies,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    /* ================= DELETE ================= */
    public function destroy($id)
    {
        Book::findOrFail($id)->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }
}
