@extends('layouts.index')

@section('content')
<div class="w-full min-h-screen bg-[#f8fafc] py-12 px-4 flex flex-col items-center justify-start font-sans">
    <div class="w-full max-w-4xl bg-white rounded-lg shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-100 p-6 md:p-10 space-y-8 mt-4">

        <!-- BACK BUTTON -->
        <div class="mb-4">
            <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}"
               class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-700 text-xs font-bold uppercase tracking-wider transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                BACK TO RECORDS
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded px-4 py-3">
                <div class="font-bold text-sm mb-2">Please fix the following:</div>
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $cat = strtolower($category);
        @endphp

        <!-- ==================== BAPTISM EDIT ==================== -->
        @if($cat === 'baptism')
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                EDIT BAPTISMAL RECORD
            </div>

            <form action="{{ route('records.update', ['id' => $record->id]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <input type="hidden" name="category" value="Baptism">
                <input type="hidden" name="book_number" value="{{ $record->book_number ?? $book_number }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ $record->book_number ?? $book_number }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" required value="{{ $record->page_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" required value="{{ $record->line_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. BAPTISMAL INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. BAPTISMAL INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Baptism</label>
                            <input type="date" name="baptism_date" required value="{{ $record->baptism_date ? \Carbon\Carbon::parse($record->baptism_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- II. CHILD'S INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. CHILD'S INFORMATION</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name and Surname</label>
                            <input type="text" name="candidate_name" required
                                   value="{{ trim(($record->first_name ?? '') . ' ' . ($record->middle_name ?? '') . ' ' . ($record->last_name ?? '')) }}"
                                   class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- III. BIRTH DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. BIRTH DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Birth</label>
                            <input type="date" name="birth_date" required value="{{ $record->birth_date ? \Carbon\Carbon::parse($record->birth_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Legitimacy</label>
                            <select name="legitimacy" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
    @foreach(['Legitimate', 'Illegitimate', 'Civil', 'Cath.', 'Aglipayan', 'Muslim', ' Methodism', 'Natural'] as $leg)
        <option value="{{ $leg }}" {{ $record->legitimacy === $leg ? 'selected' : '' }}>{{ $leg }}</option>
    @endforeach
