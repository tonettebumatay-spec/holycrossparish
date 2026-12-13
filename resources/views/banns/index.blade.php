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

            <!-- (Tinanggal ang Flash Message dito) -->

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
                                                    onclick='openBannModal(@json([
                                                        "groom_name" => $bann->groom_name,
                                                        "bride_name" => $bann->bride_name,
                                                        "wedding_date" => $bann->wedding_date ? $bann->wedding_date->format("M d, Y") : "N/A",
                                                        "banns_date" => $bann->banns_date ? $bann->banns_date->format("M d, Y") : "N/A",
                                                        "expires_at" => $bann->expires_at ? $bann->expires_at->format("M d, Y") : "N/A",
                                                        "publication_start" => $bann->publication_start ? \Carbon\Carbon::parse($bann->publication_start)->format("M d, Y") : "N/A",
                                                        "publication_end" => $bann->publication_end ? \Carbon\Carbon::parse($bann->publication_end)->format("M d, Y") : "N/A",
                                                        "status" => strtoupper($bann->status ?? "ACTIVE"),
                                                        "groom_dob" => $bann->groom_dob ?? "N/A",
                                                        "groom_pob" => $bann->groom_pob ?? "N/A",
                                                        "groom_father" => $bann->groom_father ?? "N/A",
                                                        "groom_mother" => $bann->groom_mother ?? "N/A",
                                                        "groom_address" => $bann->groom_address ?? "N/A",
                                                        "bride_dob" => $bann->bride_dob ?? "N/A",
                                                        "bride_pob" => $bann->bride_pob ?? "N/A",
                                                        "bride_father" => $bann->bride_father ?? "N/A",
                                                        "bride_mother" => $bann->bride_mother ?? "N/A",
                                                        "bride_address" => $bann->bride_address ?? "N/A",
                                                        "groom_picture" => $bann->groom_picture ? asset("storage/" . $bann->groom_picture) : null,
                                                        "bride_picture" => $bann->bride_picture ? asset("storage/" . $bann->bride_picture) : null,
                                                        "notes" => $bann->notes ?? "None",
                                                    ]))'
                                                    class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-[10px] font-black uppercase hover:bg-purple-200">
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

    <!-- VIEW BANNS MODAL -->
    <div id="bann-view-modal" style="display: none; z-index: 99999;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[88vh] overflow-y-auto p-6">
            <div class="flex justify-between items-center border-b pb-4 mb-5">
                <h2 class="text-xl font-black text-gray-800 uppercase">💍 Marriage Bann Details</h2>
                <button type="button" onclick="closeBannModal()" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-[10px] font-black uppercase text-gray-400 mb-2">Groom Information</p>
                    <div id="modal-groom-pic-wrap" class="mb-3 hidden">
                        <img id="modal-groom-pic" src="" alt="Groom" class="w-24 h-24 object-cover rounded-xl border">
                    </div>
                    <p class="text-sm"><span class="font-semibold">Name:</span> <span id="modal-groom-name"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Birth Date:</span> <span id="modal-groom-dob"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Birth Place:</span> <span id="modal-groom-pob"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Father:</span> <span id="modal-groom-father"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Mother:</span> <span id="modal-groom-mother"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Address:</span> <span id="modal-groom-address"></span></p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-[10px] font-black uppercase text-gray-400 mb-2">Bride Information</p>
                    <div id="modal-bride-pic-wrap" class="mb-3 hidden">
                        <img id="modal-bride-pic" src="" alt="Bride" class="w-24 h-24 object-cover rounded-xl border">
                    </div>
                    <p class="text-sm"><span class="font-semibold">Name:</span> <span id="modal-bride-name"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Birth Date:</span> <span id="modal-bride-dob"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Birth Place:</span> <span id="modal-bride-pob"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Father:</span> <span id="modal-bride-father"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Mother:</span> <span id="modal-bride-mother"></span></p>
                    <p class="text-sm mt-1"><span class="font-semibold">Address:</span> <span id="modal-bride-address"></span></p>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl space-y-1.5 text-sm">
                <p><span class="font-semibold">Wedding Date:</span> <span id="modal-wedding-date"></span></p>
                <p><span class="font-semibold">Banns Date:</span> <span id="modal-banns-date"></span></p>
                <p><span class="font-semibold">Expires At:</span> <span id="modal-expires-at"></span></p>
                <p><span class="font-semibold">Publication Window:</span> <span id="modal-pub-window"></span></p>
                <p><span class="font-semibold">Status:</span> <span id="modal-status" class="font-bold"></span></p>
                <p><span class="font-semibold">Notes:</span> <span id="modal-notes"></span></p>
            </div>

            <div class="mt-6 text-right">
                <button type="button" onclick="closeBannModal()" class="px-6 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-full text-xs font-black uppercase">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function openBannModal(data) {
            document.getElementById('modal-groom-name').textContent = data.groom_name || 'N/A';
            document.getElementById('modal-groom-dob').textContent = data.groom_dob || 'N/A';
            document.getElementById('modal-groom-pob').textContent = data.groom_pob || 'N/A';
            document.getElementById('modal-groom-father').textContent = data.groom_father || 'N/A';
            document.getElementById('modal-groom-mother').textContent = data.groom_mother || 'N/A';
            document.getElementById('modal-groom-address').textContent = data.groom_address || 'N/A';

            document.getElementById('modal-bride-name').textContent = data.bride_name || 'N/A';
            document.getElementById('modal-bride-dob').textContent = data.bride_dob || 'N/A';
            document.getElementById('modal-bride-pob').textContent = data.bride_pob || 'N/A';
            document.getElementById('modal-bride-father').textContent = data.bride_father || 'N/A';
            document.getElementById('modal-bride-mother').textContent = data.bride_mother || 'N/A';
            document.getElementById('modal-bride-address').textContent = data.bride_address || 'N/A';

            const groomPicWrap = document.getElementById('modal-groom-pic-wrap');
            const groomPic = document.getElementById('modal-groom-pic');
            if (data.groom_picture) {
                groomPic.src = data.groom_picture;
                groomPicWrap.classList.remove('hidden');
            } else {
                groomPic.src = '';
                groomPicWrap.classList.add('hidden');
            }

            const bridePicWrap = document.getElementById('modal-bride-pic-wrap');
            const bridePic = document.getElementById('modal-bride-pic');
            if (data.bride_picture) {
                bridePic.src = data.bride_picture;
                bridePicWrap.classList.remove('hidden');
            } else {
                bridePic.src = '';
                bridePicWrap.classList.add('hidden');
            }

            document.getElementById('modal-wedding-date').textContent = data.wedding_date || 'N/A';
            document.getElementById('modal-banns-date').textContent = data.banns_date || 'N/A';
            document.getElementById('modal-expires-at').textContent = data.expires_at || 'N/A';
            document.getElementById('modal-pub-window').textContent = `${data.publication_start || 'N/A'} - ${data.publication_end || 'N/A'}`;
            document.getElementById('modal-status').textContent = data.status || 'N/A';
            document.getElementById('modal-notes').textContent = data.notes || 'None';

            document.getElementById('bann-view-modal').style.display = 'flex';
        }

        function closeBannModal() {
            document.getElementById('bann-view-modal').style.display = 'none';
        }
    </script>
</x-app-layout>