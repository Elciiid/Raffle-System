<?php
require_once __DIR__ . '/connection/database.php';
// Note: We don't strictly need PHP here for the view, but we keep it for potential session checks or config includes
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>35th Anniversary | Grand Raffle Celebration</title>
    <!-- CSS & Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Cormorant+Garamond:wght@300;400;600;700&family=Outfit:wght@300;400;600;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-dark: #996515;
            --rose-pink: #E9508F;
            --party-bg: #050505;
            --glass-bg: rgba(10, 10, 10, 0.7);
            --text-gold: #f3cf7a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--party-bg);
            color: #fff;
            overflow: hidden;
            /* Prevent scroll */
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            height: 100vh;
            width: 100vw;
        }

        /* Disco Spotlights */
        .stage-lights {
            position: fixed;
            bottom: -100px;
            left: 0;
            width: 100%;
            height: 100vh;
            pointer-events: none;
            z-index: 10;
            mix-blend-mode: screen;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }

        .light-beam {
            position: absolute;
            bottom: 0;
            width: 80px;
            height: 160vh;
            background: linear-gradient(to top, var(--beam-color), transparent 80%);
            filter: blur(15px);
            transform-origin: bottom center;
            opacity: 0.8;
            border-radius: 50% 50% 0 0;
        }

        .beam-1 {
            --beam-color: var(--rose-pink);
            left: 20%;
            animation: disco-sweep-1 4s infinite ease-in-out alternate;
        }

        .beam-2 {
            --beam-color: var(--gold-primary);
            left: 40%;
            animation: disco-sweep-2 5s infinite ease-in-out alternate-reverse;
        }

        .beam-3 {
            --beam-color: var(--rose-pink);
            right: 40%;
            animation: disco-sweep-3 6s infinite ease-in-out alternate;
        }

        .beam-4 {
            --beam-color: var(--gold-primary);
            right: 20%;
            animation: disco-sweep-4 4.5s infinite ease-in-out alternate-reverse;
        }

        @keyframes disco-sweep-1 {
            from {
                transform: rotate(-35deg) scaleY(1);
                opacity: 0.5;
            }

            to {
                transform: rotate(15deg) scaleY(1.2);
                opacity: 0.9;
            }
        }

        @keyframes disco-sweep-2 {
            from {
                transform: rotate(-15deg) scaleY(1.1);
                opacity: 0.6;
            }

            to {
                transform: rotate(35deg) scaleY(1);
                opacity: 0.8;
            }
        }

        @keyframes disco-sweep-3 {
            from {
                transform: rotate(35deg) scaleY(1);
                opacity: 0.5;
            }

            to {
                transform: rotate(-15deg) scaleY(1.2);
                opacity: 0.9;
            }
        }

        @keyframes disco-sweep-4 {
            from {
                transform: rotate(15deg) scaleY(1.1);
                opacity: 0.6;
            }

            to {
                transform: rotate(-35deg) scaleY(1);
                opacity: 0.8;
            }
        }

        #confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 100;
            pointer-events: none;
        }

        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 5;
            text-align: center;
            padding: 2rem;
            overflow: hidden;
        }

        .hero-title-container {
            perspective: 1000px;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 8rem;
            font-weight: 700;
            color: var(--gold-primary);
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 20px rgba(255, 215, 0, 0.3);
            text-transform: uppercase;
            letter-spacing: -2px;
            line-height: 0.9;
            transform-style: preserve-3d;
            cursor: default;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            text-transform: uppercase;
            letter-spacing: 12px;
            color: var(--gold-primary);
            margin-top: 1rem;
            font-weight: 400;
            font-family: 'Tenor Sans', sans-serif;
            opacity: 0.9;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
        }

        .rose-pink-text {
            color: var(--rose-pink);
            text-shadow: 0 0 20px rgba(233, 80, 143, 0.4);
        }

        /* Live Ticker */
        .live-ticker {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.9);
            border-top: 2px solid var(--gold-primary);
            padding: 1rem 0;
            overflow: hidden;
            z-index: 100;
        }

        .ticker-wrapper {
            display: flex;
            white-space: nowrap;
            animation: ticker 30s linear infinite;
        }

        @keyframes ticker {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .ticker-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0 3rem;
        }

        .ticker-item span {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 1.1rem;
            letter-spacing: 2px;
        }

        .ticker-item .dept {
            color: var(--gold-primary);
            font-weight: 400;
            font-size: 0.9rem;
        }

        .dot {
            width: 8px;
            height: 8px;
            background: var(--gold-primary);
            border-radius: 50%;
        }

        /* Reveal Winner Overlay */
        #winner-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at center, rgba(20, 10, 10, 0.99) 0%, rgba(0, 0, 0, 1) 100%);
            z-index: 1000;
            display: none;
            /* Initially Hidden */
            opacity: 0;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2vh 2vw;
            overflow: hidden;
        }

        .section-tag {
            text-align: center;
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 5px;
            margin-bottom: 2vh;
            display: block;
        }

        #winner-overlay h3 {
            font-size: 2.5rem;
            margin-bottom: 4vh;
            line-height: 1.2;
            color: #fff;
        }

        .text-gold-primary {
            color: var(--gold-primary);
        }

        .italic {
            font-style: italic;
        }

        .winners-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-content: center;
            gap: 1.5vh;
            width: 100%;
            max-width: 95vw;
            max-height: 75vh;
            margin: auto;
        }

        .winner-card {
            background: rgba(15, 15, 15, 0.8);
            border: 1px solid rgba(233, 80, 143, 0.2);
            border-radius: 30px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 300px;
        }

        .winner-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--rose-pink), var(--gold-primary));
        }

        .winner-icon {
            font-size: 3rem;
            color: var(--gold-primary);
            margin-bottom: 1rem;
        }

        .winner-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            font-weight: 700;
            color: #fff;
            text-shadow: 0 0 10px rgba(233, 80, 143, 0.5);
            margin-bottom: 0.2rem;
            line-height: 1.1;
        }

        .winner-dept {
            font-size: 1.1rem;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 600;
            opacity: 0.8;
            font-family: 'Tenor Sans', sans-serif;
        }

        /* Dynamic Scaling for Multiple Winners */
        .winners-container[data-count="1"] .winner-card {
            padding: 5rem;
            min-width: 50vw;
            max-width: 800px;
        }

        .winners-container[data-count="1"] .winner-name {
            font-size: 6rem;
        }

        .winners-container[data-count="2"] .winner-card {
            min-width: 35vw;
            padding: 3rem;
        }

        .winners-container[data-count="2"] .winner-name {
            font-size: 3.5rem;
        }

        .winners-container[data-count="2"] .winner-dept {
            font-size: 1.2rem;
        }

        /* 3-4 Winners */
        .winners-container[data-count="3"] .winner-card,
        .winners-container[data-count="4"] .winner-card {
            flex: 0 1 40%;
            padding: 2rem;
            min-width: 250px;
        }

        .winners-container[data-count="3"] .winner-name,
        .winners-container[data-count="4"] .winner-name {
            font-size: 2.2rem;
        }

        .winners-container[data-count="3"] .winner-dept,
        .winners-container[data-count="4"] .winner-dept {
            font-size: 1rem;
        }

        .winners-container[data-count="3"] .winner-icon,
        .winners-container[data-count="4"] .winner-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        /* 5-8 Winners */
        .winners-container[data-count="5"] .winner-card,
        .winners-container[data-count="6"] .winner-card,
        .winners-container[data-count="7"] .winner-card,
        .winners-container[data-count="8"] .winner-card {
            flex: 0 1 22%;
            padding: 1.5rem;
            min-width: 200px;
        }

        .winners-container[data-count="5"] .winner-name,
        .winners-container[data-count="6"] .winner-name,
        .winners-container[data-count="7"] .winner-name,
        .winners-container[data-count="8"] .winner-name {
            font-size: 1.5rem;
        }

        .winners-container[data-count="5"] .winner-dept,
        .winners-container[data-count="6"] .winner-dept,
        .winners-container[data-count="7"] .winner-dept,
        .winners-container[data-count="8"] .winner-dept {
            font-size: 0.8rem;
            letter-spacing: 2px;
        }

        .winners-container[data-count="5"] .winner-icon,
        .winners-container[data-count="8"] .winner-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        /* 9+ Winners (Grid Compact) */
        .winners-container[data-count="9"] .winner-card,
        .winners-container[data-count="10"] .winner-card,
        .winners-container[data-count="11"] .winner-card,
        .winners-container[data-count="12"] .winner-card,
        .winners-container[data-count="13"] .winner-card,
        .winners-container[data-count="14"] .winner-card,
        .winners-container[data-count="15"] .winner-card,
        .winners-container[data-count="16"] .winner-card,
        .winners-container[data-count="17"] .winner-card,
        .winners-container[data-count="18"] .winner-card,
        .winners-container[data-count="19"] .winner-card,
        .winners-container[data-count="20"] .winner-card {
            flex: 0 1 18%;
            padding: 1rem;
            min-width: 180px;
        }

        .winners-container[data-count="9"] .winner-name,
        .winners-container[data-count="10"] .winner-name,
        .winners-container[data-count="11"] .winner-name,
        .winners-container[data-count="12"] .winner-name,
        .winners-container[data-count="13"] .winner-name,
        .winners-container[data-count="14"] .winner-name,
        .winners-container[data-count="15"] .winner-name,
        .winners-container[data-count="16"] .winner-name,
        .winners-container[data-count="17"] .winner-name,
        .winners-container[data-count="18"] .winner-name,
        .winners-container[data-count="19"] .winner-name,
        .winners-container[data-count="20"] .winner-name {
            font-size: 1.2rem;
        }

        .winners-container[data-count="9"] .winner-dept,
        .winners-container[data-count="10"] .winner-dept,
        .winners-container[data-count="11"] .winner-dept,
        .winners-container[data-count="12"] .winner-dept,
        .winners-container[data-count="13"] .winner-dept,
        .winners-container[data-count="14"] .winner-dept,
        .winners-container[data-count="15"] .winner-dept,
        .winners-container[data-count="16"] .winner-dept,
        .winners-container[data-count="17"] .winner-dept,
        .winners-container[data-count="18"] .winner-dept,
        .winners-container[data-count="19"] .winner-dept,
        .winners-container[data-count="20"] .winner-dept {
            font-size: 0.7rem;
            letter-spacing: 1px;
        }

        /* Premium Buttons */
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-dark), var(--gold-primary));
            color: #000;
            padding: 1.2rem 3.5rem;
            border-radius: 50px;
            font-family: 'Outfit', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            border: none;
            cursor: pointer;
            transition: all 0.4s;
            box-shadow: 0 10px 20px rgba(184, 134, 11, 0.3);
            margin-top: 4vh;
            font-size: 1rem;
            z-index: 10000;
            position: relative;
        }

        .btn-gold:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 15px 30px rgba(184, 134, 11, 0.5);
            background: linear-gradient(135deg, var(--gold-primary), #fff);
        }

        .flash-effect {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 5000;
            opacity: 0;
            pointer-events: none;
        }

        /* Credits Overlay */
        #credits-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at center, rgba(15,5,10,0.98) 0%, rgba(5,5,5,1) 100%);
            z-index: 2000;
            display: none;
            opacity: 0;
            overflow: hidden;
            perspective: 1000px;
        }
        
        #credits-content {
            position: absolute;
            width: 100%;
            text-align: center;
            top: 100vh;
        }
        
        .credit-section {
            margin-bottom: 20vh;
            opacity: 0; 
            transform: translateZ(-100px) rotateX(10deg);
        }
        
        .credit-prize {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 6px;
            margin-bottom: 4rem;
            text-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
            position: relative;
            display: inline-block;
        }
        
        .credit-prize::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--rose-pink), transparent);
        }

        .credit-winner {
            margin-bottom: 3rem;
            transform-style: preserve-3d;
        }
        
        .credit-name {
            font-family: 'Outfit', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            text-shadow: 0 0 15px rgba(233, 80, 143, 0.3);
            line-height: 1.1;
        }
        
        .credit-dept {
            font-family: 'Tenor Sans', sans-serif;
            font-size: 1.2rem;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-top: 0.5rem;
            opacity: 0.8;
        }

        .credit-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 6rem;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 15px;
            margin-bottom: 30vh;
            text-shadow: 0 0 30px rgba(233, 80, 143, 0.5), 0 0 15px var(--gold-primary);
        }
        
        .credit-winners-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 95vw;
            margin: 0 auto;
        }

        .credit-winners-group.small .credit-winner {
            width: 100%;
        }

        .credit-winners-group.medium { gap: 2rem; }
        .credit-winners-group.medium .credit-winner {
            width: 45%;
            margin-bottom: 2rem;
        }
        .credit-winners-group.medium .credit-name { font-size: 2.2rem; }
        .credit-winners-group.medium .credit-dept { font-size: 1rem; }

        .credit-winners-group.large { gap: 1.5rem; }
        .credit-winners-group.large .credit-winner {
            width: 22%;
            min-width: 250px;
            margin-bottom: 1.5rem;
        }
        .credit-winners-group.large .credit-name { font-size: 1.6rem; }
        .credit-winners-group.large .credit-dept { font-size: 0.8rem; }

        .credit-winners-group.massive { gap: 1rem; }
        .credit-winners-group.massive .credit-winner {
            width: 18%;
            min-width: 180px;
            margin-bottom: 1rem;
        }
        .credit-winners-group.massive .credit-name { font-size: 1.2rem; letter-spacing: 1px; }
        .credit-winners-group.massive .credit-dept { font-size: 0.7rem; letter-spacing: 2px; }

        .credit-footer {
            margin-top: 30vh;
            padding-bottom: 50vh;
            font-family: 'Tenor Sans', sans-serif;
            font-size: 2rem;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 15px;
            opacity: 0.6;
        }
    </style>
