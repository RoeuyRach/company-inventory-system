<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-50">
        <div class="sm:mx-auto w-full max-w-md">
            <div class="text-center">
                <span
                    class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-purple-600 text-white text-xl font-bold shadow-md shadow-purple-200">
                    👥
                </span>
                <h2 class="mt-6 text-center text-2xl font-bold tracking-tight text-slate-900">
                    Create Workspace Account
                </h2>
                <p class="mt-2 text-center text-xs text-slate-500">
                    Register a new internal staff operator key.
                </p>
            </div>
        </div>

        <div class="mt-8 sm:mx-auto w-full max-w-md">
            <div class="bg-white py-8 px-4 border rounded-xl shadow-sm sm:px-10">

                @if ($errors->any())
                <div class="mb-4 p-3 bg-rose-50 border border-rose-100 text-rose-600 text-xs rounded-lg font-medium">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Full Name
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            autocomplete="name" placeholder="John Doe"
                            class="w-full text-xs p-2.5 bg-slate-50/50 border rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    </div>

                    <div>
                        <label for="email"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="username" placeholder="name@company.com"
                            class="w-full text-xs p-2.5 bg-slate-50/50 border rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    </div>

                    <div>
                        <label for="password"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Password
                        </label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="Create a strong password"
                            class="w-full text-xs p-2.5 bg-slate-50/50 border rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    </div>

                    <div>
                        <label for="password_confirmation"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Confirm Password
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password" placeholder="Repeat your password"
                            class="w-full text-xs p-2.5 bg-slate-50/50 border rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all">
                            Complete Registration
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t pt-4 text-center">
                    <p class="text-xs text-slate-500">
                        Already registered?
                        <a href="{{ route('login') }}"
                            class="font-semibold text-purple-600 hover:text-purple-500 transition-colors">
                            Log in here
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>