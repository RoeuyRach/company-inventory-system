<x-app-layout>
    <div x-data="{ open: false, isEdit: false, isView: false, actionUrl: '', tagNumber: '', brand: '', model: '', condition: 'A', centerId: '', rlc: '', status: 'Storage - CTEP', remark: '' }"
        class="p-3 bg-slate-50 min-h-screen antialiased font-sans text-[11px]">

        <div class="bg-white border border-slate-200 rounded-lg p-3 mb-3 flex flex-row justify-between items-center shadow-2xs">
            <div>
                <h2 class="font-bold text-sm text-slate-800 tracking-tight"
                    x-text="isView ? 'Asset Profile Telemetry' : (isEdit ? 'Update Asset' : 'Register Laptop')">
                </h2>
                <p class="text-[10px] text-slate-400 font-normal">Asset deployment pools and inventory logs</p>
            </div>
            <div class="flex items-center gap-2">
                <button @click="isEdit = false; isView = false; actionUrl = '{{ route('laptops.store') }}'; tagNumber = ''; brand = ''; model = ''; condition = 'A'; centerId = ''; rlc = ''; status = 'Storage - CTEP'; remark = ''; open = true;"
                    class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-[11px] px-3 py-1.5 rounded border border-emerald-700 shadow-2xs transition-all duration-150 gap-1 focus:outline-none cursor-pointer">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Laptop
                </button>
                <a href="{{ route('import.laptops.show') }}"
                    class="inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-white font-medium text-[11px] px-3 py-1.5 rounded border border-slate-900 shadow-2xs transition-all duration-150 gap-1 focus:outline-none">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Import CSV
                </a>
            </div>
        </div>

        <!-- FILTER SEARCH BAR -->
        <div class="bg-white border border-slate-200 rounded-lg p-2.5 mb-3 shadow-2xs">
            <form method="GET" action="{{ route('laptops.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-2">
                <div class="relative rounded group">
                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search Tag ID, Brand..."
                        class="w-full text-[11px] text-slate-800 placeholder:text-slate-400 border-slate-200 pl-6 pr-2 py-1 rounded border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                </div>

                <div class="relative rounded group">
                    <select name="center_id"
                        class="w-full text-[11px] text-slate-800 border-slate-200 px-2 py-1 rounded border focus:border-slate-400 focus:ring-0 transition-all bg-white cursor-pointer outline-none">
                        <option value="">-- All Centers --</option>
                        @foreach($centers as $center)
                        <option value="{{ $center->id }}" {{ request('center_id') == $center->id ? 'selected' : '' }}>
                            {{ $center->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- STANDARDIZED STATUS FILTER (Handles Repair Queries) -->
                <div class="relative rounded group">
                    <select name="status"
                        class="w-full text-[11px] text-slate-800 border-slate-200 px-2 py-1 rounded border focus:border-slate-400 focus:ring-0 transition-all bg-white cursor-pointer outline-none">
                        <option value="">-- All Statuses --</option>
                        <option value="Repair" {{ request('status') == 'Repair' ? 'selected' : '' }}>REPAIR</option>
                        @foreach($statuses as $stat)
                            @if(strtolower($stat) !== 'repair' && strtolower($stat) !== 'under repair')
                            <option value="{{ $stat }}" {{ request('status') == $stat ? 'selected' : '' }}>
                                {{ strtoupper(str_replace('_', ' ', $stat)) }}
                            </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- CLEANED RLC FILTER (Excludes anomalous Repair parameters) -->
                <div class="relative rounded group">
                    <select name="rlc"
                        class="w-full text-[11px] text-slate-800 border-slate-200 px-2 py-1 rounded border focus:border-slate-400 focus:ring-0 transition-all bg-white cursor-pointer outline-none">
                        <option value="">-- All RLC Division Pools --</option>
                        @foreach($rlcs as $teacher)
                            @if(strtolower($teacher) !== 'repair' && strtolower($teacher) !== 'under repair')
                            <option value="{{ $teacher }}" {{ request('rlc') == $teacher ? 'selected' : '' }}>
                                {{ $teacher }}
                            </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-1.5">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-white font-medium text-[11px] py-1 px-2.5 rounded shadow-2xs transition-all focus:outline-none cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('laptops.index') }}"
                        class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-medium py-1 px-2.5 rounded transition-all focus:outline-none text-center flex-1">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- DATATABLE INTERFACE -->
        <div class="bg-white border border-slate-200 rounded-lg shadow-2xs overflow-hidden">
            <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-200">
                        <tr class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">Asset ID / Tag</th>
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">Brand / Model</th>
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">Condition</th>
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">Location</th>
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">RLC</th>
                            <th class="px-3 py-2 border-r border-slate-200 bg-slate-50">Status</th>
                            <th class="px-3 py-2 text-right bg-slate-50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px] text-slate-600">
                        @forelse($laptops as $laptop)
                        <tr class="hover:bg-slate-50/60 transition-colors group">
                            <td class="px-3 py-1.5 font-mono font-semibold text-slate-800">
                                {{ $laptop->tag_number ?? $laptop->asset_tag }}
                            </td>
                            <td class="px-3 py-1.5 text-slate-600">
                                <span class="font-medium text-slate-800">{{ $laptop->brand }}</span>
                                <span class="text-[10px] text-slate-400 ml-1">({{ $laptop->model ?? 'Standard' }})</span>
                            </td>
                            <td class="px-3 py-1.5">
                                <span class="px-1.5 py-0.5 rounded font-mono font-bold bg-slate-100 text-slate-700 text-[10px]">
                                    Grade {{ $laptop->condition ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-3 py-1.5 text-slate-600">
                                @if($laptop->center)
                                <span>{{ $laptop->center->name }}</span>
                                @else
                                <span class="text-slate-400 italic">Warehouse</span>
                                @endif
                            </td>
                            <td class="px-3 py-1.5 text-slate-600 font-medium">
                                {{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? 'N/A' : ($laptop->rlc ?? 'N/A') }}
                            </td>
                            <td class="px-3 py-1.5">
                                @php
                                $normalizedStatus = strtolower($laptop->status);
                                // Intercept structural fallback anomaly from the legacy RLC column
                                if (in_array(strtolower($laptop->rlc), ['repair', 'under repair'])) {
                                    $normalizedStatus = 'repair';
                                }
                                
                                $textColors = 'text-slate-600';
                                if (str_contains($normalizedStatus, 'broken')) $textColors = 'text-rose-600 font-semibold';
                                elseif (str_contains($normalizedStatus, 'repair')) $textColors = 'text-amber-600 font-semibold';
                                elseif (\Illuminate\Support\Str::contains($normalizedStatus, ['stock', 'use', 'working', 'ctep'])) $textColors = 'text-emerald-600 font-semibold';
                                @endphp
                                <span class="text-[10px] tracking-wide {{ $textColors }}">
                                    {{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? 'REPAIR' : strtoupper(str_replace('_', ' ', $laptop->status)) }}
                                </span>
                            </td>
                            <td class="px-3 py-1.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        @click="isEdit = false; isView = true; actionUrl = ''; tagNumber = '{{ addslashes($laptop->tag_number) }}'; brand = '{{ addslashes($laptop->brand) }}'; model = '{{ addslashes($laptop->model ?? 'Standard') }}'; condition = '{{ $laptop->condition ?? 'A' }}'; centerId = '{{ $laptop->center_id ?? '' }}'; rlc = '{{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? '' : addslashes($laptop->rlc ?? '') }}'; status = '{{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? 'Repair' : $laptop->status }}'; remark = '{{ addslashes($laptop->remark ?? '') }}'; open = true;"
                                        class="text-bold text-slate-500 hover:text-slate-800 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-2 py-0.5 rounded transition-all cursor-pointer">
                                        View
                                    </button>
                                    <button
                                        @click="isEdit = true; isView = false; actionUrl = '{{ route('laptops.update', $laptop->id) }}'; tagNumber = '{{ addslashes($laptop->tag_number) }}'; brand = '{{ addslashes($laptop->brand) }}'; model = '{{ addslashes($laptop->model ?? '') }}'; condition = '{{ $laptop->condition ?? 'A' }}'; centerId = '{{ $laptop->center_id ?? '' }}'; rlc = '{{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? '' : addslashes($laptop->rlc ?? '') }}'; status = '{{ in_array(strtolower($laptop->rlc), ['repair', 'under repair']) ? 'Repair' : $laptop->status }}'; remark = '{{ addslashes($laptop->remark ?? '') }}'; open = true;"
                                        class="text-bold text-slate-700 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-2 py-0.5 rounded transition-all cursor-pointer">
                                        Edit
                                    </button>
                                    
                                    @if(auth()->user() && auth()->user()->isAdmin())
                                    <form action="{{ route('laptops.destroy', $laptop->id) }}" method="POST" class="inline" onsubmit="return confirm('Purge asset documentation line items permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-bold text-rose-600 hover:text-rose-800 bg-rose-50/40 hover:bg-rose-50 border border-rose-100 px-2 py-0.5 rounded transition-all cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-slate-400 italic">
                                No assets matched telemetry profiles.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($laptops->hasPages())
            <div class="px-3 py-1.5 border-t border-slate-200 bg-slate-50/50">
                {{ $laptops->links() }}
            </div>
            @endif
        </div>

        <!-- ALPINE SIDEBAR DRAWER PANEL CONTAINER -->
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/30 backdrop-blur-2xs z-50" style="display: none;">

            <div @click.away="open=false" x-show="open" x-transition:enter="transform transition ease-out duration-200"
                x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="absolute right-0 top-0 h-full w-full md:w-[340px] bg-white shadow-xl border-l border-slate-200 flex flex-col justify-between overflow-y-auto">

                <div>
                    <div class="p-3 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                        <h2 class="font-bold text-xs text-slate-800 tracking-tight"
                            x-text="isView ? 'Asset Details' : (isEdit ? 'Update Asset Info' : 'Register Asset Node')">
                        </h2>
                        <button @click="open=false"
                            class="text-slate-400 hover:text-slate-600 p-1 rounded hover:bg-slate-200 flex items-center justify-center cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- VIEW PARAMETERS LAYOUT -->
                    <template x-if="isView">
                        <div class="p-3 space-y-3 text-[11px] text-slate-600">
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                                <span class="font-mono text-slate-400 text-[10px] tracking-wide uppercase block mb-1" x-text="tagNumber"></span>
                                <h3 class="font-bold text-sm text-slate-800 tracking-tight" x-text="brand"></h3>
                                <p class="text-slate-500 text-[10px] font-normal mt-0.5" x-text="model"></p>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-slate-50 border border-slate-200 p-2 rounded">
                                    <span class="text-[9px] uppercase font-bold text-slate-400 block mb-0.5">Asset Status</span>
                                    <span class="font-bold text-slate-700 text-[10px] uppercase" x-text="status"></span>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 p-2 rounded">
                                    <span class="text-[9px] uppercase font-bold text-slate-400 block mb-0.5">Grade Rating</span>
                                    <span class="font-bold text-slate-700 text-[10px]" x-text="'Grade ' + condition"></span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-slate-50 border border-slate-200 p-2 rounded">
                                    <span class="text-[9px] uppercase font-bold text-slate-400 block mb-0.5">Location Node</span>
                                    <span class="font-bold text-slate-700 text-[10px]" x-text="centerId ? 'Assigned Center' : 'Warehouse Pool'"></span>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 p-2 rounded">
                                    <span class="text-[9px] uppercase font-bold text-slate-400 block mb-0.5">RLC Division</span>
                                    <span class="font-bold text-slate-700 text-[10px]" x-text="rlc || 'None Assigned'"></span>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="block font-bold text-slate-400 uppercase tracking-wider text-[9px]">Notes / Logs</label>
                                <div class="p-2.5 bg-slate-50 text-slate-600 border border-slate-200 rounded font-normal leading-relaxed min-h-[60px]"
                                    style="white-space: pre-wrap;" x-text="remark || 'No tracking notes registered.'">
                                </div>
                            </div>

                            <div class="pt-1">
                                <button type="button" @click="open=false"
                                    class="w-full bg-slate-800 hover:bg-slate-700 text-white font-medium py-1.5 rounded text-center transition-all text-[11px] cursor-pointer">
                                    Close View
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- ADD / EDIT ACTIONS CONTAINER -->
                    <template x-if="!isView">
                        <form :action="actionUrl" method="POST" class="p-3 space-y-3 text-[11px] font-medium text-slate-600">
                            @csrf
                            <template x-if="isEdit">
                                <input type="hidden" name="_method" value="PUT">
                            </template>

                            <div>
                                <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Asset Tag / Serial ID</label>
                                <input type="text" name="tag_number" x-model="tagNumber"
                                    class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all font-mono outline-none" required>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Asset Specification</label>
                                <div class="grid grid-cols-2 gap-1.5">
                                    <input type="text" name="brand" x-model="brand" placeholder="Brand (e.g. Dell)"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none" required>
                                    <input type="text" name="model" x-model="model" placeholder="Model (e.g. Latitude)"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Condition Grade</label>
                                    <select name="condition" x-model="condition"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all bg-white outline-none cursor-pointer">
                                        <option value="A">Grade A (Excellent)</option>
                                        <option value="B">Grade B (Good)</option>
                                        <option value="C">Grade C (Fair)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Status</label>
                                    <select name="status" x-model="status"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all bg-white outline-none cursor-pointer">
                                        <option value="Repair">Repair</option>
                                        @foreach($statuses as $stat)
                                            @if(strtolower($stat) !== 'repair' && strtolower($stat) !== 'under repair')
                                            <option value="{{ $stat }}">{{ $stat }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Location Node</label>
                                    <select name="center_id" x-model="centerId"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all bg-white outline-none cursor-pointer">
                                        <option value="">Warehouse Pool</option>
                                        @foreach($centers as $center)
                                        <option value="{{ $center->id }}">{{ $center->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">RLC Reference Tag</label>
                                    <input type="text" name="rlc" x-model="rlc" placeholder="e.g. BAVET"
                                        class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-400 mb-0.5 uppercase tracking-wider text-[9px]">Remarks</label>
                                <textarea name="remark" x-model="remark" rows="2"
                                    class="w-full text-[11px] text-slate-800 border-slate-200 rounded p-1.5 border focus:border-slate-400 focus:ring-0 transition-all font-normal outline-none"></textarea>
                            </div>

                            <div class="pt-1 flex gap-1.5">
                                <button type="button" @click="open=false"
                                    class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium p-1.5 rounded transition-all cursor-pointer">Cancel</button>
                                <button type="submit"
                                    class="flex-1 bg-slate-800 hover:bg-slate-700 text-white font-medium p-1.5 rounded shadow-2xs transition-all cursor-pointer"
                                    x-text="isEdit ? 'Save Changes' : 'Create Entry'"></button>
                            </div>
                        </form>
                    </template>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>