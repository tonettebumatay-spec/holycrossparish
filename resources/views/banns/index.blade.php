<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2 bg-white border border-gray-300 rounded-full text-sm font-semibold text-gray-700 hover:bg-gray-50 transition shadow-sm">
                    ← Back to Dashboard
                </a>
                <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">
                    💍 Marriage Banns
                </h1>
                <a href="{{ route('banns.create') }}" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-full text-xs font-black uppercase tracking-widest">
                    + Add Banns
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total</p>
                    <p class="text-2xl font-black text-gray-800">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-[10px] font-black uppercase tracking-widest text-green-500">Active</p>
                    <p class="text-2xl font-black text-green-600">{{ $stats['active'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-[10px] font-black uppercase tracking-widest text-amber-500">Expired</p>
                    <p class="text-2xl font-black text-amber-600">{{ $stats['expired'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-[10px] font-black uppercase tracking-widest text-blue-500">Completed</p>
                    <p class="text-2xl font-black text-blue-600">{{ $stats['completed'] }}</p>
                </div>
            </div>

            <!-- Filter -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
                <form method="GET" action="{{ route('banns.index') }}" class="flex gap-3 items-center">
                    <select name="status" class="border-2 border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-purple-500">
                        <option value="">All Status</option>
                        <option value="active" {{ $statusFilter == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ $statusFilter == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="completed" {{ $statusFilter == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-full text-xs font-black uppercase">
                        Filter
                    </button>
                    <a href="{{ route('banns.index') }}" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-full text-xs font-black uppercase">
                        Reset
                    </a>
                </form>
            </div>

            <!-- Banns Table -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-500 border-b">
                            <tr>
                                <th class="px-6 py-4">#</th>
                                <th class="px-6 py-4">Groom</th>
                                <th class="px-6 py-4">Bride</th>
                                <th class="px-6 py-4">Wedding Date</th>
                                <th class="px-6 py-4">Banns Date</th>
                                <th class="px-6 py-4">Expires</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($banns as $index => $bann)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $bann->groom_name }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $bann->bride_name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $bann->wedding_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $bann->banns_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $bann->expires_at ? $bann->expires_at->format('M d, Y') : 'N/A' }}</td>
                                    <td class="px-6 py-4">
                                        @if($bann->status === 'active')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase">Active</span>
                                        @elseif($bann->status === 'expired')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase">Expired</span>
                                        @else
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase">Completed</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex gap-2">
                                            <button type="button"
                                                    onclick="openBannView({{ $bann->id }})"
                                                    class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-[10px] font-black uppercase hover:bg-green-200">
                                                View
                                            </button>

                                            <a href="{{ route('banns.edit', $bann->id) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-[10px] font-black uppercase hover:bg-blue-200">
                                                Edit
                                            </a>
                                            <form action="{{ route('banns.destroy', $bann->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this bann?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-[10px] font-black uppercase hover:bg-red-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-14 text-center">
                                        <p class="text-gray-400 italic">No marriage banns yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= VIEW BANNS MODAL ================= -->
    <div id="viewBannModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[92vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4 border-b pb-3">
                    <h2 class="text-2xl font-black text-[#4A3728] uppercase tracking-tight">Marriage Banns Details</h2>
                    <button type="button" onclick="closeBannView()" class="text-gray-400 hover:text-gray-700 text-3xl leading-none">&times;</button>
                </div>

                <div id="viewBannContent" class="space-y-6 text-sm"></div>

                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="closeBannView()"
                            class="px-6 py-2.5 bg-[#4A3728] text-white rounded-full text-xs font-black uppercase tracking-widest hover:bg-[#3a2a1e]">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const bannsData = @json($banns);

        function calcAge(dob) {
            if (!dob) return '-';
            const birth = new Date(dob);
            if (isNaN(birth.getTime())) return '-';
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const m = today.getMonth() - birth.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
            return age >= 0 ? age + ' yrs old' : '-';
        }

        function formatDate(d) {
            if (!d) return '-';
            const date = new Date(d);
            if (isNaN(date.getTime())) return d;
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return '-';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function openBannView(id) {
            const bann = bannsData.find(b => b.id === id);
            if (!bann) return;

            const content = document.getElementById('viewBannContent');

            const groomPic = bann.groom_picture
                ? `<img src="/storage/${bann.groom_picture}" class="w-28 h-28 object-cover rounded-xl border shadow-sm" alt="Groom">`
                : `<div class="w-28 h-28 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 text-xs border">No Photo</div>`;

            const bridePic = bann.bride_picture
                ? `<img src="/storage/${bann.bride_picture}" class="w-28 h-28 object-cover rounded-xl border shadow-sm" alt="Bride">`
                : `<div class="w-28 h-28 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 text-xs border">No Photo</div>`;

            content.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- GROOM -->
                    <div class="border rounded-2xl p-5 bg-[#FDFBF7]">
                        <div class="flex items-center gap-4 mb-4">
                            ${groomPic}
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-amber-600">Groom</p>
                                <h3 class="text-lg font-black text-[#4A3728]">${escapeHtml(bann.groom_name)}</h3>
                                <p class="text-xs text-gray-500">${calcAge(bann.groom_dob)}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-gray-700">
                            <p><span class="font-bold">Date of Birth:</span> ${formatDate(bann.groom_dob)}</p>
                            <p><span class="font-bold">Place of Birth:</span> ${escapeHtml(bann.groom_pob)}</p>
                            <p><span class="font-bold">Residence:</span> ${escapeHtml(bann.groom_address)}</p>
                            <p><span class="font-bold">Father:</span> ${escapeHtml(bann.groom_father)}</p>
                            <p><span class="font-bold">Mother:</span> ${escapeHtml(bann.groom_mother)}</p>
                        </div>
                    </div>

                    <!-- BRIDE -->
                    <div class="border rounded-2xl p-5 bg-[#FDFBF7]">
                        <div class="flex items-center gap-4 mb-4">
                            ${bridePic}
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-amber-600">Bride</p>
                                <h3 class="text-lg font-black text-[#4A3728]">${escapeHtml(bann.bride_name)}</h3>
                                <p class="text-xs text-gray-500">${calcAge(bann.bride_dob)}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-gray-700">
                            <p><span class="font-bold">Date of Birth:</span> ${formatDate(bann.bride_dob)}</p>
                            <p><span class="font-bold">Place of Birth:</span> ${escapeHtml(bann.bride_pob)}</p>
                            <p><span class="font-bold">Residence:</span> ${escapeHtml(bann.bride_address)}</p>
                            <p><span class="font-bold">Father:</span> ${escapeHtml(bann.bride_father)}</p>
                            <p><span class="font-bold">Mother:</span> ${escapeHtml(bann.bride_mother)}</p>
                        </div>
                    </div>
                </div>

                <!-- DATES & STATUS -->
                <div class="border rounded-2xl p-5 bg-[#F4F1EA]">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-gray-700">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Wedding Date</p>
                            <p class="font-bold">${formatDate(bann.wedding_date)}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Banns Date</p>
                            <p class="font-bold">${formatDate(bann.banns_date)}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Publication</p>
                            <p class="font-bold">${formatDate(bann.publication_start)} - ${formatDate(bann.publication_end)}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-500">Expires</p>
                            <p class="font-bold">${formatDate(bann.expires_at)}</p>
                        </div>
                    </div>
                </div>

                ${bann.notes ? `
                <div class="border rounded-2xl p-5 bg-white">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-2">Notes / Remarks</p>
                    <p class="text-gray-700 whitespace-pre-line">${escapeHtml(bann.notes)}</p>
                </div>` : ''}
            `;

            const modal = document.getElementById('viewBannModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBannView() {
            const modal = document.getElementById('viewBannModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close on backdrop click
        document.getElementById('viewBannModal').addEventListener('click', function (e) {
            if (e.target === this) closeBannView();
        });
    </script>
</x-app-layout>