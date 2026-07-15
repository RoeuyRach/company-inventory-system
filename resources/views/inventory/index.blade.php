<x-app-layout>
    <!-- Normal Flowing Layout Container - Uses min-h-screen to let the page scroll naturally -->
    <div x-data="{
        open: false,
        isEdit: false,
        actionUrl: '',
        itemName: '',
        category: 'Stationery',
        quantity: 0,
        unit: 'Pcs',
        location: '',
        remark: ''
    }" class="min-h-screen p-4 bg-slate-50 flex flex-col antialiased font-sans text-xs">

        <!-- Header Panel Row -->
        <div
            class="bg-white border border-slate-200 rounded-xl p-3 mb-3 shadow-2xs flex flex-row justify-between items-center">
            <div>
                <h1 class="text-sm font-bold text-slate-800 tracking-tight">Inventory Supply Registry</h1>
                <p class="text-[11px] text-slate-400 font-normal">General center consumables, stationery assets, and
                    operational logistics stock</p>
            </div>
            <div class="flex items-center gap-1.5">
                <a href="{{ route('import.inventory.show') }}"
                    class="bg-slate-300 hover:bg-slate-200 text-slate-600 font-semibold text-[11px] px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Import CSV
                </a>
                <button
                    @click="isEdit = false; actionUrl = '/inventory'; itemName = ''; category = 'Stationery'; quantity = 0; unit = 'Pcs'; location = ''; remark = ''; open = true"
                    class="bg-slate-900 hover:bg-slate-700 text-white font-semibold text-[11px] px-3 py-1.5 rounded-lg shadow-2xs transition cursor-pointer">
                    + Add Item
                </button>
            </div>
        </div>

        <!-- Filter Search Ribbon -->
        <div class="bg-white border border-slate-200 rounded-xl p-2.5 mb-3 shadow-2xs">
            <form method="GET" action="{{ route('inventory.index') }}"
                class="grid grid-cols-2 md:flex md:items-center gap-2">
                <!-- Search Box -->
                <div class="relative rounded-lg flex-1 max-w-xs col-span-2 md:col-span-1">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search supply item..."
                        class="w-full text-xs border-slate-200 pl-8 py-1.5 rounded-lg focus:border-indigo-500 focus:ring-0 transition outline-none">
                </div>

                <!-- Category Selector -->
                <div class="col-span-1">
                    <select name="category"
                        class="w-full text-xs border-slate-200 py-1.5 px-2 rounded-lg focus:border-indigo-500 focus:ring-0 transition min-w-[140px] bg-white cursor-pointer">
                        <option value="">-- All Categories --</option>
                        <option value="Books" {{ request('category') == 'Books' ? 'selected' : '' }}>Books</option>
                        <option value="Pens" {{ request('category') == 'Pens' ? 'selected' : '' }}>Pens</option>
                        <option value="Stationery" {{ request('category') == 'Stationery' ? 'selected' : '' }}>
                            Stationery</option>
                        <option value="Equipment" {{ request('category') == 'Equipment' ? 'selected' : '' }}>Equipment
                        </option>
                        <option value="Furniture" {{ request('category') == 'Furniture' ? 'selected' : '' }}>Furniture
                        </option>
                        <option value="Electronics" {{ request('category') == 'Electronics' ? 'selected' : '' }}>
                            Electronics</option>
                        <option value="Others" {{ request('category') == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                </div>

                <!-- Filter Actions Group -->
                <div class="col-span-1 flex items-center gap-1.5 ml-auto md:ml-0">
                    <button type="submit"
                        class="inline-flex items-center bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs py-1.5 px-3 rounded-lg shadow-2xs transition cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('inventory.index') }}"
                        class="inline-flex items-center bg-slate-300 hover:bg-slate-200 text-slate-600 text-xs font-medium py-1.5 px-3 rounded-lg transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table Master Layout Block -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-2xs overflow-hidden mb-4">
            <!-- Table scroll protective window wrapper -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[750px]">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                            <th class="px-4 py-2.5">Supply Item Name</th>
                            <th class="px-4 py-2.5">Category Classification</th>
                            <th class="px-4 py-2.5">Available Stock Level</th>
                            <th class="px-4 py-2.5">Storage Unit</th>
                            <th class="px-4 py-2.5">Deployment Location</th>
                            <th class="px-4 py-2.5 text-right">Actions Matrix</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                        @forelse($inventoryItems as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-2 text-slate-900 font-bold">
                                {{ $item->item_name }}
                                <span class="block text-[10px] text-slate-400 font-normal mt-0.5">Last sync:
                                    {{ $item->updated_at->format('Y-m-d') }}</span>
                            </td>
                            <td class="px-4 py-2">
                                <span
                                    class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/60">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="px-4 py-2 font-mono">
                                <span
                                    class="font-bold {{ $item->quantity <= 5 ? 'text-red-600 font-black' : 'text-slate-800' }}">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td class="px-4 py-2 font-mono text-[11px] text-slate-500">
                                {{ $item->unit ?? 'Pcs' }}
                            </td>
                            <td class="px-4 py-2 font-medium text-slate-500">
                                {{ $item->location ?? 'Global Hub Pool' }}
                            </td>
                            <td class="px-4 py-2 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    <button
                                        @click="isEdit = true; actionUrl = '/inventory/' + {{ $item->id }}; itemName = '{{ addslashes($item->item_name) }}'; category = '{{ $item->category }}'; quantity = {{ $item->quantity }}; unit = '{{ addslashes($item->unit ?? 'Pcs') }}'; location = '{{ addslashes($item->location ?? '') }}'; remark = '{{ addslashes($item->remark ?? '') }}'; open = true;"
                                        class="text-[11px] font-bold text-slate-700 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 px-2 py-0.5 rounded transition cursor-pointer">
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('inventory.destroy', $item->id) }}"
                                        class="inline-block"
                                        onsubmit="return confirm('Delete this inventory record completely?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-[11px] font-bold text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100/80 px-2 py-0.5 rounded transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-400 italic">No inventory line assets
                                matched database files.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Frame Pagination Footer Container -->
            @if($inventoryItems->hasPages())
            <div class="p-3 border-t border-slate-200 bg-slate-50/50">
                {{ $inventoryItems->links() }}
            </div>
            @endif
        </div>

        <!-- Sliding Control Side Drawer Configuration Menu - Kept 'fixed' to remain overlay accessible -->
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/30 backdrop-blur-2xs z-50"
            style="display: none;">
            <div @click.away="open = false" x-show="open"
                x-transition:enter="transform transition ease-out duration-200"
                x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="absolute right-0 top-0 h-full w-full md:w-[360px] bg-white shadow-xl border-l border-slate-200 flex flex-col justify-between overflow-y-auto">

                <div>
                    <!-- Drawer Header -->
                    <div class="p-3 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                        <h2 class="font-bold text-xs text-slate-800 tracking-tight"
                            x-text="isEdit ? 'Update Supply Entry' : 'Register Stock Units'"></h2>
                        <button @click="open = false"
                            class="text-slate-400 hover:text-slate-600 p-1 rounded hover:bg-slate-200 flex items-center justify-center font-bold text-sm cursor-pointer">&times;</button>
                    </div>

                    <!-- Input Interface Setup -->
                    <form :action="actionUrl" method="POST" class="p-3 space-y-3.5 text-xs font-medium text-slate-600">
                        @csrf
                        <template x-if="isEdit">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label
                                class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Supply
                                Item Name</label>
                            <input type="text" name="item_name" x-model="itemName"
                                placeholder="e.g., A4 Copy Paper, Whiteboard Markers"
                                class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 outline-none"
                                required>
                        </div>

                        <div>
                            <label
                                class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Category
                                Classification</label>
                            <select name="category" x-model="category"
                                class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 bg-white outline-none cursor-pointer"
                                required>
                                <option>Books</option>
                                <option>Stationery</option>
                                <option>Equipment</option>
                                <option>Furniture</option>
                                <option>Electronics</option>
                                <option>Others</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label
                                    class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Stock
                                    Quantity</label>
                                <input type="number" name="quantity" x-model="quantity" min="0"
                                    class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 outline-none"
                                    required>
                            </div>
                            <div>
                                <label
                                    class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Measurement
                                    Unit</label>
                                <input type="text" name="unit" x-model="unit" placeholder="e.g., Pcs, Boxes, Packs"
                                    class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 outline-none"
                                    required>
                            </div>
                        </div>
                        <div>
                            <label
                                class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Deployment
                                Location / Facility</label>
                            <input type="text" name="location" x-model="location" placeholder="e.g., Main Hub Closet B"
                                class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 outline-none">
                        </div>

                        <div>
                            <label
                                class="block font-bold text-slate-400 mb-1 uppercase tracking-wider text-[9px]">Remarks
                                / Log Notes</label>
                            <textarea name="remark" x-model="remark" rows="3" placeholder="Add tracking observations..."
                                class="w-full text-xs border-slate-200 rounded-lg p-2 border focus:border-indigo-500 focus:ring-0 font-normal outline-none"></textarea>
                        </div>
                        <div class="pt-1 flex gap-2">
                            <button type="button" @click="open = false"
                                class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold p-2 rounded-lg transition cursor-pointer">Cancel</button>
                            <button type="submit"
                                class="flex-1 bg-slate-900 hover:bg-slate-700 text-white font-semibold p-2 rounded-lg shadow-2xs transition cursor-pointer"
                                x-text="isEdit ? 'Save Changes' : 'Commit Entry'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>