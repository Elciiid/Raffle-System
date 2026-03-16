<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>35th Anniversary | LIVE SHOWCASE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;300;400;600;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-primary: #ffffff;
            --tech-accent: #0071e3;
            /* Apple-style Blue */
            --glass-bg: rgba(255, 255, 255, 0.6);
            --border-light: rgba(255, 255, 255, 0.8);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-primary);
            color: #1a1a1a;
            overflow: hidden;
            height: 100vh;
        }

        /* Tech Store Background */
        .store-bg {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(120% 120% at 50% 10%, #fff 40%, #f0f2f5 100%);
            z-index: -1;
        }

        .ambient-glow {
            position: absolute;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(0, 113, 227, 0.03) 0%, transparent 70%);
            top: -10vw;
            left: 20vw;
            border-radius: 50%;
            pointer-events: none;
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--border-light);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.03);
            border-radius: 32px;
        }

        /* 3D Product Showcase */
        .product-perspective {
            perspective: 2000px;
        }

        .product-card {
            transform-style: preserve-3d;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotateX(0deg);
            }

            50% {
                transform: translateY(-20px) rotateX(2deg);
            }
        }

        .product-rotation {
            animation: rotate 20s linear infinite;
            transform-style: preserve-3d;
        }

        @keyframes rotate {
            from {
                transform: rotateY(0deg);
            }

            to {
                transform: rotateY(360deg);
            }
        }

        /* Slot Machine Effect for Names */
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        }

        .name-strip {
            position: absolute;
            width: 100%;
            transition: transform 3s cubic-bezier(0.15, 0, 0.05, 1);
        }

        .winner-tag {
            background: #000;
            color: #fff;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
        }

        .department-label {
            color: var(--tech-accent);
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: -0.02em;
        }

        /* Premium Transitions */
        .fade-enter {
            opacity: 0;
            transform: scale(0.95);
        }

        .fade-active {
            opacity: 1;
            transform: scale(1);
            transition: all 1s cubic-bezier(0.2, 1, 0.2, 1);
        }

        .custom-scroll::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body>
    <div class="store-bg"></div>
    <div class="ambient-glow"></div>

    <!-- Main Live Display -->
    <div class="relative h-full w-full flex flex-col p-12">
        <!-- Header -->
        <header class="flex justify-between items-start z-10">
            <div>
                <h1 class="text-4xl font-extrabold tracking-tighter leading-none">LAB 35<span
                        class="text-blue-600">.</span></h1>
                <p class="text-xs font-bold uppercase tracking-[0.4em] text-gray-400 mt-2">Special Anniversary Edition
                </p>
            </div>
            <div class="text-right">
                <div class="glass-panel px-6 py-3 flex items-center gap-4">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Status</p>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                            <p class="text-xs font-bold uppercase tracking-widest" id="statusLabel">Live Connection</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <main class="flex-1 flex items-center justify-center">
            <div id="idleState" class="text-center">
                <div class="product-perspective mb-12">
                    <div class="product-card">
                        <div class="text-9xl text-gray-200 opacity-20 filter blur-[2px]">
                            <i class="fas fa-microchip"></i>
                        </div>
                    </div>
                </div>
                <h2 class="text-6xl font-black italic tracking-tighter text-gray-100 uppercase">Awaiting Authorization
                </h2>
                <div class="flex justify-center gap-20 mt-12 opacity-30">
                    <div class="text-center">
                        <p class="text-xs font-bold uppercase tracking-widest mb-2">Precision</p><i
                            class="fas fa-crosshairs"></i>
                    </div>
                    <div class="text-center">
                        <p class="text-xs font-bold uppercase tracking-widest mb-2">Performance</p><i
                            class="fas fa-bolt"></i>
                    </div>
                    <div class="text-center">
                        <p class="text-xs font-bold uppercase tracking-widest mb-2">Innovation</p><i
                            class="fas fa-atom"></i>
                    </div>
                </div>
            </div>

            <div id="drawingState" class="hidden w-full max-w-6xl">
                <div class="grid grid-cols-2 gap-20 items-center">
                    <!-- Prize Detail -->
                    <div class="product-perspective">
                        <div class="glass-panel p-16 relative overflow-hidden group">
                            <div
                                class="absolute -top-24 -right-24 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-30">
                            </div>
                            <div class="product-card flex flex-col items-center">
                                <div id="displayPrizeIcon" class="text-[12rem] text-black mb-12 rotate-[-5deg]">
                                    <i class="fas fa-tv"></i>
                                </div>
                                <div class="text-center">
                                    <p class="winner-tag mb-4 mx-auto w-fit">Authorized Item</p>
                                    <h3 id="displayPrizeTitle"
                                        class="text-5xl font-black tracking-tighter uppercase leading-none mb-2">--</h3>
                                    <p id="displayPrizeSubtitle" class="text-xl text-gray-400 font-medium">--</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Winner Area -->
                    <div class="space-y-8">
                        <div class="glass-panel p-12 border-l-[6px] border-l-blue-600">
                            <p class="text-xs font-black uppercase tracking-[0.3em] text-gray-400 mb-6">Target Recipient
                                Identified</p>
                            <div id="winnersContainer" class="space-y-6">
                                <!-- Winner Row -->
                                <div class="winner-row opacity-0">
                                    <div class="name-reveal-container mb-1">
                                        <div
                                            class="name-strip text-6xl font-black tracking-tighter leading-none uppercase">
                                            SCANNED...
                                        </div>
                                    </div>
                                    <p class="department-label uppercase tracking-widest text-xs">--</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center px-4">
                            <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Encrypted
                                Distribution Channel</p>
                            <div class="flex gap-2">
                                <div class="w-1 h-1 bg-gray-200 rounded-full"></div>
                                <div class="w-1 h-1 bg-gray-200 rounded-full"></div>
                                <div class="w-1 h-1 bg-gray-200 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer Info -->
        <footer
            class="mt-auto pt-10 border-t border-gray-50 flex justify-between items-center opacity-30 text-[10px] font-bold uppercase tracking-[0.5em]">
            <p>© 2026 LABORATORY 35 DESIGN SYSTEMS</p>
            <p>INTEGRATED RAFFLE INFRASTRUCTURE</p>
        </footer>
    </div>

    <script>
        let currentState = { is_drawing: false, timestamp: 0 };
        const participants = [];

        // Preload participants for the "shuffling" effect
        fetch('api.php', { method: 'POST', body: new URLSearchParams({ action: 'get_participants_list' }) }) // Using simple API call
            .then(res => res.json())
            .then(data => {
                if (data.data) participants.push(...data.data);
            });

        function checkState() {
            fetch('api.php', {
                method: 'POST',
                body: new URLSearchParams({ action: 'get_state' })
            })
                .then(res => res.json())
                .then(state => {
                    if (state.timestamp !== currentState.timestamp) {
                        processUpdate(state);
                        currentState = state;
                    }
                });
        }

        function processUpdate(state) {
            console.log("Raffle State Update:", state);
            if (state.is_drawing) {
                showDrawing(state);
            } else {
                showIdle();
            }
        }

        function showIdle() {
            gsap.to('#drawingState', {
                opacity: 0, scale: 0.95, duration: 0.5, onComplete: () => {
                    document.getElementById('drawingState').classList.add('hidden');
                    document.getElementById('idleState').classList.remove('hidden');
                    gsap.fromTo('#idleState', { opacity: 0 }, { opacity: 1, duration: 1 });
                }
            });
        }

        function showDrawing(state) {
            document.getElementById('idleState').classList.add('hidden');
            document.getElementById('drawingState').classList.remove('hidden');
            gsap.fromTo('#drawingState', { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.8, ease: "power4.out" });

            // Update Prize Details
            document.getElementById('displayPrizeTitle').innerText = state.current_prize.title;
            document.getElementById('displayPrizeSubtitle').innerText = state.current_prize.subtitle;

            // Icon Logic
            const iconEl = document.querySelector('#displayPrizeIcon i');
            iconEl.className = 'fas';
            const title = state.current_prize.title.toLowerCase();
            if (title.includes('tv')) iconEl.classList.add('fa-tv');
            else if (title.includes('phone')) iconEl.classList.add('fa-mobile-alt');
            else if (title.includes('fridge')) iconEl.classList.add('fa-snowflake');
            else if (title.includes('washing')) iconEl.classList.add('fa-soap');
            else iconEl.classList.add('fa-box-open');

            // Winner reveal effect
            const container = document.getElementById('winnersContainer');
            container.innerHTML = '';

            const count = state.current_winners.length;
            const fontSize = count > 5 ? 'text-2xl' : count > 2 ? 'text-4xl' : 'text-7xl';
            const stripHeight = count > 5 ? 40 : count > 2 ? 70 : 120;

            state.current_winners.forEach((winner, idx) => {
                const row = document.createElement('div');
                row.className = `winner-row flex-1 min-w-[300px] text-center`;
                row.innerHTML = `
                    <div class="name-reveal-container mb-2" style="height: ${stripHeight}px; overflow: hidden;">
                         <div class="name-strip ${fontSize} font-black tracking-tighter leading-none uppercase w-full">
                             <div style="height: ${stripHeight}px" class="flex items-center justify-center">SCANNING...</div>
                             <div style="height: ${stripHeight}px" class="flex items-center justify-center">${winner.name}</div>
                         </div>
                    </div>
                    <p class="department-label uppercase tracking-widest text-[10px] opacity-0">${winner.department}</p>
                `;
                container.appendChild(row);

                // Animation
                const strip = row.querySelector('.name-strip');
                const dept = row.querySelector('.department-label');

                gsap.to(strip, {
                    y: -stripHeight,
                    duration: 2.5 + (idx * 0.3),
                    delay: 0.5,
                    ease: "expo.inOut"
                });

                gsap.to(dept, {
                    opacity: 1,
                    duration: 1,
                    delay: 3 + (idx * 0.5)
                });

                // Confetti on last reveal
                if (idx === state.current_winners.length - 1) {
                    setTimeout(() => {
                        const count = 200;
                        const defaults = { origin: { y: 0.7 } };

                        function fire(particleRatio, opts) {
                            confetti({ ...defaults, ...opts, particleCount: Math.floor(count * particleRatio) });
                        }

                        fire(0.25, { spread: 26, startVelocity: 55 });
                        fire(0.2, { spread: 60 });
                        fire(0.35, { spread: 100, decay: 0.91, scalar: 0.8 });
                        fire(0.1, { spread: 120, startVelocity: 25, decay: 0.92, scalar: 1.2 });
                        fire(0.1, { spread: 120, startVelocity: 45 });
                    }, 3500 + (idx * 500));
                }
            });
        }

        // Poll for state
        setInterval(checkState, 1000);
        checkState();
    </script>
</body>

</html>