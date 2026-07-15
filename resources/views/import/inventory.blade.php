<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Import Bulk Supply Inventories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-xl p-8 border border-gray-100 space-y-6">

                <div>
                    <h3 class="text-lg font-bold text-gray-900">Upload Stock Spreadsheet</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Select a targeted system category and upload your corresponding CSV sheet data.
                    </p>
                </div>

                @if(session('success'))
                <div
                    class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 font-medium rounded-xl text-sm">
                    ✨ {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('import.inventory.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Target Stock
                            Category</label>
                        <select name="item_category_id" required
                            class="w-full text-sm border-gray-200 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div
                        class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100 transition relative cursor-pointer">
                        <input type="file" name="file" accept=".csv"
                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" required />
                        <div class="space-y-2">
                            <p class="text-sm font-semibold text-gray-700">Click or drag your category CSV data file
                                here</p>
                            <p class="text-xs text-gray-400">Required headers: item_name, qty, center_code, condition,
                                status, sku</p>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-sm">
                        Process Batch Import
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>