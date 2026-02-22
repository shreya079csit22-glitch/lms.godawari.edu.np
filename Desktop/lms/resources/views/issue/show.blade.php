@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8 space-y-8">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <!-- PROFILE -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-6 text-white shadow">

        <div class="flex flex-col lg:flex-row justify-between items-center gap-6">

            <div>
                <h1 class="text-2xl font-bold">{{ $student->name }}</h1>
                <p>Roll No: {{ $student->roll_no }}</p>
            </div>

            <!-- ISSUE FORM -->
            <form action="{{ route('issue.store') }}" method="get" class="flex gap-3">
              
                <input type="hidden" name="student_id" value="{{ $student->id }}">

                <input type="text"
                    name="barcode"
                    id="barcodeInput"
                    placeholder="Scan barcode"
                    class="p-3 rounded-xl text-black bg-white" 
                    required>

                <button class="bg-white text-indigo-600 px-4 py-2 rounded-xl font-semibold hover:bg-amber-200">
                    Issue
                </button>
            </form>

        </div>

    </div>


    <!-- ISSUED TABLE -->
    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-lg font-semibold mb-6">Issued Books</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <thead>
                    <tr class="border-b text-gray-500 uppercase text-xs">
                        <th class="py-3 text-left">Book</th>
                        <th>Issued</th>
                        <th>Due</th>
                        <th>Status</th>
                    
                    </tr>
                </thead>

                <tbody>

                @forelse($student->issues as $issue)

                    <tr class="border-b">

                  <td class="py-4">
    {{ $issue->book->book->title ?? 'N/A' }}
    <br>
    <span class="text-xs text-gray-500">
        Barcode: {{ $issue->book->barcode }}
    </span>
</td>

                        <td>{{ $issue->issued_at }}</td>
                        <td>{{ $issue->due_date }}</td>

                        <td>
                            @if($issue->status == 'returned')
                                <span class="text-green-600">Returned</span>
                            @else
                                <span class="text-yellow-600">Issued</span>
                            @endif
                        </td>

                      

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">
                            No books issued
                        </td>
                    </tr>
                @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const barcodeInput = document.getElementById("barcodeInput");
        if (barcodeInput) {
            barcodeInput.focus();
        }
    });
</script>


@endsection