</head>

<body>

    <canvas id="confetti-canvas"></canvas>

    <section class="hero">
        <div class="stage-lights">
            <div class="light-beam beam-1"></div>
            <div class="light-beam beam-2"></div>
            <div class="light-beam beam-3"></div>
            <div class="light-beam beam-4"></div>
        </div>
        <div class="hero-title-container">
            <h1 class="hero-title">
                <span class="rose-pink-text">LA ROSE</span> <span class="text-white">NOIRE</span>
            </h1>
            <p class="hero-subtitle">35th Anniversary</p>
        </div>
    </section>

    <?php
    $prizes = getPrizeRoundsWithWeights();
    ?>
    <footer class="live-ticker">
        <div class="ticker-wrapper" id="ticker-content">
            <?php foreach ($prizes as $p): ?>
                <div class="ticker-item">
                    <div class="dot"></div>
                    <span><?= htmlspecialchars($p['title']) ?></span>
                    <span class="dept"><?= $p['winners_count'] ?>x Available</span>
                </div>
            <?php endforeach; ?>
            <!-- Repeat for seamless loop if catalog is short -->
            <?php if (count($prizes) < 10): ?>
                <?php foreach ($prizes as $p): ?>
                    <div class="ticker-item">
                        <div class="dot"></div>
                        <span><?= htmlspecialchars($p['title']) ?></span>
                        <span class="dept"><?= $p['winners_count'] ?>x Available</span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </footer>

    <div id="winner-overlay">
        <span class="section-tag">Grand Celebration</span>
        <h3>Winner of <span id="overlay-prize-title" class="text-gold-primary italic">...</span></h3>

        <div id="winners-list" class="winners-container">
            <!-- Winners will be injected here -->
        </div>

        <!-- Continue Raffle button removed: controlled by Admin -->
    </div>

    <div id="credits-overlay">
        <div id="credits-content">
            <!-- Injected credits -->
        </div>
    </div>

    <div id="flash" class="flash-effect"></div>

    <!-- Scripts -->
    <script async src="https://unpkg.com/es-module-shims@1.8.0/dist/es-module-shims.js"></script>
    <script type="importmap">
    {
        "imports": {
            "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
            "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
        }
    }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <!-- Three.js Visuals -->
    <script type="module">
        import * as THREE from 'three';

        // --- Confetti Background ---
        const canvas = document.getElementById('confetti-canvas');
        if (canvas) {
            const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(window.devicePixelRatio);

            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.z = 5;

            // Particles
            const geometry = new THREE.PlaneGeometry(0.1, 0.1);
            const particles = [];
            const colors = [0xFFD700, 0xFFFFFF, 0x8B0000, 0xB8860B];

            for (let i = 0; i < 400; i++) {
                const material = new THREE.MeshBasicMaterial({
                    color: colors[Math.floor(Math.random() * colors.length)],
                    side: THREE.DoubleSide
                });
                const mesh = new THREE.Mesh(geometry, material);
                mesh.position.set(
                    (Math.random() - 0.5) * 15,
                    (Math.random() - 0.5) * 15,
                    (Math.random() - 0.5) * 10
                );
                mesh.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, Math.random() * Math.PI);
                scene.add(mesh);

                const baseSpeed = 0.01 + Math.random() * 0.03;
                particles.push({
                    mesh,
                    baseSpeed: baseSpeed,
                    speed: baseSpeed,
                    rotSpeed: 0.02 + Math.random() * 0.05
                });
            }

            function animate() {
                requestAnimationFrame(animate);
                particles.forEach(p => {
                    p.mesh.position.y -= p.speed;
                    p.mesh.rotation.x += p.rotSpeed;
                    p.mesh.rotation.y += p.rotSpeed;
                    if (p.mesh.position.y < -7) p.mesh.position.y = 7;
                });
                renderer.render(scene, camera);
            }
            animate();

            window.addEventListener('resize', () => {
                camera.aspect = window.innerWidth / window.innerHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(window.innerWidth, window.innerHeight);
            });

            // Expose a simple burst function used by main logic
            window.triggerConfetti = () => {
                particles.forEach(p => {
                    p.speed = p.baseSpeed * 8; // Reset to a multiple of BASE speed, not current
                    setTimeout(() => p.speed = p.baseSpeed, 2000);
                });
            };
        }
    </script>

    <!-- Main Logic -->
    <script>
        // --- Logic Script ---

        let participantNames = [];
        let participantDepts = [];
        fetch('api.php', { method: 'POST', body: new URLSearchParams({ action: 'get_participants_list' }) })
            .then(res => res.json())
            .then(data => {
                if (data.data) {
                    participantNames = data.data.map(p => p.name);
                    participantDepts = [...new Set(data.data.map(p => p.department))];
                }
            })
            .catch(console.error);

        // 2. Polling for State
        let localState = {
            timestamp: 0,
            is_showing: false,
            is_credits: false
        };

        function checkRaffleState() {
            fetch('api.php', {
                method: 'POST',
                body: new URLSearchParams({ action: 'get_state' })
            })
                .then(res => res.json())
                .then(serverState => {
                    if (!serverState) return;

                    // Credits logic
                    const isCredits = (serverState.show_credits === true || serverState.show_credits === "true");
                    if (isCredits && !localState.is_credits) {
                        localState.is_credits = true;
                        if (localState.is_showing) hideOverlay(); // Hide winner overlay if open
                        showCreditsScene();
                    } else if (!isCredits && localState.is_credits) {
                        localState.is_credits = false;
                        hideCreditsScene();
                    }

                    // Drawing logic (only if credits are not playing, or just handle normally)
                    if (!isCredits) {
                        const isDrawing = (serverState.is_drawing === true || serverState.is_drawing === "true");

                        if (!isDrawing) {
                            if (localState.is_showing) {
                                hideOverlay();
                            }
                            return;
                        }

                        const isNewDraw = (serverState.timestamp && serverState.timestamp !== localState.timestamp);

                        if (isNewDraw) {
                            console.log("New Draw Detected!", serverState);
                            localState.timestamp = serverState.timestamp;
                            showOverlay(serverState);
                        }
                    }
                })
                .catch(err => console.error("Poll Error:", err));
        }

        /* startSuspenseSequence removed */

        function showOverlay(state) {
            const overlay = document.getElementById('winner-overlay');
            const winnersList = document.getElementById('winners-list');
            const title = document.getElementById('overlay-prize-title');

            if (state.current_prize) {
                title.innerText = state.current_prize.title || "Prize";
            }

            winnersList.innerHTML = '';
            const winners = state.current_winners || [];
            if (winners.length === 0) {
                localState.is_showing = false;
                return;
            }

            winnersList.setAttribute('data-count', winners.length);

            // Show Overlay
            localState.is_showing = true;
            gsap.killTweensOf(overlay); // Prevent hide-animation from finishing and closing overlay

            overlay.style.display = 'flex';
            overlay.style.opacity = '1';

            gsap.fromTo(overlay, { opacity: 0, scale: 1.1 }, { opacity: 1, scale: 1, duration: 1, ease: "power4.out" });

            // Create Cards 
            winners.forEach((winner, index) => {
                const card = document.createElement('div');
                card.className = 'winner-card';
                card.innerHTML = `
                    <div class="winner-icon"><i class="fa-solid fa-crown"></i></div>
                    <div class="winner-name" id="winner-name-${index}">---</div>
                    <div class="winner-dept" id="winner-dept-${index}">---</div>
                `;
                winnersList.appendChild(card);

                gsap.from(card, {
                    y: 100,
                    opacity: 0,
                    duration: 0.8,
                    delay: 0.5 + (index * 0.2),
                    ease: "expo.out"
                });

                // Slot machine for individual card
                let deptRevealed = false;
                let nameRevealed = false;
                const cardInterval = setInterval(() => {
                    const nameEl = document.getElementById(`winner-name-${index}`);
                    const deptEl = document.getElementById(`winner-dept-${index}`);
                    if (!nameEl || !deptEl) return;

                    if (!deptRevealed && participantDepts.length > 0) {
                        deptEl.innerText = participantDepts[Math.floor(Math.random() * participantDepts.length)];
                    }
                    if (!nameRevealed && participantNames.length > 0) {
                        nameEl.innerText = participantNames[Math.floor(Math.random() * participantNames.length)];
                    }
                }, 60);

                // Reveal Dept
                setTimeout(() => {
                    deptRevealed = true;
                    const deptEl = document.getElementById(`winner-dept-${index}`);
                    if (deptEl) {
                        deptEl.innerText = winner.department;
                        deptEl.style.color = '#fff';
                        gsap.fromTo(deptEl, { scale: 1.3, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.4 });
                    }
                }, 1500 + (index * 400));

                // Reveal Name
                setTimeout(() => {
                    nameRevealed = true;
                    clearInterval(cardInterval);
                    const nameEl = document.getElementById(`winner-name-${index}`);
                    if (nameEl) {
                        nameEl.innerText = winner.name;
                        nameEl.style.textShadow = '0 0 30px var(--rose-pink)';
                        gsap.fromTo(nameEl, { scale: 2, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.6, ease: "back.out(1.7)" });
                        if (window.triggerConfetti) window.triggerConfetti();
                    }
                }, 3000 + (index * 400));
            });
        }

        function hideOverlay() {
            const overlay = document.getElementById('winner-overlay');
            gsap.to(overlay, {
                opacity: 0,
                scale: 0.95,
                duration: 0.5,
                onComplete: () => {
                    overlay.style.display = 'none';
                    localState.is_showing = false;
                }
            });
        }

        let creditsTimeline = null;

        function showCreditsScene() {
            const overlay = document.getElementById('credits-overlay');
            const content = document.getElementById('credits-content');
            
            overlay.style.display = 'block';
            gsap.to(overlay, { opacity: 1, duration: 1.5 });

            content.innerHTML = `
                <div class="flex flex-col items-center justify-center h-screen opacity-50">
                    <i class="fas fa-circle-notch fa-spin text-4xl mb-4 text-gold-primary"></i>
                    <p class="uppercase tracking-widest text-xs font-tenor text-gold-primary">Fetching Honors Roll...</p>
                </div>
            `;

            fetch('api.php', {
                method: 'POST',
                body: new URLSearchParams({ action: 'get_all_winners' })
            })
            .then(res => res.json())
            .then(data => {
                if (Object.keys(data).length === 0) {
                    content.innerHTML = `<div class="credit-title">No Winners Recorded</div>`;
                    return;
                }

                let html = `<div class="credit-title">Winners Roll</div>`;

                for (const [prize, winners] of Object.entries(data)) {
                    let groupClass = 'small';
                    if (winners.length > 50) groupClass = 'massive';
                    else if (winners.length > 20) groupClass = 'large';
                    else if (winners.length > 4) groupClass = 'medium';

                    html += `
                        <div class="credit-section">
                            <h2 class="credit-prize">${prize}</h2>
                            <div class="credit-winners-group ${groupClass}">
                    `;
                    winners.forEach(w => {
                        html += `
                            <div class="credit-winner">
                                <div class="credit-name">${w.name}</div>
                                <div class="credit-dept">${w.department}</div>
                            </div>
                        `;
                    });
                    html += `
                            </div>
                        </div>`;
                }

                html += `<div class="credit-footer">Thank you for playing</div>`;
                
                content.innerHTML = html;

                // Animate
                if (creditsTimeline) creditsTimeline.kill();
                
                // We want the content to start below the screen and move up
                gsap.set(content, { y: 0 }); // reset
                const totalHeight = content.scrollHeight;
                const windowHeight = window.innerHeight;
                
                // Calculate duration based on height to keep speed somewhat constant, capped at 120s
                const duration = Math.min(120, Math.max(25, totalHeight / windowHeight * 10));

                creditsTimeline = gsap.timeline({ defaults: { ease: "none" } });
                
                // Scroll the entire container up smoothly
                creditsTimeline.to(content, {
                    y: -(totalHeight + windowHeight),
                    duration: duration,
                });

                // Add a gentle floating animation to the individual sections to make it more "creative"
                const sections = content.querySelectorAll('.credit-section, .credit-title, .credit-footer');
                sections.forEach((sec, index) => {
                    // Start them slightly faded and tilted back
                    gsap.set(sec, { opacity: 0.2, rotationX: 15, scale: 0.9 });
                    
                    // As they move up (which is handled by the parent container movement),
                    // we'll just run a slow, continuous animation on the children to make them feel alive
                    gsap.to(sec, {
                        opacity: 1,
                        rotationX: 0,
                        scale: 1,
                        duration: 3,
                        delay: index * 1.5, // staggered entrance feel
                        ease: "power2.out",
                        repeat: -1,
                        yoyo: true, // create a subtle breathing effect
                        repeatDelay: duration
                    });
                });
            })
            .catch(console.error);
        }

        // ... Previous code remains ...
        function hideCreditsScene() {
            const overlay = document.getElementById('credits-overlay');
            if (creditsTimeline) {
                creditsTimeline.kill(); // stop scrolling
            }
            gsap.to(overlay, {
                opacity: 0,
                duration: 1,
                onComplete: () => {
                    overlay.style.display = 'none';
                    document.getElementById('credits-content').innerHTML = ''; // Clear memory
                }
            });
        }
        // ... Next code remains ...

        /* window.closeWinner removed: reveal state managed remotely */

        // Start Polling
        setInterval(checkRaffleState, 1000);
        checkRaffleState(); // Initial check
    </script>
</body>

</html>