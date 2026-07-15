<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">
        <div class="bg-white border rounded-xl p-6 shadow-sm print:border-0 print:shadow-none print:p-0">

            <div class="border-b pb-4 mb-6 flex justify-between items-start">
                <div>
                    <h1 class="text-base font-bold text-slate-800 mb-1">System Audit Logs</h1>
                    <p class="text-xs text-slate-500 print:hidden">Track real-time system alterations, user activities,
                        and data ingestion processes.</p>
                    <p class="hidden print:block text-xs text-slate-400">
                        Generated on: {{ now()->format('Y-m-d H:i:s') }} | Operator: {{ auth()->user()->name }}
                    </p>
                </div>

                <button onclick="window.print()"
                    class="print:hidden px-4 py-2 bg-slate-800 text-white rounded-lg text-xs font-semibold hover:bg-slate-900 transition flex items-center gap-2 shadow-sm">
                    <span>🖨️</span> Print Report
                </button>
            </div>

            <form action="{{ route('reports.index') }}" method="GET"
                class="mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3 print:hidden">

                <div class="sm:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by details or operator name..."
                        class="w-full text-xs p-2 bg-slate-50 border rounded-lg text-slate-700 placeholder-slate-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <select name="module"
                        class="w-full text-xs p-2 bg-slate-50 border rounded-lg text-slate-600 focus:ring-1 focus:ring-indigo-500">
                        <option value="">All Modules</option>
                        <option value="Laptops" {{ request('module') === 'Laptops' ? 'selected' : '' }}>Laptops</option>
                        <option value="Users" {{ request('module') === 'Users' ? 'selected' : '' }}>Users</option>
                        <option value="Inventory" {{ request('module') === 'Inventory' ? 'selected' : '' }}>Inventory
                        </option>
                        <option value="Maintenances" {{ request('module') === 'Maintenances' ? 'selected' : '' }}>
                            Maintenances</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <select name="action"
                        class="w-full text-xs p-2 bg-slate-50 border rounded-lg text-slate-600 focus:ring-1 focus:ring-indigo-500">
                        <option value="">All Actions</option>
                        <option value="CREATE" {{ request('action') === 'CREATE' ? 'selected' : '' }}>CREATE</option>
                        <option value="UPDATE" {{ request('action') === 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                        <option value="DELETE" {{ request('action') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>

                    <button type="submit"
                        class="px-4 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700 transition">
                        Filter
                    </button>

                    @if(request()->anyFilled(['search', 'module', 'action']))
                    <a href="{{ route('reports.index') }}"
                        class="px-3 bg-slate-100 text-slate-600 rounded-lg text-xs font-semibold flex items-center justify-center hover:bg-slate-200 transition">
                        Clear
                    </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-xs border-collapse print:text-[11px]">
                    <thead>
                        <tr
                            class="bg-slate-50 text-slate-500 border-b uppercase text-[10px] tracking-wider print:bg-transparent print:text-slate-800 font-bold">
                            <th class="p-3">Timestamp</th>
                            <th class="p-3">Module</th>
                            <th class="p-3">Action</th>
                            <th class="p-3">Operator</th>
                            <th class="p-3">Activity Description Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-slate-700 print:divide-y print:divide-slate-300">
                        @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/50 page-break-inside-avoid">
                            <td class="p-3 whitespace-nowrap text-slate-400 font-mono text-[11px] print:text-slate-700">
                                {{ $log->created_at->format('Y-m-m H:i:s') }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <span
                                    class="px-2 py-0.5 rounded-md font-semibold text-[10px] bg-slate-100 text-slate-700 border print:p-0 print:border-0 print:bg-transparent">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold print:p-0 print:text-black
                                        {{ $log->action === 'CREATE' ? 'bg-emerald-50 text-emerald-700' : '' }}
                                        {{ $log->action === 'UPDATE' ? 'bg-amber-50 text-amber-700' : '' }}
                                        {{ $log->action === 'DELETE' ? 'bg-rose-50 text-rose-700' : '' }}
                                    ">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-3 whitespace-nowrap font-medium">
                                {{ $log->user->name ?? 'System Process' }}
                            </td>
                            <td class="p-3 text-slate-500 max-w-xl break-words print:max-w-none print:text-slate-800">
                                {{ $log->details }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                No records match your selected filtering criteria.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 print:hidden">
                {{ $logs->appends(request()->input())->links() }}
            </div>
        </div>
    </div>

    <style>
    @media print {

        /* Hide application layout elements completely */
        aside,
        top-nav,
        header,
        nav,
        form,
        button,
        .print\:hidden,
        [role="navigation"] {
            display: none !important;
        }

        /* Expand the dynamic app wrapper layout canvas to absolute borders */
        body,
        main,
        .dynamic-app-layout,
        .flex-1,
        .p-6 {
            background: white !important;
            color: black !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
            height: auto !important;
            min-height: transparent !important;
        }

        .page-break-inside-avoid {
            page-break-inside: avoid;
        }
    }
    </style>
</x-app-layout>