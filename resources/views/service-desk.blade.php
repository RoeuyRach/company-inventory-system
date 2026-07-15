<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Enterprise IT Service Desk</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(24, 24, 27, 0.75); backdrop-filter: blur(12px); border: 1px solid rgba(63, 63, 70, 0.4); }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 left-1/4 w-96 h-96 bg-violet-600/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div id="toast-container" class="fixed top-6 right-6 z-[100] flex flex-col gap-3 w-full max-w-sm"></div>

    <nav class="sticky top-0 z-40 w-full border-b border-zinc-800/80 bg-zinc-950/80 backdrop-blur-md px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 bg-gradient-to-tr from-violet-600 to-indigo-500 rounded-xl flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 21l8.982-8.982m-9 9 1.5-1.5m-1.5 1.5H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10m4-3h1.25A2.25 2.25 0 0 1 17.5 5.25V9m-4-6H9m4 0v5c0 .552.448 1 1 1h5m-1 9.25a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                </div>
                <div>
                    <span class="text-xs font-semibold tracking-widest text-violet-400 uppercase">Siem Reap CTEP</span>
                    <h1 class="text-lg font-extrabold tracking-tight">IT SERVICE DESK</h1>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ url('/') }}" class="text-sm font-semibold text-zinc-400 hover:text-white">Portal Home</a>
                <span class="h-5 w-[1px] bg-zinc-800"></span>
                <span class="text-sm font-semibold text-zinc-300">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8 relative z-10">
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight">Support Hub</h2>
                <p class="text-sm text-zinc-400">Instantly request assets, upload photos of hardware issues, and monitor statuses.</p>
            </div>
            <button onclick="openRequestModal('General Ticket')" class="px-5 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white text-sm font-bold rounded-xl shadow-[0_4px_20px_rgba(124,58,237,0.3)] transition">
                + New Ticket
            </button>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
            <div onclick="openRequestModal('Laptop Booking')" class="p-5 bg-zinc-900/50 hover:bg-zinc-900 border border-zinc-800 hover:border-violet-500/50 rounded-2xl cursor-pointer transition">
                <h4 class="font-bold text-sm text-violet-400">Request Laptop 💻</h4>
            </div>
            <div onclick="openRequestModal('Chair Request')" class="p-5 bg-zinc-900/50 hover:bg-zinc-900 border border-zinc-800 hover:border-emerald-500/50 rounded-2xl cursor-pointer transition">
                <h4 class="font-bold text-sm text-emerald-400">Ergonomic Chair 🪑</h4>
            </div>
            <div onclick="openRequestModal('Whiteboard Request')" class="p-5 bg-zinc-900/50 hover:bg-zinc-900 border border-zinc-800 hover:border-amber-500/50 rounded-2xl cursor-pointer transition">
                <h4 class="font-bold text-sm text-amber-400">Whiteboard 📋</h4>
            </div>
            <div onclick="openRequestModal('Book Request')" class="p-5 bg-zinc-900/50 hover:bg-zinc-900 border border-zinc-800 hover:border-blue-500/50 rounded-2xl cursor-pointer transition">
                <h4 class="font-bold text-sm text-blue-400">Curriculum Books 📚</h4>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-zinc-900/30 border border-zinc-800 p-6 rounded-2xl">
                <div class="text-xs text-red-400 font-bold uppercase">Open Tickets</div>
                <div class="text-4xl font-black mt-1">{{ $metrics['open'] }}</div>
            </div>
            <div class="bg-zinc-900/30 border border-zinc-800 p-6 rounded-2xl">
                <div class="text-xs text-amber-400 font-bold uppercase">In Progress</div>
                <div class="text-4xl font-black mt-1">{{ $metrics['pending'] }}</div>
            </div>
            <div class="bg-zinc-900/30 border border-zinc-800 p-6 rounded-2xl">
                <div class="text-xs text-emerald-400 font-bold uppercase">Solved</div>
                <div class="text-4xl font-black mt-1">{{ $metrics['solved'] }}</div>
            </div>
        </div>

        <div class="bg-zinc-900/40 border border-zinc-800 rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-zinc-800 flex justify-between items-center">
                <h3 class="font-extrabold text-base">Active Queue</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-950/60 text-[11px] font-bold text-zinc-400 uppercase border-b border-zinc-800">
                            <th class="px-6 py-4">Ticket</th>
                            <th class="px-6 py-4">Title / User</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Priority</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Image Attachment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/50 text-sm">
                        @forelse($tickets as $ticket)
                        <tr class="hover:bg-zinc-900/30">
                            <td class="px-6 py-4 font-bold text-violet-400">{{ $ticket->ticket_number }}</td>
                            <td class="px-6 py-4">
                                <div class="font-semibold">{{ $ticket->title }}</div>
                                <div class="text-xs text-zinc-500">By {{ $ticket->user->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">{{ $ticket->category }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ticket->priority === 'High' ? 'bg-red-500/10 text-red-400' : 'bg-zinc-800 text-zinc-400' }}">
                                    {{ $ticket->priority }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if(Auth::user()->role === 'admin' || Auth::user()->is_admin)
                                    <select onchange="updateTicketStatus({{ $ticket->id }}, this.value)" class="bg-zinc-950 border border-zinc-800 rounded px-2 py-1 text-xs text-zinc-300">
                                        <option value="Open" {{ $ticket->status === 'Open' ? 'selected' : '' }}>Open</option>
                                        <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="Closed" {{ $ticket->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                @else
                                    <span class="text-xs font-semibold">{{ $ticket->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($ticket->image_path)
                                    <button onclick="viewImageModal('{{ asset('storage/' . $ticket->image_path) }}')" class="text-xs text-violet-400 hover:underline flex items-center gap-1">
                                        🖼️ View Photo
                                    </button>
                                @else
                                    <span class="text-xs text-zinc-650">No photo</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-zinc-500">No active tickets found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="requestModal" class="hidden fixed inset-0 bg-zinc-950/80 backdrop-blur-md flex items-center justify-center p-4 z-50">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl w-full max-w-lg p-8 shadow-2xl relative">
            <button onclick="closeRequestModal()" class="absolute top-4 right-4 text-zinc-400 hover:text-white text-2xl">&times;</button>
            <h3 class="text-xl font-extrabold mb-6" id="modal-title">New Request</h3>
            
            <form action="{{ route('service-desk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" id="form-category" name="category" value="">
                <div>
                    <label class="block text-xs font-bold text-zinc-400 mb-1">Title</label>
                    <input type="text" name="title" class="w-full px-4 py-2.5 bg-zinc-950 border border-zinc-800 rounded-xl text-sm" placeholder="Summarize the issue" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 mb-1">Priority</label>
                        <select name="priority" class="w-full px-4 py-2.5 bg-zinc-950 border border-zinc-800 rounded-xl text-sm">
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 mb-1">Asset Tag</label>
                        <input type="text" name="asset_tag" class="w-full px-4 py-2.5 bg-zinc-950 border border-zinc-800 rounded-xl text-sm" placeholder="e.g. LAP-102">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-400 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-zinc-950 border border-zinc-800 rounded-xl text-sm" placeholder="Enter explanation details..." required></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-400 mb-1">Upload Photo (Proof of issue)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-zinc-400">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                    <button type="button" onclick="closeRequestModal()" class="px-4 py-2 bg-zinc-950 border border-zinc-800 rounded-xl text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white rounded-xl text-xs font-bold">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <div id="imageModal" class="hidden fixed inset-0 bg-zinc-950/90 backdrop-blur-md flex items-center justify-center p-4 z-50" onclick="closeImageModal()">
        <div class="relative max-w-3xl max-h-full" onclick="event.stopPropagation()">
            <button onclick="closeImageModal()" class="absolute -top-10 right-0 text-white text-3xl font-bold">&times;</button>
            <img id="modal-img" class="max-w-full max-h-[80vh] rounded-xl object-contain border border-zinc-800" src="" alt="Ticket Attachment">
        </div>
    </div>

    <script>
        function openRequestModal(category) {
            document.getElementById('modal-title').innerText = `Submit: ${category}`;
            document.getElementById('form-category').value = category;
            document.getElementById('requestModal').classList.remove('hidden');
        }
        function closeRequestModal() {
            document.getElementById('requestModal').classList.add('hidden');
        }
        function viewImageModal(src) {
            document.getElementById('modal-img').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Live status updates from select dropdowns using AJAX (CSRF Protected)
        function updateTicketStatus(id, value) {
            fetch(`/service-desk/ticket/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: value })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showToast(data.message);
                }
            });
        }

        function showToast(msg) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = "glass-panel bg-gradient-to-tr from-violet-600 to-indigo-500 border-violet-500/30 text-white px-5 py-4 rounded-xl text-xs shadow-xl";
            toast.innerHTML = `<strong>Update:</strong> ${msg}`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        }
    </script>
</body>
</html>