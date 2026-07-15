<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('laptops.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                Modify Asset Info: <span class="font-mono text-indigo-600">#{{ $laptop->tag_number ?? $laptop->asset_tag }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
                
                <form action="{{ route('laptops.update', $laptop->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Asset Specification (Brand & Model Variant)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="brand" placeholder="Brand (e.g. Dell, Lenovo)" value="{{ old('brand', $laptop->brand) }}" class="w-full text-sm border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500/20">
                                <input type="text" name="model" placeholder="Model Variant (e.g. ThinkPad X1)" value="{{ old('model', $laptop->model) }}" class="w-full text-sm border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500/20">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Current Allocation Assignment</label>
                            <select name="center_id" class="w-full text-sm border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500/20">
                                <option value="">Warehouse Stock (Unassigned)</option>
                                @foreach($centers as $center)
                                    <option value="{{ $center->id }}" {{ $laptop->center_id == $center->id ? 'selected' : '' }}>
                                        {{ $center->name }} [{{ $center->code }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Lifecycle Status</label>
                            <select name="status" class="w-full text-sm border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500/20">
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ $laptop->status == $status ? 'selected' : '' }}>
                                        {{ strtoupper(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Asset Condition / Grade Rating</label>
                            <select name="condition" class="w-full text-sm border-slate-200 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500/20">
                                <option value="A" {{ old('condition', $laptop->condition) == 'A' ? 'selected' : '' }}>Grade A (Excellent / Like New)</option>
                                <option value="B" {{ old('condition', $laptop->condition) == 'B' ? 'selected' : '' }}>Grade B (Good / Minor Wear)</option>
                                <option value="C" {{ old('condition', $laptop->condition) == 'C' ? 'selected' : '' }}>Grade C (Fair / Noticeable Wear)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('laptops.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold py-2.5 px-5 rounded-xl transition">
                            Cancel Changes
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 px-6 rounded-xl shadow-sm transition">
                            Save Changes
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>