<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .interactive-blob {
            will-change: transform;
            transform: translate3d(0, 0, 0);
        }
        @keyframes float-wave {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-wave {
            animation: float-wave 8s infinite ease-in-out;
        }
        .click-ripple {
            position: absolute;
            border: 2px solid rgba(34, 211, 238, 0.6); /* Cyan neon ring */
            border-radius: 50%;
            background: rgba(34, 211, 238, 0.05);
            pointer-events: none;
            position: fixed;
            transform: translate(-50%, -50%) scale(0);
            animation: ripple-out 0.6s cubic-bezier(0.1, 0.8, 0.3, 1) forwards;
            z-index: 5;
        }
        @keyframes ripple-out {
            to {
                width: 500px;
                height: 500px;
                opacity: 0;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* --- Highly Visible Rain Layer --- */
        .rain-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
            overflow: hidden;
        }
        .drop {
            position: absolute;
            /* Luminous Cyan-Blue gradient to glow against the dark sky */
            background: linear-gradient(transparent, rgba(34, 211, 238, 0.6)); 
            width: 1.5px;
            height: 65px;
            opacity: 0.85;
            animation: fall linear infinite;
        }
        @keyframes fall {
            0% {
                transform: translateY(-100px);
            }
            100% {
                transform: translateY(100vh);
            }
        }
    </style>
</head>
<body class="m-0 p-0 antialiased font-sans bg-slate-950 overflow-hidden select-none">

    <!-- Interactive Background Container (Dark Twilight) -->
    <div id="interactive-container" class="relative h-screen w-screen bg-gradient-to-tr from-slate-950 via-indigo-950 to-slate-900 flex items-center justify-center px-4 overflow-hidden">
        
        <!-- Glowing Live Interactive Clouds -->
        <div id="blob1" class="interactive-blob absolute top-1/4 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full mix-blend-screen filter blur-3xl"></div>
        <div id="blob2" class="interactive-blob absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full mix-blend-screen filter blur-3xl"></div>
        <div id="blob3" class="interactive-blob absolute top-1/3 right-1/3 w-80 h-80 bg-pink-500/10 rounded-full mix-blend-screen filter blur-3xl"></div>
        
        <!-- Luminous Rain Layer -->
        <div class="rain-container">
            <div class="drop" style="left: 5%; animation-duration: 1.2s; animation-delay: 0.2s;"></div>
            <div class="drop" style="left: 15%; animation-duration: 0.9s; animation-delay: 0.5s; height: 45px;"></div>
            <div class="drop" style="left: 25%; animation-duration: 1.5s; animation-delay: 0.1s; opacity: 0.5;"></div>
            <div class="drop" style="left: 38%; animation-duration: 1.1s; animation-delay: 0.7s;"></div>
            <div class="drop" style="left: 48%; animation-duration: 1.3s; animation-delay: 0s; opacity: 0.6; height: 75px;"></div>
            <div class="drop" style="left: 55%; animation-duration: 1s; animation-delay: 0.4s;"></div>
            <div class="drop" style="left: 68%; animation-duration: 1.4s; animation-delay: 0.9s; opacity: 0.4;"></div>
            <div class="drop" style="left: 78%; animation-duration: 0.9s; animation-delay: 0.2s;"></div>
            <div class="drop" style="left: 88%; animation-duration: 1.2s; animation-delay: 0.6s; height: 50px;"></div>
            <div class="drop" style="left: 95%; animation-duration: 1.6s; animation-delay: 0.3s; opacity: 0.5;"></div>
        </div>

        <!-- Soft Live Waves at the bottom (Merged color into deep Slate/Indigo) -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-10 pointer-events-none opacity-30 animate-wave">
            <svg class="relative block w-full h-[150px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" fill="#1e1b4b"></path>
            </svg>
        </div>

        <!-- Login Card with Premium Dark Frosted Glass Effect -->
        <div class="relative z-20 bg-slate-900/40 backdrop-blur-2xl p-8 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] w-full max-w-md border border-white/10">
            
            <!-- Header (Logo wrapper changed to rounded-full) -->
            <div class="mb-8 flex flex-col items-center justify-center gap-3 text-center">
                <div class="flex items-center gap-2.5 overflow-hidden whitespace-nowrap">
                    <div class="w-10 h-10 rounded-full overflow-hidden flex items-center justify-center shrink-0 shadow-md border border-slate-800 bg-slate-900/80">
                        <img src="{{ asset('images/code_pilot.png') }}" class="w-full h-full object-contain" alt="Code Pilot Logo">
                    </div>

                    <span class="font-bold text-xl tracking-widest text-white uppercase">
                        Code <span class="text-cyan-400 font-black">Pilot</span>
                    </span>
                </div>
                <p class="text-sm text-slate-400">Please sign in to your account</p>
            </div>
            
            <!-- Global Session Status / Errors -->
            @if (session('status'))
                <div class="mb-4 text-sm font-medium text-green-400 bg-green-950/30 p-3 rounded-lg border border-green-800/40">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- Identifier Input -->
                <div>
                    <label for="login_field" class="block text-sm font-semibold text-slate-300 mb-1">Username or Email</label>
                    <input 
                        type="text" 
                        id="login_field"
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="Enter your username or email"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-800 bg-slate-950/40 focus:bg-slate-950 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition duration-200 outline-none placeholder-slate-500 text-white"
                        required 
                        autofocus
                    >
                    @error('email')
                        <span class="text-red-400 text-xs mt-1.5 block font-medium">⚠️ {{ $message }}</span>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-sm font-semibold text-slate-300">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 hover:underline">Forgot password?</a>
                        @endif
                    </div>
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-800 bg-slate-950/40 focus:bg-slate-950 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition duration-200 outline-none placeholder-slate-500 text-white"
                        required
                    >
                    @error('password')
                        <span class="text-red-400 text-xs mt-1.5 block font-medium">⚠️ {{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        name="remember" 
                        class="h-4 w-4 bg-slate-950/60 text-cyan-500 focus:ring-cyan-500/40 border-slate-800 rounded"
                    >
                    <label for="remember_me" class="ml-2 block text-sm text-slate-400 select-none">Remember me</label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 active:scale-[0.98] text-white font-semibold py-3 rounded-xl shadow-lg shadow-cyan-500/10 transition duration-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 focus:ring-offset-slate-900"
                >
                    Sign In
                </button>
            </form>
            
        </div>
    </div>

    <!-- Inertia Mouse Tracking & Click Physics Script -->
    <script>
        const container = document.getElementById('interactive-container');
        const blobs = [
            { el: document.getElementById('blob1'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.07, factor: 0.12 },
            { el: document.getElementById('blob2'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.05, factor: -0.08 },
            { el: document.getElementById('blob3'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.04, factor: 0.05 }
        ];

        function updateBlobs() {
            blobs.forEach(blob => {
                blob.x += (blob.tx - blob.x) * blob.speed;
                blob.y += (blob.ty - blob.y) * blob.speed;
                blob.el.style.transform = `translate3d(${blob.x}px, ${blob.y}px, 0)`;
            });
            requestAnimationFrame(updateBlobs);
        }
        requestAnimationFrame(updateBlobs);

        window.addEventListener('mousemove', (e) => {
            const centerX = window.innerWidth / 2;
            const centerY = window.innerHeight / 2;
            
            blobs.forEach(blob => {
                blob.tx = (e.clientX - centerX) * blob.factor;
                blob.ty = (e.clientY - centerY) * blob.factor;
            });
        });

        window.addEventListener('click', (e) => {
            const ripple = document.createElement('div');
            ripple.className = 'click-ripple';
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            container.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);

            blobs.forEach(blob => {
                blob.x += blob.factor * -300; 
                blob.y += blob.factor * -300;
            });
        });
    </script>
</body>
</html>