</select>
                        </div>
                    </div>
                </div>

                <!-- IV. PARENTS' INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">IV. PARENTS' INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Name and Surname</label>
                            <input type="text" name="father_name" required value="{{ $record->father_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Birthplace</label>
                            <input type="text" name="father_birthplace" value="{{ $record->father_birthplace }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Name and Surname</label>
                            <input type="text" name="mother_name" required value="{{ $record->mother_maiden_name ?? $record->mother_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Birthplace</label>
                            <input type="text" name="mother_birthplace" value="{{ $record->mother_birthplace }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="residence" value="{{ $record->residence }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- V. SPONSORS -->
<div>
    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">V. SPONSORS</h3>
    @php
        $godfatherParts = explode('—', $record->godfather ?? '', 2);
        $gfName = trim($godfatherParts[0] ?? '');
        $gfRes = trim($record->godfather_residence ?? ($godfatherParts[1] ?? ''));

        $godmotherParts = explode('—', $record->godmother ?? '', 2);
        $gmName = trim($godmotherParts[0] ?? '');
        $gmRes = trim($record->godmother_residence ?? ($godmotherParts[1] ?? ''));
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godfather's Name and Surname</label>
            <input type="text" name="godfather" value="{{ $gfName }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godfather)</label>
            <input type="text" name="godfather_residence" value="{{ $gfRes }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godmother's Name and Surname</label>
            <input type="text" name="godmother" value="{{ $gmName }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godmother)</label>
            <input type="text" name="godmother_residence" value="{{ $gmRes }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
        </div>
    </div>
</div>
                <!-- VI. NAME OF MINISTER & REMARKS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">VI. NAME OF MINISTER</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" required value="{{ $record->minister_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all">{{ $record->remarks }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        UPDATE BAPTISM RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        @endif

        <!-- ==================== COMMUNION EDIT ==================== -->
        @if($cat === 'communion')
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                EDIT HOLY COMMUNION RECORD
            </div>

            <form action="{{ route('records.update', ['id' => $record->id]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <input type="hidden" name="category" value="Communion">
                <input type="hidden" name="book_number" value="{{ $record->book_number ?? $book_number }}">

                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ $record->book_number ?? $book_number }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" required value="{{ $record->page_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" required value="{{ $record->line_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. COMMUNICANT INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name</label>
                            <input type="text" name="first_name" required value="{{ $record->first_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name</label>
                            <input type="text" name="last_name" required value="{{ $record->last_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Address)</label>
                            <input type="text" name="residence" value="{{ $record->residence }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. SACRAMENTAL DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of First Communion</label>
                            <input type="date" name="communion_date" required value="{{ $record->communion_date ? \Carbon\Carbon::parse($record->communion_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" required value="{{ $record->minister_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Baptism</label>
                            <input type="date" name="baptism_date" value="{{ $record->baptism_date ? \Carbon\Carbon::parse($record->baptism_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Place of Baptism</label>
                            <input type="text" name="place_of_baptism" value="{{ $record->place_of_baptism }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        UPDATE COMMUNION RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        @endif

        <!-- ==================== CONFIRMATION EDIT ==================== -->
        @if($cat === 'confirmation')
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                EDIT CONFIRMATION RECORD
            </div>

            <form action="{{ route('records.update', ['id' => $record->id]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <input type="hidden" name="category" value="Confirmation">
                <input type="hidden" name="book_number" value="{{ $record->book_number ?? $book_number }}">

                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ $record->book_number ?? $book_number }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" required value="{{ $record->page_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" required value="{{ $record->line_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Year</label>
                            <input type="text" name="year" required value="{{ $record->year }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Month & Day</label>
                            <input type="text" name="month_day" required value="{{ $record->month_day }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. CHILD'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Names and Surname</label>
                            <input type="text" name="candidate_name" required value="{{ trim(($record->first_name ?? '') . ' ' . ($record->last_name ?? '')) }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Place of Baptism</label>
                            <input type="text" name="place_of_baptism" value="{{ $record->place_of_baptism }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                            <input type="number" name="age" required value="{{ $record->age }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Parish</label>
                            <input type="text" name="parish_name" value="{{ $record->parish_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. PARENT'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Name and Surname</label>
                            <input type="text" name="father_name" value="{{ $record->father_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Name and Surname</label>
                            <input type="text" name="mother_name" required value="{{ $record->mother_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="parents_residence" value="{{ $record->parents_residence }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. SPONSORS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godfather's Name and Surname</label>
                            <input type="text" name="godfather_name" value="{{ $record->godfather_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godfather)</label>
                            <input type="text" name="godfather_residence" value="{{ $record->godfather_residence }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godmother's Name and Surname</label>
                            <input type="text" name="godmother_name" value="{{ $record->godmother_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godmother)</label>
                            <input type="text" name="godmother_residence" value="{{ $record->godmother_residence }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">IV. NAME OF MINISTER</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister (Bishop / Priest)</label>
                            <input type="text" name="minister_name" required value="{{ $record->minister_name }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all">{{ $record->remarks }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        UPDATE CONFIRMATION RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        @endif

        <!-- ==================== WEDDING EDIT ==================== -->
        @if($cat === 'wedding')
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                EDIT WEDDING RECORD
            </div>

            <form action="{{ route('records.update', ['id' => $record->id]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <input type="hidden" name="category" value="Wedding">
                <input type="hidden" name="book_number" value="{{ $record->book_number ?? $book_number }}">

                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ $record->book_number ?? $book_number }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" required value="{{ $record->page_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" required value="{{ $record->line_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Year</label>
                            <input type="text" name="year" required value="{{ $record->year }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Month & Day</label>
                            <input type="text" name="month_day" required value="{{ $record->month_day }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. GROOM'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Full Name</label>
                            <input type="text" name="groom_name" required value="{{ $record->groom_name ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Age</label>
                            <input type="number" name="groom_age" value="{{ $record->groom_age ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Father</label>
                            <input type="text" name="groom_father" value="{{ $record->groom_father ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Mother</label>
                            <input type="text" name="groom_mother" value="{{ $record->groom_mother ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Residence</label>
                            <input type="text" name="groom_residence" value="{{ $record->groom_residence ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. BRIDE'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Full Name</label>
                            <input type="text" name="bride_name" required value="{{ $record->bride_name ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Age</label>
                            <input type="number" name="bride_age" value="{{ $record->bride_age ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Father</label>
                            <input type="text" name="bride_father" value="{{ $record->bride_father ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Mother</label>
                            <input type="text" name="bride_mother" value="{{ $record->bride_mother ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Residence</label>
                            <input type="text" name="bride_residence" value="{{ $record->bride_residence ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. WITNESSES & MINISTER</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Sponsor / Witness 1</label>
                            <input type="text" name="sponsor_1" value="{{ $record->sponsor_1 ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Sponsor / Witness 2</label>
                            <input type="text" name="sponsor_2" value="{{ $record->sponsor_2 ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Marriage</label>
                            <input type="date" name="marriage_date" value="{{ !empty($record->marriage_date) ? \Carbon\Carbon::parse($record->marriage_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" required value="{{ $record->minister_name ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all">{{ $record->remarks ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        UPDATE WEDDING RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        @endif

        <!-- ==================== FUNERAL EDIT ==================== -->
        @if($cat === 'funeral')
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                EDIT FUNERAL RECORD
            </div>

            <form action="{{ route('records.update', ['id' => $record->id]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <input type="hidden" name="category" value="Funeral">
                <input type="hidden" name="book_number" value="{{ $record->book_number ?? $book_number }}">

                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ $record->book_number ?? $book_number }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" required value="{{ $record->page_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" required value="{{ $record->line_number }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. DECEASED INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name</label>
                            <input type="text" name="deceased_name" required value="{{ $record->deceased_name ?? trim(($record->first_name ?? '') . ' ' . ($record->last_name ?? '')) }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                            <input type="number" name="age" value="{{ $record->age ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Death</label>
                            <input type="date" name="death_date" value="{{ !empty($record->death_date) ? \Carbon\Carbon::parse($record->death_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Burial</label>
                            <input type="date" name="burial_date" value="{{ !empty($record->burial_date) ? \Carbon\Carbon::parse($record->burial_date)->format('Y-m-d') : '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence / Address</label>
                            <input type="text" name="residence" value="{{ $record->residence ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. FAMILY & BURIAL DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Spouse / Next of Kin</label>
                            <input type="text" name="spouse_or_kin" value="{{ $record->spouse_or_kin ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Cemetery / Place of Burial</label>
                            <input type="text" name="burial_place" value="{{ $record->burial_place ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" required value="{{ $record->minister_name ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Cause of Death</label>
                            <input type="text" name="cause_of_death" value="{{ $record->cause_of_death ?? '' }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all">{{ $record->remarks ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        UPDATE FUNERAL RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => $category, 'book_number' => $book_number]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        @endif

    </div>
</div>
@endsection