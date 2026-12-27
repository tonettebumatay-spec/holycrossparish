@extends('layouts.index')

@section('content')
<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">

<div class="w-full min-h-screen bg-[#f8fafc] py-12 px-4 flex flex-col items-center justify-start font-sans">
    
    <div class="w-full max-w-4xl bg-white rounded-lg shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-100 p-6 md:p-10 space-y-8 mt-4">
        
        <!-- BACK BUTTON -->
        <div class="mb-4">
            <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" 
               class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-700 text-xs font-bold uppercase tracking-wider transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                BACK TO RECORDS
            </a>
        </div>

        {{-- ✅ SINGLE-LINE AUTO-DISMISS ALERT (5 SECONDS) --}}
        @if ($errors->any())
            <div id="auto-dismiss-error" 
                 class="w-full bg-red-50 border border-red-200 text-red-800 rounded px-4 py-3 text-sm font-semibold shadow-sm transition-all duration-500">
                ⚠️ Please fix: {{ implode(', ', $errors->all()) }}
            </div>
            <script>
                setTimeout(function () {
                    const alertBox = document.getElementById('auto-dismiss-error');
                    if (alertBox) {
                        alertBox.style.opacity = '0';
                        alertBox.style.transform = 'translateY(-10px)';
                        setTimeout(() => alertBox.remove(), 500);
                    }
                }, 5000); // 5 seconds
            </script>
        @endif
        
        @if(strtolower(request('category')) === 'baptism')
            
            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                ADD BAPTISMAL RECORD
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-8">

                @csrf
                <input type="hidden" name="category" value="Baptism">
                <input type="hidden" name="book_number" value="{{ request('book_number') }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ request('book_number') }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" value="{{ old('page_number') }}" required min="1" max="200" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" value="{{ old('line_number') }}" required min="1" max="10" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. BAPTISMAL INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. BAPTISMAL INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Baptism</label>
                            <!-- ✅ FIXED: Inline style para siguradong nasa loob ng input ang icon -->
                            <div style="position: relative;">
                                <input type="text" name="baptism_date" value="{{ old('baptism_date') }}" placeholder="YYYY/MM/DD" required 
                                       class="flatpickr-baptism-date text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all"
                                       style="padding-right: 2.5rem;">
                                <svg style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem; color: #6b7280; pointer-events: none;"
                                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- II. CHILD'S INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. CHILD'S INFORMATION</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name and Surname</label>
                            <input type="text" name="candidate_name" value="{{ old('candidate_name') }}" placeholder="Name and Surname" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- III. BIRTH DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. BIRTH DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Birth</label>
                            <!-- ✅ FIXED: Inline style para siguradong nasa loob ng input ang icon -->
                            <div style="position: relative;">
                                <input type="text" name="birth_date" value="{{ old('birth_date') }}" placeholder="YYYY/MM/DD" required 
                                       class="flatpickr-baptism-date text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all"
                                       style="padding-right: 2.5rem;">
                                <svg style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem; color: #6b7280; pointer-events: none;"
                                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Legitimacy</label>
                            <input type="text" name="legitimacy" value="{{ old('legitimacy') }}" placeholder="e.g. Legitimate, Illegitimate, Civil, Aglipayan, Natural" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- IV. PARENTS' INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">IV. PARENTS' INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Name and Surname</label>
                            <input type="text" name="father_name" value="{{ old('father_name') }}" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Birthplace</label>
                            <input type="text" name="father_birthplace" value="{{ old('father_birthplace') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Name and Surname</label>
                            <input type="text" name="mother_name" value="{{ old('mother_name') }}" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Birthplace</label>
                            <input type="text" name="mother_birthplace" value="{{ old('mother_birthplace') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="residence" value="{{ old('residence') }}" placeholder="Street, Barangay, City/Municipality" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- V. SPONSORS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">V. SPONSORS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godfather's Name and Surname</label>
                            <input type="text" name="godfather" value="{{ old('godfather') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godfather)</label>
                            <input type="text" name="godfather_residence" value="{{ old('godfather_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godmother's Name and Surname</label>
                            <input type="text" name="godmother" value="{{ old('godmother') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godmother)</label>
                            <input type="text" name="godmother_residence" value="{{ old('godmother_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- VI. NAME OF MINISTER & REMARKS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">VI. NAME OF MINISTER</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" value="{{ old('minister_name') }}" placeholder="Rev. Fr. Name of Priest" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all" placeholder="Additional remarks...">{{ old('remarks') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        SAVE RECORD TO BAPTISM BOOK
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @elseif(strtolower(request('category')) === 'communion')

            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                ADD HOLY COMMUNION RECORD
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="category" value="Communion">
                <input type="hidden" name="book_number" value="{{ request('book_number', 1) }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ request('book_number', 1) }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" value="{{ old('page_number') }}" required min="1" max="200" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" value="{{ old('line_number') }}" required min="1" max="10" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. COMMUNICANT INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. COMMUNICANT INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="First Name" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Last Name / Surname" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Address)</label>
                            <input type="text" name="residence" value="{{ old('residence') }}" placeholder="Street, Barangay, City/Municipality" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- II. SACRAMENTAL DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. SACRAMENTAL DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of First Communion</label>
                            <input type="date" name="communion_date" value="{{ old('communion_date') }}" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" value="{{ old('minister_name') }}" placeholder="Rev. Fr. Name of Priest" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Baptism</label>
                            <input type="date" name="baptism_date" value="{{ old('baptism_date') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Place of Baptism</label>
                            <input type="text" name="place_of_baptism" value="{{ old('place_of_baptism') }}" placeholder="Parish Church, Town/City" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        SAVE RECORD TO COMMUNION BOOK
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @elseif(strtolower(request('category')) === 'confirmation')

            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                ADD CONFIRMATION RECORD
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="category" value="Confirmation">
                <input type="hidden" name="book_number" value="{{ request('book_number', 1) }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ request('book_number', 1) }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" value="{{ old('page_number') }}" required min="1" max="200" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" value="{{ old('line_number') }}" required min="1" max="10" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Year</label>
                            <input type="text" name="year" value="{{ old('year') }}" placeholder="e.g. 2026" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Month & Day of Confirmation</label>
                            <input type="text" name="month_day" value="{{ old('month_day') }}" placeholder="e.g. May 21" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. CHILD'S INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. CHILD'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Names and Surname</label>
                            <input type="text" name="candidate_name" value="{{ old('candidate_name') }}" required placeholder="First Name M.I. Surname" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Place of Baptism</label>
                            <input type="text" name="place_of_baptism" value="{{ old('place_of_baptism') }}" placeholder="Parish Church, Town/City" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                            <input type="number" name="age" value="{{ old('age') }}" placeholder="Age" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Parish</label>
                            <input type="text" name="parish_name" value="{{ old('parish_name') }}" placeholder="Name of Parish" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- II. PARENT'S INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. PARENT'S INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Father's Name and Surname</label>
                            <input type="text" name="father_name" value="{{ old('father_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Mother's Name and Surname</label>
                            <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="parents_residence" value="{{ old('parents_residence') }}" placeholder="Street, Barangay, City/Municipality" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- III. SPONSORS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. SPONSORS <span class="text-xs font-normal text-gray-500">(Nullable Names and Residence)</span></h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godfather's Name and Surname</label>
                            <input type="text" name="godfather_name" value="{{ old('godfather_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godfather)</label>
                            <input type="text" name="godfather_residence" value="{{ old('godfather_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Godmother's Name and Surname</label>
                            <input type="text" name="godmother_name" value="{{ old('godmother_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Godmother)</label>
                            <input type="text" name="godmother_residence" value="{{ old('godmother_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- IV. NAME OF MINISTER & REMARKS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">IV. NAME OF MINISTER</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister (Bishop / Priest)</label>
                            <input type="text" name="minister_name" value="{{ old('minister_name') }}" placeholder="Most Rev. / Rev. Fr. Name" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all" placeholder="Additional remarks...">{{ old('remarks') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        SAVE RECORD TO CONFIRMATION BOOK
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @elseif(strtolower(request('category')) === 'wedding')

            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                ADD WEDDING RECORD
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="category" value="Wedding">
                <input type="hidden" name="book_number" value="{{ request('book_number', 1) }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ request('book_number', 1) }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" value="{{ old('page_number') }}" required min="1" max="200" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" value="{{ old('line_number') }}" required min="1" max="10" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Year</label>
                            <input type="text" name="year" value="{{ old('year') }}" placeholder="e.g. 2026" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Month & Day</label>
                            <input type="text" name="month_day" value="{{ old('month_day') }}" placeholder="e.g. May 21" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. GROOM DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. GROOM DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name of Groom</label>
                            <input type="text" name="groom_name" value="{{ old('groom_name') }}" required placeholder="First Name M.I. Surname" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Birthplace (Contracting Party)</label>
                            <input type="text" name="groom_birthplace" value="{{ old('groom_birthplace') }}" placeholder="City/Municipality, Province" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                            <input type="number" name="groom_age" value="{{ old('groom_age') }}" required placeholder="Groom's Age" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Civil Status</label>
                            <input type="text" name="groom_status" value="{{ old('groom_status') }}" placeholder="Single / Widower" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="groom_residence" value="{{ old('groom_residence') }}" placeholder="Street, Barangay, City/Municipality" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Parents</label>
                            <input type="text" name="groom_parents" value="{{ old('groom_parents') }}" placeholder="Father & Mother Names" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Groom's Parents Residence</label>
                            <input type="text" name="groom_parents_residence" value="{{ old('groom_parents_residence') }}" placeholder="Parents' Residence" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- II. BRIDE DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. BRIDE DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name of Bride</label>
                            <input type="text" name="bride_name" value="{{ old('bride_name') }}" required placeholder="First Name M.I. Maiden Surname" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Birthplace (Contracting Party)</label>
                            <input type="text" name="bride_birthplace" value="{{ old('bride_birthplace') }}" placeholder="City/Municipality, Province" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                            <input type="number" name="bride_age" value="{{ old('bride_age') }}" required placeholder="Bride's Age" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Civil Status</label>
                            <input type="text" name="bride_status" value="{{ old('bride_status') }}" placeholder="Single / Widow" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="bride_residence" value="{{ old('bride_residence') }}" placeholder="Street, Barangay, City/Municipality" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Parents</label>
                            <input type="text" name="bride_parents" value="{{ old('bride_parents') }}" placeholder="Father & Mother Names" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bride's Parents Residence</label>
                            <input type="text" name="bride_parents_residence" value="{{ old('bride_parents_residence') }}" placeholder="Parents' Residence" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- III. WITNESSES -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. WITNESSES</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Witness Name and Surname</label>
                            <input type="text" name="witness1_name" value="{{ old('witness1_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Witness 1)</label>
                            <input type="text" name="witness1_residence" value="{{ old('witness1_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Witness Name and Surname</label>
                            <input type="text" name="witness2_name" value="{{ old('witness2_name') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence (Witness 2)</label>
                            <input type="text" name="witness2_residence" value="{{ old('witness2_residence') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- IV. MINISTER & REMARKS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">IV. MINISTER & REMARKS</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" value="{{ old('minister_name') }}" placeholder="Rev. Fr. Name of Priest" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all" placeholder="Additional remarks...">{{ old('remarks') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        SAVE RECORD TO WEDDING BOOK
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @elseif(strtolower(request('category')) === 'funeral')

            <div class="w-full bg-[#242b35] text-white text-center py-3.5 rounded-sm uppercase font-bold text-sm tracking-[0.2em] shadow-sm">
                ADD FUNERAL RECORD
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="category" value="Funeral">
                <input type="hidden" name="book_number" value="{{ request('book_number') }}">

                <!-- REGISTRY REFERENCES -->
                <div class="bg-gray-50 p-5 rounded-sm border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Book Number</label>
                            <input type="text" value="{{ request('book_number') }}" readonly class="text-sm w-full bg-gray-100 border border-gray-300 rounded px-3 py-2.5 text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Page Number</label>
                            <input type="number" name="page_number" value="{{ old('page_number') }}" required min="1" max="200" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1.5">Line Number</label>
                            <input type="number" name="line_number" value="{{ old('line_number') }}" required min="1" max="10" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- I. DECEASED INFORMATION -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">I. DECEASED INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name of Deceased</label>
                            <input type="text" name="deceased_name" value="{{ old('deceased_name') }}" required placeholder="First Name M.I. Surname" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age at Death</label>
                            <input type="text" name="age" value="{{ old('age') }}" placeholder="e.g. 6 days, 6 months, 6 years" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Civil Status</label>
                            <select name="civil_status" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                                <option value="Single" {{ old('civil_status') == 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ old('civil_status') == 'Married' ? 'selected' : '' }}>Married</option>
                                <option value="Widowed" {{ old('civil_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                <option value="Child" {{ old('civil_status') == 'Child' ? 'selected' : '' }}>Child</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Spouse Name (if married)</label>
                            <input type="text" name="spouse_name" value="{{ old('spouse_name') }}" placeholder="Name of spouse" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Residence</label>
                            <input type="text" name="residence" value="{{ old('residence') }}" placeholder="Barrio, Municipality, Province" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- II. DEATH & BURIAL DETAILS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">II. DEATH & BURIAL DETAILS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Death</label>
                            <input type="date" name="death_date" value="{{ old('death_date') }}" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date of Burial</label>
                            <input type="date" name="burial_date" value="{{ old('burial_date') }}" required class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Cause of Death</label>
                            <input type="text" name="cause_of_death" value="{{ old('cause_of_death') }}" placeholder="Cause of death" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Place of Burial</label>
                            <input type="text" name="burial_place" value="{{ old('burial_place', 'Municipal Cemetery of Alcala') }}" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- III. MINISTER & SACRAMENTS -->
                <div>
                    <h3 class="text-md font-bold text-gray-800 border-l-4 border-[#6c4b3e] pl-3 mb-5 uppercase tracking-wide">III. MINISTER & SACRAMENTS</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Name of Minister</label>
                            <input type="text" name="minister_name" value="{{ old('minister_name') }}" placeholder="Rev. Fr. Name of Priest" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Received Sacraments?</label>
                            <select name="sacraments_received" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 transition-all">
                                <option value="0" {{ old('sacraments_received') == '0' ? 'selected' : '' }}>Not able to receive Sacraments</option>
                                <option value="1" {{ old('sacraments_received') == '1' ? 'selected' : '' }}>Received Sacraments before death</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Remarks</label>
                            <textarea name="remarks" rows="3" class="text-sm w-full bg-white border border-gray-300 rounded px-3 py-2.5 text-gray-800 focus:outline-none focus:border-gray-500 resize-none transition-all" placeholder="Additional notes...">{{ old('remarks') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-200">
                    <button type="submit" class="w-full md:w-auto bg-[#242b35] hover:bg-slate-800 text-white text-xs font-bold tracking-[0.2em] uppercase px-12 py-3.5 rounded shadow-sm transition-all duration-200">
                        SAVE RECORD TO FUNERAL BOOK
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-500 hover:text-gray-700 underline tracking-wider font-medium transition-colors">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @else
            
            <div class="text-center my-4">
                <h2 class="text-2xl font-bold tracking-wider text-gray-800 uppercase">REGISTER NEW RECORD</h2>
                <p class="text-[11px] text-gray-400 tracking-widest uppercase mt-1">{{ request('category') }} — BOOK {{ request('book_number', '1') }}</p>
            </div>

            <form action="{{ route('records.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="category" value="{{ request('category') }}">
                <input type="hidden" name="book_number" value="{{ request('book_number') }}">
                <input type="hidden" name="page_number" value="1">
                <input type="hidden" name="line_number" value="1">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 tracking-wider mb-1.5">Reference Location</label>
                        <input type="text" name="reference_location" value="{{ old('reference_location') }}" class="text-sm border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:border-gray-500 font-semibold text-gray-700 transition-all" placeholder="e.g. BK-PG-LN" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 tracking-wider mb-1.5">Candidate Name</label>
                        <input type="text" name="candidate_name" value="{{ old('candidate_name') }}" class="text-sm border border-gray-300 rounded px-3 py-2 w-full focus:outline-none focus:border-gray-500 font-semibold text-gray-700 transition-all" placeholder="Full Name" required>
                    </div>
                </div>

                <div class="pt-6 flex flex-col items-center justify-center space-y-4 border-t border-gray-100">
                    <button type="submit" class="bg-black hover:bg-gray-900 text-white text-xs font-bold tracking-widest uppercase px-14 py-3 rounded shadow transition-all duration-200">
                        SAVE {{ strtoupper(request('category')) }} RECORD
                    </button>
                    <a href="{{ route('records.index', ['category' => request('category'), 'book_number' => request('book_number')]) }}" class="text-xs text-gray-400 hover:text-gray-600 underline tracking-wide font-medium">
                        Cancel Registration
                    </a>
                </div>
            </form>

        @endif

    </div>
</div>

<!-- ✅ BAGO: Flatpickr JS + initializer para sa Baptism date inputs (YYYY/MM/DD + calendar) -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.flatpickr) {
            flatpickr(".flatpickr-baptism-date", {
                dateFormat: "Y/m/d",
                allowInput: true,
                theme: "dark",
            });
        }
    });
</script>
@endsection