<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Portal') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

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
            border: 2px solid rgba(34, 211, 238, 0.6);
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

        /* --- Dynamic Sky Transitions --- */
        #interactive-container {
            transition: background 5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* --- Rain Layer --- */
        .rain-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
            overflow: hidden;
            transition: opacity 3s ease-in-out;
        }
        .drop {
            position: absolute;
            background: linear-gradient(transparent, rgba(34, 211, 238, 0.6)); 
            width: 1.5px;
            height: 65px;
            opacity: 0.85;
            animation: fall linear infinite;
        }
        @keyframes fall {
            0% { transform: translateY(-100px); }
            100% { transform: translateY(100vh); }
        }

        /* --- Drifting Sky Clouds --- */
        .sky-cloud {
            position: absolute;
            z-index: 3;
            pointer-events: none;
            transition: fill 4s ease, filter 4s ease, transform 4s ease, opacity 3s ease;
        }
        @keyframes cloud-drift {
            0% { transform: translate3d(-10%, 0, 0); }
            50% { transform: translate3d(5%, 15px, 0); }
            100% { transform: translate3d(-10%, 0, 0); }
        }
        .drift-slow {
            animation: cloud-drift 25s infinite ease-in-out;
        }

        /* --- Bird Flight Physics --- */
        .bird-container {
            position: absolute;
            top: 20%;
            left: -10%;
            z-index: 4;
            pointer-events: none;
            opacity: 0;
            transition: opacity 1.5s ease;
        }
        .bird-container.fly {
            opacity: 1;
            animation: fly-across 12s linear forwards;
        }
        @keyframes fly-across {
            0% { transform: translate3d(0, 0, 0) scale(0.4); }
            50% { transform: translate3d(60vw, -40px, 0) scale(0.6); }
            100% { transform: translate3d(120vw, -80px, 0) scale(0.4); }
        }
        .bird {
            width: 30px;
            height: 20px;
            fill: rgba(226, 232, 240, 0.4);
            animation: flap 0.7s infinite alternate ease-in-out;
            transition: fill 4s ease;
        }
        @keyframes flap {
            0% { transform: scaleY(0.2); }
            100% { transform: scaleY(1); }
        }
    </style>
