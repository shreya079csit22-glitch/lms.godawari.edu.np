<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Issue;
use App\Models\BooksItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IssueController extends Controller
{
    /**
     * Show Issue & Return Page
     */
    public function index()
    {
        return view('issue.index');
    }

    /**
     * Search Student for Issuing
     */
    public function show(Request $request)
    {
        $request->validate([
            'student_id' => 'required'
        ]);

        $student = Student::with(['issues' => function ($q) {
                $q->where('status', 'issued');
            }, 'issues.book.book'])
            ->where('roll_no', $request->student_id)
            ->orWhere('name', 'like', '%' . $request->student_id . '%')
            ->first();

        if (!$student) {
            return back()->with('error', 'Student not found.');
        }

        return view('issue.show', compact('student'));
    }

    /**
     * ISSUE BOOK POLICY
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'barcode' => 'required'
        ]);

        $student = Student::findOrFail($request->student_id);

        $bookItem = BooksItem::where('barcode', $request->barcode)->first();

        if (!$bookItem) {
            return back()->with('error', 'Book not found.');
        }

        /*
        |--------------------------------------------------------------------------
        | POLICY 1: Max 3 books per student
        |--------------------------------------------------------------------------
        */
        $activeBooks = Issue::where('student_id', $student->id)
            ->where('status', 'issued')
            ->count();

        if ($activeBooks >= 3) {
            return back()->with('error', 'Student already has maximum 3 books issued.');
        }

        /*
        |--------------------------------------------------------------------------
        | POLICY 2: Book already issued to someone else
        |--------------------------------------------------------------------------
        */
        $alreadyIssued = Issue::where('book_id', $bookItem->id)
            ->where('status', 'issued')
            ->exists();

        if ($alreadyIssued) {
            return back()->with('error', 'This book is already issued.');
        }

        /*
        |--------------------------------------------------------------------------
        | POLICY 3: Same book title already issued to same student
        |--------------------------------------------------------------------------
        */
        $alreadyHasSameTitle = Issue::where('student_id', $student->id)
            ->whereHas('book', function ($q) use ($bookItem) {
                $q->where('book_id', $bookItem->book_id);
            })
            ->where('status', 'issued')
            ->exists();

        if ($alreadyHasSameTitle) {
            return back()->with('error', 'Student already has this book.');
        }

        /*
        |--------------------------------------------------------------------------
        | ISSUE BOOK
        |--------------------------------------------------------------------------
        */
        Issue::create([
            'student_id' => $student->id,
            'book_id' => $bookItem->id,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
            'returned_at' => null,
            'status' => 'issued'
        ]);

        return back()->with('success',
            $bookItem->book->title . " issued to " .
            $student->name .
            " (Roll No: " . $student->roll_no . ")"
        );
    }

    /**
     * RETURN BOOK POLICY
     */
    public function returnBook(Request $request)
    {
        $request->validate([
            'barcode' => 'required'
        ]);

        $bookItem = BooksItem::where('barcode', $request->barcode)->first();



 
      
        if (!$bookItem) {
            return back()->with('error', 'Book not found.');
        }

        /*
        |--------------------------------------------------------------------------
        | Find active issue only
        |--------------------------------------------------------------------------
        */
        $issue = Issue::where('book_id', $bookItem->id)
            ->where('status', 'issued')
            ->whereNull('returned_at')
            ->first();

          
        if (!$issue) {
            return back()->with('error', 'No active allocation found for this book.');
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE RETURN
        |--------------------------------------------------------------------------
        */
        $issue->update([
            'returned_at' => now(),
            'status' => 'returned'
        ]);
   


        /*
        |--------------------------------------------------------------------------
        | Check Fine (Optional)
        |--------------------------------------------------------------------------
        */
        $fineMessage = '';

        if (Carbon::parse($issue->due_date)->isPast()) {
            $daysLate = Carbon::parse($issue->due_date)->diffInDays(now());
            $fine = $daysLate * 5; // Rs 5 per day
            $fineMessage = " | Late by $daysLate days. Fine: Rs $fine";
        }

        return back()->with('success',
            $bookItem->book->title . " returned from " .
            $issue->student->name .
            " at " . now()->format('d M Y, h:i A') .
            $fineMessage
        );
    }
}
