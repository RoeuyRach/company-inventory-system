<x-app-layout>
    <div x-data="{ openModal: false }" class="p-6 max-w-6xl mx-auto font-khmer">
        
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-base font-bold text-slate-800 mb-0.5">ការគ្រប់គ្រងសិទ្ធិ និងការអនុញ្ញាត</h1>
                <p class="text-xs text-slate-500">កំណត់សិទ្ធិលម្អិត និងគ្រប់គ្រងការចូលប្រើប្រាស់របស់សមាជិកម្នាក់ៗ។</p>
            </div>
            
            <button @click="openModal = true" class="bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5 self-start sm:self-auto">
                ➕ បន្ថែមអ្នកប្រើប្រាស់ថ្មី
            </button>
        </div>

        @if($errors->any())
        <div class="p-3 mb-6 bg-rose-50 text-rose-700 text-xs font-semibold rounded-xl border border-rose-100">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="p-3 mb-6 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-xl border border-emerald-100 flex items-center gap-2">
            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($users as $user)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between transition-all relative {{ $user->is_locked ? 'bg-slate-50 border-rose-100 opacity-75' : 'hover:shadow-md' }}">
                
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3">
                            <form action="{{ route('users.avatar.update', $user->id) }}" method="POST" enctype="multipart/form-data" id="avatar-form-{{ $user->id }}" class="m-0 p-0 relative group shrink-0">
                                @csrf
                                @method('PATCH')
                                
                                <input type="file" name="avatar" id="avatar-input-{{ $user->id }}" class="hidden" onchange="document.getElementById('avatar-form-{{ $user->id }}').submit()">
                                
                                <button type="button" onclick="document.getElementById('avatar-input-{{ $user->id }}').click()" class="relative block w-11 h-11 rounded-xl overflow-hidden border border-slate-200 focus:outline-none group-hover:border-cyan-500 transition-colors">
                                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-[10px] text-white font-bold">
                                        កែប្រែ
                                    </div>
                                </button>
                            </form>

                            <div class="overflow-hidden">
                                <h3 class="font-bold text-slate-800 text-xs truncate">{{ $user->name }}</h3>
                                <p class="text-[11px] text-slate-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div>
                            @if($user->is_locked)
                                <span class="px-2 py-0.5 rounded-md text-[9px] font-black tracking-wider uppercase bg-rose-50 text-rose-600 border border-rose-100 flex items-center gap-1">
                                    🔒 ជិតជាប់សោ
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[9px] font-black tracking-wider uppercase bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    សកម្ម
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr class="border-slate-100 my-3" />

                    <form id="perm-form-{{ $user->id }}" action="{{ route('users.permissions.update', $user->id) }}" method="POST" class="space-y-2.5">
                        @csrf
                        @method('PATCH')
                        
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">សិទ្ធិអនុញ្ញាតប្រព័ន្ធ (Permissions)</p>
                        
                        <label class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 cursor-pointer transition-colors">
                            <span class="text-xs text-slate-700">មើលទិន្នន័យ (Read Access)</span>
                            <input type="checkbox" name="permissions[]" value="read" {{ $user->hasPermission('read') ? 'checked' : '' }} onchange="document.getElementById('perm-form-{{ $user->id }}').submit()" class="rounded border-slate-300 text-cyan-500 focus:ring-cyan-500 w-4 h-4">
                        </label>

                        <label class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 cursor-pointer transition-colors">
                            <span class="text-xs text-slate-700">កែប្រែទិន្នន័យ (Write Access)</span>
                            <input type="checkbox" name="permissions[]" value="write" {{ $user->hasPermission('write') ? 'checked' : '' }} onchange="document.getElementById('perm-form-{{ $user->id }}').submit()" class="rounded border-slate-300 text-cyan-500 focus:ring-cyan-500 w-4 h-4">
                        </label>

                        <label class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 cursor-pointer transition-colors">
                            <span class="text-xs text-slate-700 text-rose-600 font-medium">លុបទិន្នន័យ (Delete Access)</span>
                            <input type="checkbox" name="permissions[]" value="delete" {{ $user->hasPermission('delete') ? 'checked' : '' }} onchange="document.getElementById('perm-form-{{ $user->id }}').submit()" class="rounded border-slate-300 text-rose-500 focus:ring-rose-500 w-4 h-4">
                        </label>
                    </form>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 bg-slate-50/50 -mx-5 -mb-5 p-4 rounded-b-2xl flex items-center justify-between gap-4">
                    <span class="text-[11px] text-slate-500 font-medium">ស្ថានភាពគណនី</span>
                    
                    <form action="{{ route('users.lock.toggle', $user->id) }}" method="POST" class="m-0 p-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-xl border transition-all {{ $user->is_locked ? 'bg-emerald-50 text-emerald-600 border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-600 border-rose-200 hover:bg-rose-100' }}">
                            {{ $user->is_locked ? 'បើកសោឡើងវិញ' : 'ចាក់សោគណនី' }}
                        </button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

        <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" @click="openModal = false"></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all w-full max-w-md border border-slate-100">
                    
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800">បង្កើតគណនីអ្នកប្រើប្រាស់ថ្មី</h3>
                        <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                    </div>

                    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">ឈ្មោះសមាជិក (Name)</label>
                            <input type="text" name="name" required class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">អ៊ីមែល (Email)</label>
                            <input type="email" name="email" required class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">តួនាទី (System Role)</label>
                            <select name="role" required class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none">
                                <option value="staff">Staff</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">លេខកូដសម្ងាត់ (Password)</label>
                            <input type="password" name="password" required class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">បញ្ជាក់លេខកូដសម្ងាត់ (Confirm Password)</label>
                            <input type="password" name="password_confirmation" required class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 focus:outline-none">
                        </div>

                        <div class="pt-2 flex justify-end gap-2">
                            <button type="button" @click="openModal = false" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold px-4 py-2 rounded-xl transition-colors">បោះបង់</button>
                            <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors shadow-sm">រក្សាទុក</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>