<x-app-layout>
    <div class="py-12 bg-white min-h-screen font-sans">
        <div class="max-w-[1600px] mx-auto px-10">
            
            <div class="flex justify-between items-center mb-10">
                <a href="{{ route('records.index', ['category' => 'baptism']) }}" 
                   class="border border-gray-400 rounded-md px-6 py-2 text-xs font-bold text-gray-700 hover:bg-gray-100 transition uppercase tracking-widest shadow-sm">
                    ← BACK TO VOLUMES
                </a>

                <a href="{{ route('records.create', ['category' => 'baptism', 'book_number' => $bookNumber]) }}" 
                   class="bg-[#1a202c] text-white px-8 py-3 rounded-full font-black text-xs tracking-[0.2em] hover:bg-black transition shadow-lg uppercase">
                    ADD NEW RECORD +
                </a>
            </div>

            <div class="text-center mb-10">
                <h2 class="text-7xl font-black text-[#1a202c] tracking-[0.15em] uppercase italic leading-none">HOLY CROSS ARCHIVES</h2>
                <p class="text-sm font-bold text-gray-500 uppercase tracking-[0.4em] mt-4">BAPTISM — BOOK {{ $bookNumber }}</p>
            </div>

            <!-- Client-Side Page Navigation (Option X) -->
            <div class="flex justify-center items-center gap-4 mb-6">
                <button type="button" id="prev-page"
                        class="border border-gray-400 rounded-full px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-gray-100 transition disabled:opacity-30 disabled:cursor-not-allowed">
                    ← Prev
                </button>
                <span id="page-indicator" class="text-xs font-bold uppercase text-gray-500 tracking-widest">Page 1 / 200</span>
                <button type="button" id="next-page"
                        class="border border-gray-400 rounded-full px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-gray-100 transition disabled:opacity-30 disabled:cursor-not-allowed">
                    Next →
                </button>
            </div>

            <div class="flex justify-center mb-4">
                <div class="relative flex items-center gap-3">
                    <input type="text" id="record-search" placeholder="Search baptism records by name or BK/PG/LN..."
                           class="w-96 border border-gray-300 rounded-full pl-5 pr-5 py-2.5 text-sm italic focus:outline-none focus:border-[#4d290a] transition-all shadow-sm">
                </div>
            </div>

            <div class="border border-gray-200 rounded-md overflow-hidden bg-white shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr class="text-[10px] font-black text-gray-500 uppercase tracking-tighter">
                            <th class="px-6 py-4">BK/PG/LN</th>
                            <th class="px-6 py-4">Candidate & Legitimacy</th>
                            <th class="px-6 py-4">Birth Details</th>
                            <th class="px-6 py-4">Parents</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="record-tbody">
                        @forelse($records as $record)
                            <tr class="hover:bg-gray-50 transition italic record-row"
                                data-search="{{ strtolower(trim(($record->first_name ?? '') . ' ' . ($record->middle_name ?? '') . ' ' . ($record->last_name ?? '') . ' ' . ($record->book_number ?? '') . '/' . ($record->page_number ?? '') . '/' . ($record->line_number ?? ''))) }}"
                                data-page="{{ $record->page_number ?? 1 }}">
                                <td class="px-6 py-4 text-xs font-bold text-gray-700">
                                    {{ $record->book_number }}/{{ $record->page_number }}/{{ $record->line_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-black text-gray-900 uppercase">
                                        {{ $record->first_name }}
                                        @if($record->middle_name) {{ $record->middle_name }} @endif
                                        {{ $record->last_name }}
                                    </div>
                                    <div class="text-[10px] font-bold text-blue-600 uppercase">{{ $record->legitimacy }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $record->birth_date ? \Carbon\Carbon::parse($record->birth_date)->format('M d, Y') : 'N/A' }}<br>
                                    <span class="text-[10px] text-gray-400">{{ $record->birth_place }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    F: {{ $record->father_name }}<br>
                                    M: {{ $record->mother_maiden_name ?? $record->mother_name }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-4">
                                        <a href="{{ route('records.baptism.show', $record->id) }}" 
                                           class="text-[#3E2723] hover:text-black font-black text-xs uppercase tracking-wider transition">
                                            VIEW
                                        </a>

                                        <a href="{{ route('records.edit', ['category' => 'baptism', 'id' => $record->id, 'book_number' => $bookNumber]) }}" 
                                           class="text-blue-600 hover:text-blue-800 font-black text-xs uppercase tracking-wider transition">
                                            EDIT
                                        </a>

                                        <form action="{{ route('records.destroy', $record->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this record?');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="category" value="baptism">
                                            <input type="hidden" name="book_number" value="{{ $bookNumber }}">
                                            <button type="submit" class="text-[#B71C1C] hover:text-red-600 font-black text-xs uppercase tracking-wider transition">
                                                DELETE
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="record-row">
                                <td colspan="5" class="py-32 text-center text-gray-400 italic font-medium uppercase text-sm">
                                    No records found in this book.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('record-search');
            const tbody = document.getElementById('record-tbody');
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            const pageIndicator = document.getElementById('page-indicator');
            if (!searchInput || !tbody) return;

            const LINES_PER_PAGE = 10;
            const TOTAL_PAGES = 200;
            let currentPage = 1;
            let savedPage = 1;
            let searchTerm = '';

            function getRows() {
                return Array.from(tbody.querySelectorAll('tr.record-row')).filter(row => !row.querySelector('td[colspan]'));
            }

            function render() {
                const rows = getRows();
                const term = searchTerm.toLowerCase().trim();

                const filtered = rows.filter(row => {
                    if (term === '') return true;
                    const searchable = (row.getAttribute('data-search') || '').toLowerCase();
                    return searchable.includes(term);
                });

                if (term !== '') {
                    rows.forEach(row => row.style.display = 'none');
                    filtered.forEach(row => row.style.display = '');
                    pageIndicator.textContent = `SEARCH RESULTS: ${filtered.length}`;
                    prevBtn.disabled = true;
                    nextBtn.disabled = true;
                    return;
                }

                currentPage = savedPage;

                const start = (currentPage - 1) * LINES_PER_PAGE;
                const end = start + LINES_PER_PAGE;

                rows.forEach((row, index) => {
                    row.style.display = (index >= start && index < end) ? '' : 'none';
                });

                pageIndicator.textContent = `Page ${currentPage} / ${TOTAL_PAGES}`;
                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= TOTAL_PAGES;
            }

            searchInput.addEventListener('input', function () {
                const newTerm = this.value;
                if (searchTerm === '' && newTerm !== '') {
                    savedPage = currentPage;
                }
                if (newTerm === '') {
                    currentPage = savedPage;
                }
                searchTerm = newTerm;
                render();
            });

            prevBtn.addEventListener('click', function () {
                if (searchTerm === '' && currentPage > 1) {
                    currentPage--;
                    savedPage = currentPage;
                    render();
                }
            });

            nextBtn.addEventListener('click', function () {
                if (searchTerm === '' && currentPage < TOTAL_PAGES) {
                    currentPage++;
                    savedPage = currentPage;
                    render();
                }
            });

            render();
        });
    </script>
</x-app-layout>