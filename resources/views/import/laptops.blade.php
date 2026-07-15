<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Import Master Laptop Inventory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-100 space-y-6">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Upload CSV Asset Spreadsheet</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Select your compiled .csv sheet containing columns matching your 1,500 total units layout.
                    </p>
                </div>

                @if (session('status'))
                    <div class="p-4 bg-green-50 border border-green-200 text-green-800 font-medium rounded-xl text-sm">
                        ✨ {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('import.laptops.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100 transition relative cursor-pointer">
                        <input 
                            type="file" 
                            name="file" 
                            accept=".csv" 
                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" 
                            required
                        />
                        <div class="space-y-2">
                            <p class="text-sm font-semibold text-gray-700">Click to locate or drag your CSV file here</p>
                            <p class="text-xs text-gray-400">Supported format headers: ID, Brand, Grade, In use, RLC</p>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition text-sm"
                    >
                        Upload and Import Assets
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>