</head>
<body class="m-0 p-0 antialiased font-sans bg-slate-950 overflow-hidden select-none">

    <div id="interactive-container" class="relative h-screen w-screen bg-gradient-to-tr from-slate-950 via-indigo-950 to-slate-900 flex items-center justify-center px-4 overflow-hidden">
        
        <div id="blob1" class="interactive-blob absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-cyan-500/5 rounded-full mix-blend-screen filter blur-[120px]"></div>
        <div id="blob2" class="interactive-blob absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-purple-500/5 rounded-full mix-blend-screen filter blur-[120px]"></div>
        <div id="blob3" class="interactive-blob absolute top-1/3 right-1/3 w-[400px] h-[400px] bg-pink-500/5 rounded-full mix-blend-screen filter blur-[120px]"></div>
        
        <div id="sun-element" class="absolute top-1/4 right-1/3 w-80 h-80 rounded-full bg-amber-500/0 mix-blend-screen filter blur-xl transition-all duration-[4000ms] scale-50 opacity-0 z-1"></div>

        <div class="absolute top-[10%] left-[5%] w-96 drift-slow z-3">
            <svg id="sky-cloud-1" class="sky-cloud w-full h-auto" viewBox="0 0 100 100" fill="rgba(71, 85, 105, 0.2)" style="filter: blur(8px);">
                <path d="M20,60 C15,60 10,55 10,48 C10,42 15,38 21,38 C24,28 32,20 45,20 C58,20 66,30 68,38 C75,38 80,44 80,50 C80,56 75,60 70,60 Z"/>
            </svg>
        </div>

        <div class="absolute top-[25%] right-[5%] w-[450px] drift-slow z-3" style="animation-delay: -8s;">
            <svg id="sky-cloud-2" class="sky-cloud w-full h-auto" viewBox="0 0 100 100" fill="rgba(71, 85, 105, 0.12)" style="filter: blur(10px);">
                <path d="M15,65 C10,65 5,60 5,53 C5,47 10,43 16,43 C19,31 28,22 42,22 C56,22 64,32 66,41 C74,41 79,47 79,54 C79,61 74,65 68,65 Z"/>
            </svg>
        </div>
        
        <div id="rain-layer" class="rain-container">
            <div class="drop" style="left: 8%; animation-duration: 1.2s; animation-delay: 0.1s;"></div>
            <div class="drop" style="left: 18%; animation-duration: 0.9s; animation-delay: 0.4s; height: 45px;"></div>
            <div class="drop" style="left: 28%; animation-duration: 1.5s; animation-delay: 0.2s; opacity: 0.5;"></div>
            <div class="drop" style="left: 40%; animation-duration: 1.1s; animation-delay: 0.6s;"></div>
            <div class="drop" style="left: 50%; animation-duration: 1.3s; animation-delay: 0s; opacity: 0.6; height: 75px;"></div>
            <div class="drop" style="left: 62%; animation-duration: 1s; animation-delay: 0.3s;"></div>
            <div class="drop" style="left: 72%; animation-duration: 1.4s; animation-delay: 0.8s; opacity: 0.4;"></div>
            <div class="drop" style="left: 82%; animation-duration: 0.9s; animation-delay: 0.2s;"></div>
            <div class="drop" style="left: 90%; animation-duration: 1.2s; animation-delay: 0.5s; height: 50px;"></div>
            <div class="drop" style="left: 97%; animation-duration: 1.6s; animation-delay: 0.3s; opacity: 0.5;"></div>
        </div>

        <div id="birds" class="bird-container">
            <div class="flex gap-8 items-center">
                <svg class="bird" viewBox="0 0 50 50"><path d="M 0,25 Q 12.5,0 25,25 Q 37.5,0 50,25 Q 37.5,12.5 25,25 Q 12.5,12.5 0,25 Z"/></svg>
                <svg class="bird" style="animation-delay: 0.15s; margin-top: -20px;" viewBox="0 0 50 50"><path d="M 0,25 Q 12.5,0 25,25 Q 37.5,0 50,25 Q 37.5,12.5 25,25 Q 12.5,12.5 0,25 Z"/></svg>
                <svg class="bird" style="animation-delay: 0.3s; margin-top: 20px;" viewBox="0 0 50 50"><path d="M 0,25 Q 12.5,0 25,25 Q 37.5,0 50,25 Q 37.5,12.5 25,25 Q 12.5,12.5 0,25 Z"/></svg>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-10 pointer-events-none opacity-20 animate-wave">
            <svg class="relative block w-full h-[150px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path id="wave-path" d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" fill="#1e1b4b"></path>
            </svg>
        </div>

        <main class="relative z-20 w-full max-w-4xl px-6 flex flex-col items-center justify-center">
            
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-2.5 mb-6">
                    <div class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center shrink-0 shadow-md border border-slate-800 bg-slate-900/80">
                        <img src="{{ asset('images/code_pilot.png') }}" class="w-full h-full object-contain" alt="Code Pilot Logo">
                    </div>
                    <span class="font-bold text-lg tracking-widest text-white uppercase">
                        Code <span class="text-cyan-400 font-black">Pilot</span>
                    </span>
                </div>
                
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-white mb-4 bg-clip-text">
                    Welcome to the IT Portal
                </h1>
                <p class="text-slate-400 max-w-lg mx-auto text-sm md:text-base leading-relaxed">
                    Select a core system environment below to get started with your tasks, requests, or infrastructure management.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 w-full">
                
                <a href="{{ route('dashboard') }}" class="group relative flex flex-col justify-between p-8 bg-slate-900/40 backdrop-blur-2xl border border-white/10 hover:border-cyan-500/40 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] hover:shadow-[0_20px_50px_rgba(6,182,212,0.15)] transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                    <div>
                        <div class="w-12 h-12 bg-cyan-950/50 text-cyan-400 border border-cyan-800/30 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:border-cyan-500/50 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                            </svg>
                        </div>
                        
                        <h2 class="text-xl font-bold text-white mb-2 group-hover:text-cyan-400 transition-colors duration-200">
                            Laptop System
                        </h2>
                        <p class="text-slate-400 leading-relaxed text-sm">
                            Manage hardware inventory, request component upgrades, assign devices, or track active workplace assets.
                        </p>
                    </div>
                    
                    <div class="mt-8 flex items-center gap-2 text-sm font-semibold text-cyan-400">
                        <span>Open Dashboard</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </div>
                </a>

                <a href="{{ route('service-desk') }}" class="group relative flex flex-col justify-between p-8 bg-slate-900/40 backdrop-blur-2xl border border-white/10 hover:border-violet-500/40 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] hover:shadow-[0_20px_50px_rgba(139,92,246,0.15)] transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                    <div>
                        <div class="w-12 h-12 bg-violet-950/50 text-violet-400 border border-violet-800/30 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:border-violet-500/50 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                            </svg>
                        </div>
                        
                        <h2 class="text-xl font-bold text-white mb-2 group-hover:text-violet-400 transition-colors duration-200">
                            IT Service Desk
                        </h2>
                        <p class="text-slate-400 leading-relaxed text-sm">
                            Submit support tickets, report urgent incidents, monitor queue status updates, and search our team knowledge base.
                        </p>
                    </div>
                    
                    <div class="mt-8 flex items-center gap-2 text-sm font-semibold text-violet-400">
                        <span>Get Support</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </div>
                </a>

            </div>
        </main>
    </div>

    <script>
        const container = document.getElementById('interactive-container');
        const rainLayer = document.getElementById('rain-layer');
        const birdLayer = document.getElementById('birds');
        const wavePath = document.getElementById('wave-path');
        const sunElement = document.getElementById('sun-element');
        const cloud1 = document.getElementById('sky-cloud-1');
        const cloud2 = document.getElementById('sky-cloud-2');
        const birdElements = document.querySelectorAll('.bird');

        const blobs = [
            { el: document.getElementById('blob1'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.07, factor: 0.12 },
            { el: document.getElementById('blob2'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.05, factor: -0.08 },
            { el: document.getElementById('blob3'), x: 0, y: 0, tx: 0, ty: 0, speed: 0.04, factor: 0.05 }
        ];

        let weatherState = 'rain';

        // Blob Movement Physics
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

        // Click Ripple Layer
        window.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            const ripple = document.createElement('div');
            ripple.className = 'click-ripple';
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            container.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });

        // Weather Transition Animation (No 419 Session Error Loops)
        function triggerWeatherClearing() {
            if (weatherState !== 'rain') return;
            weatherState = 'clear';

            // Rain layout vanishes
            rainLayer.style.opacity = '0';

            // Warm dawn breaks
            setTimeout(() => {
                container.style.background = "linear-gradient(to top right, #0f172a, #312e81, #f59e0b)";
                wavePath.setAttribute('fill', '#312e81');
            }, 1200);

            // Sky clears fully into daylight
            setTimeout(() => {
                container.style.background = "linear-gradient(to top right, #1e293b, #bae6fd, #fef08a)";
                wavePath.setAttribute('fill', '#64748b');

                // Sun emerges
                sunElement.style.opacity = "1";
                sunElement.style.transform = "scale(1)";
                sunElement.style.backgroundColor = "rgba(253, 224, 71, 0.7)";

                // Fluffy morning cloud lighting
                cloud1.style.fill = "rgba(255, 255, 255, 0.6)";
                cloud1.style.filter = "blur(1.5px)";
                
                cloud2.style.fill = "rgba(254, 243, 199, 0.5)";
                cloud2.style.filter = "blur(2px)";
                
                birdElements.forEach(b => b.style.fill = "rgba(15, 23, 42, 0.45)");
            }, 3000);

            // Flight of birds across the workspace
            setTimeout(() => {
                birdLayer.classList.add('fly');
            }, 4500);
        }

        // Simulates weather transitioning shortly after landing
        setTimeout(triggerWeatherClearing, 4000);
    </script>
</body>
</html>