<x-app-layout>
    <!-- Normal Flowing Layout Container - Uses min-h-screen to let the page scroll naturally -->
    <div x-data="{
        open: false,
        editMode: false,
        maintenanceId: '',
        laptopId: '',
        maintenanceDate: '',
        issue: '',
        technician: '',
        cost: '',
        status: 'Pending',
        remark: ''
    }" class="min-h-screen p-4 bg-slate-50 flex flex-col antialiased font-sans text-[11px]">

        <!-- Minimalist Page Title Header Row -->
        <div class="bg-white border border-slate-200 rounded-lg p-3 mb-3 flex flex-row justify-between items-center shadow-2xs">
            <div>
                <h1 class="text-xs font-bold text-slate-800 tracking-tight">Maintenance Management</h1>
                <p class="text-[10px] text-slate-400 font-normal">Repair logs, hardware issue telemetry, and technician diagnostics</p>
            </div>
            <button
                @click="open = true; editMode = false; maintenanceId = ''; laptopId = ''; maintenanceDate = ''; issue = ''; technician = ''; cost = ''; status = 'Pending'; remark = '';"
                class="bg-slate-800 hover:bg-slate-700 text-white font-medium text-[11px] px-3 py-1.5 rounded border border-slate-900 shadow-2xs transition-all focus:outline-none cursor-pointer">
                + Report Issue
            </button>
        </div>

        <!-- Muted Telemetry Mini Metrics Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 mb-3">
            <div class="bg-white border border-slate-200 rounded-lg p-2.5 shadow-2xs">
                <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider">Total Records</p>
                <h3 class="text-sm font-bold text-slate-800 mt-0.5">{{ $maintenances->total() }}</h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-2.5 shadow-2xs">
                <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider">Pending Tasks</p>
                <h3 class="text-sm font-bold text-amber-600 mt-0.5">
                    {{ \App\Models\Maintenance::where('status','Pending')->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-2.5 shadow-2xs">
                <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider">Active Repairs</p>
                <h3 class="text-sm font-bold text-blue-600 mt-0.5">
                    {{ \App\Models\Maintenance::where('status','Repairing')->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-2.5 shadow-2xs">
                <p class="text-[9px] font-bold uppercase text-slate-400 tracking-wider">Completed Logs</p>
                <h3 class="text-sm font-bold text-emerald-600 mt-0.5">
                    {{ \App\Models\Maintenance::where('status','Completed')->count() }}
                </h3>
            </div>
        </div>

        <!-- Filter Search Row Ribbon -->
        <div class="bg-white border border-slate-200 rounded-lg p-2.5 mb-3 shadow-2xs">
            <form method="GET" class="grid grid-cols-2 md:flex md:items-center gap-2">
                <!-- Search Box -->
                <div class="relative rounded group col-span-2 md:flex-1 md:max-w-xs">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search laptop tag..."
                        class="w-full text-[11px] text-slate-800 placeholder:text-slate-400 border-slate-200 pl-7 pr-2 py-1.5 rounded border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                </div>

                <!-- Status Selector Dropdown -->
                <div class="col-span-1 md:w-40">
                    <select name="status" class="w-full text-[11px] text-slate-800 border-slate-200 px-2 py-1.5 rounded border focus:border-slate-400 focus:ring-0 transition-all bg-white cursor-pointer">
                        <option value="">All Statuses</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Repairing" {{ request('status') == 'Repairing' ? 'selected' : '' }}>Repairing</option>
                        <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <!-- CTAs -->
                <div class="col-span-1 flex items-center gap-1.5 ml-auto md:ml-0">
                    <button type="submit" class="flex-1 md:flex-none inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-white font-medium text-[11px] py-1.5 px-3 rounded shadow-2xs transition-all focus:outline-none cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('maintenances.index') }}" class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-medium py-1.5 px-2.5 rounded transition-all focus:outline-none">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table Master Wrapper Block -->
        <div class="bg-white border border-slate-200 rounded-lg shadow-2xs overflow-hidden mb-4">
            
            <!-- Horizontal-only scrolling wrapper to protect layout layout grids on phone displays -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">
                            <th class="px-3 py-2.5 border-r border-slate-200">Laptop / Asset ID</th>
                            <th class="px-3 py-2.5 border-r border-slate-200">Reported Issue</th>
                            <th class="px-3 py-2.5 border-r border-slate-200">Assigned Technician</th>
                            <th class="px-3 py-2.5 border-r border-slate-200">Repair Cost</th>
                            <th class="px-3 py-2.5 border-r border-slate-200">Status</th>
                            <th class="px-3 py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                        @forelse($maintenances as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-3 py-2 font-mono font-semibold text-slate-800">
                                {{ $item->laptop->tag_number ?? 'Unknown' }}
                                <span class="block text-[10px] text-slate-400 font-normal mt-0.5">{{ $item->maintenance_date }}</span>
                            </td>
                            <td class="px-3 py-2 text-slate-600 font-medium max-w-xs truncate">
                                {{ $item->issue }}
                            </td>
                            <td class="px-3 py-2 text-slate-500 font-medium">
                                {{ $item->technician ?? 'Unassigned' }}
                            </td>
                            <td class="px-3 py-2 font-semibold text-slate-700">
                                ${{ number_format($item->cost, 2) }}
                            </td>
                            <td class="px-3 py-2">
                                @php
                                    $textColors = match($item->status) {
                                        'Pending' => 'text-amber-600 font-semibold',
                                        'Repairing' => 'text-blue-600 font-semibold',
                                        'Completed' => 'text-emerald-600 font-semibold',
                                        default => 'text-slate-500'
                                    };
                                @endphp
                                <span class="text-[10px] tracking-wide {{ $textColors }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    <button @click="open = true; editMode = true; maintenanceId = '{{ $item->id }}'; laptopId = '{{ $item->laptop_id }}'; maintenanceDate = '{{ $item->maintenance_date }}'; issue = '{{ addslashes($item->issue) }}'; technician = '{{ addslashes($item->technician) }}'; cost = '{{ $item->cost }}'; status = '{{ $item->status }}'; remark = '{{ addslashes($item->remark ?? '') }}';"
                                        class="text-[10px] text-slate-700 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-2 py-0.5 rounded transition cursor-pointer">
                                        Edit
                                    </button>
                                    
                                    <form method="POST" action="{{ route('maintenances.destroy', $item->id) }}" class="inline-block" onsubmit="return confirm('Delete this maintenance record permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[10px] text-rose-600 hover:text-rose-900 bg-slate-50 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 px-2 py-0.5 rounded transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-400 italic">No diagnostic records matched criteria.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bottom Pagination Row Wrapper Context -->
            @if($maintenances->hasPages())
            <div class="px-3 py-2 border-t border-slate-200 bg-slate-50/50">
                {{ $maintenances->links() }}
            </div>
            @endif
        </div>

        <!-- Sliding Configuration Panel Drawer Overlay Context - Keep 'fixed' for app layout depth -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/30 backdrop-blur-2xs z-50" 
             style="display: none;">
            
            <div @click.away="open = false" 
                 x-show="open" 
                 x-transition:enter="transform transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                 class="absolute right-0 top-0 h-full w-full md:w-[340px] bg-white shadow-xl border-l border-slate-200 flex flex-col justify-between overflow-y-auto">

                <div>
                    <!-- Drawer Header Section -->
                    <div class="p-3 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                        <h2 class="font-bold text-xs text-slate-800 tracking-tight" x-text="editMode ? 'Update Maintenance Log' : 'Report Hardware Issue'"></h2>
                        <button @click="open = false" class="text-slate-400 hover:text-slate-600 p-1 rounded hover:bg-slate-200 flex items-center justify-center cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Interactive Config Form Element Context -->
                    <form :action="editMode ? '/maintenances/' + maintenanceId : '{{ route('maintenances.store') }}'" method="POST" class="p-3 space-y-3 text-[11px] font-medium text-slate-600">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Select Target Laptop</label>
                            <select name="laptop_id" x-model="laptopId" class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all bg-white outline-none cursor-pointer" required>
                                <option value="">-- Choose Hardware Asset --</option>
                                @foreach($laptops as $laptop)
                                <option value="{{ $laptop->id }}">{{ $laptop->tag_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Maintenance Date</label>
                            <input type="date" name="maintenance_date" x-model="maintenanceDate"
                                class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none" required>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Diagnostic Issue Description</label>
                            <input type="text" name="issue" x-model="issue" placeholder="e.g., Cracked Panel, Defective Battery"
                                class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none" required>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Assigned Engineer</label>
                                <input type="text" name="technician" x-model="technician" placeholder="Tech Name"
                                    class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Repair Cost (USD)</label>
                                <input type="number" step="0.01" name="cost" x-model="cost" placeholder="0.00"
                                    class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Workflow State</label>
                            <select name="status" x-model="status" class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all bg-white outline-none cursor-pointer">
                                <option>Pending</option>
                                <option>Repairing</option>
                                <option>Completed</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Engineer Remarks / Notes</label>
                            <textarea name="remark" x-model="remark" rows="2" placeholder="Add technical bench annotations..."
                                class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all font-normal outline-none"></textarea>
                        </div>

                        <div class="pt-1 flex gap-1.5">
                            <button type="button" @click="open = false"
                                class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium p-1.5 rounded transition-all cursor-pointer">Cancel</button>
                            <button type="submit"
                                class="flex-1 bg-slate-800 hover:bg-slate-700 text-white font-medium p-1.5 rounded shadow-2xs transition-all cursor-pointer"
                                x-text="editMode ? 'Update Log' : 'Commit Entry'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>