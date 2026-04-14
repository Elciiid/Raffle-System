<?php
// Raffle-35th/index.php - Raffle Controller with Modern Clean Tech Store Aesthetic
require_once __DIR__ . '/connection/database.php';
// session_start() handled inside database.php

// Simple login check (mimicking parent logic)
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: /login.php");
    exit;
}

$prizeRounds = getPrizeRoundsWithWeights();
$totalCount = getTotalEmployeeCount();
$eligibleCount = getEligibleEmployeeCount();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>35th Anniversary Raffle | Tech Controller</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #1a1a1a;
            overflow-x: hidden;
        }

        .tech-bg {
            background:
                radial-gradient(circle at 0% 0%, rgba(255, 255, 255, 1) 0%, rgba(243, 244, 246, 1) 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.04);
            border-radius: 20px;
        }

        .premium-btn {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .premium-btn:hover {
            border-color: #1a1a1a;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .premium-btn:active {
            transform: scale(0.98);
        }

        .prize-3d-wrap {
            perspective: 1000px;
        }

        .prize-3d-card {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .prize-3d-card:hover {
            transform: rotateY(10deg) rotateX(5deg);
        }

        .input-tech {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 0.9rem;
            width: 100%;
            transition: all 0.2s;
        }

        .input-tech:focus {
            outline: none;
            border-color: #1a1a1a;
            background: #ffffff;
        }

        .sidebar-item {
            cursor: pointer;
            transition: all 0.3s;
        }

        .sidebar-item:hover {
            background: rgba(0, 0, 0, 0.03);
            border-radius: 12px;
        }

        .sidebar-item.active {
            background: #1a1a1a;
            color: #ffffff;
            border-radius: 12px;
        }

        /* Percentage Badge */
        .percentage-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            background: #f1f5f9;
        }
    </style>
</head>

<body class="tech-bg h-screen overflow-hidden">
    <!-- Reward Addition Modal -->
    <div id="rewardModal"
        class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div id="rewardModalContent" class="bg-white rounded-3xl w-full max-w-xl p-10 shadow-2xl overflow-hidden">
            <div class="flex justify-between items-center mb-8 border-b border-gray-100 pb-4">
                <h3 class="text-xl font-bold text-gray-800">New Catalog Entry</h3>
                <button onclick="closeRewardModal()" class="text-gray-400 hover:text-black transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="newRewardForm" class="grid grid-cols-2 gap-6">
                <div class="col-span-2 space-y-2">
                    <label class="text-[11px] font-bold uppercase text-gray-500">Catalog Title</label>
                    <input type="text" name="title" class="input-tech w-full" placeholder="e.g., UHD SMART TV" required>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-bold uppercase text-gray-500">Subtitle / Model</label>
                    <input type="text" name="subtitle" class="input-tech w-full" placeholder="e.g., 55' OLED Series G3">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-bold uppercase text-gray-500">Prize Type</label>
                    <input type="text" name="prize_type" class="input-tech w-full" placeholder="e.g., Grand Prize"
                        value="Raffle Item">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-bold uppercase text-gray-500">Initial Stock</label>
                    <input type="number" name="winners_count" class="input-tech w-full" value="1" min="1">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-bold uppercase text-gray-500">Draw Speed</label>
                    <input type="number" name="simultaneous_winners" class="input-tech w-full" value="1" min="1">
                </div>
                <div class="col-span-2 flex items-center gap-3 py-2">
                    <label class="relative inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="allow_repeat_wins" class="sr-only peer">
                        <div class="w-12 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer 
                            peer-checked:after:translate-x-full peer-checked:after:border-white 
                            after:content-[''] after:absolute after:top-[2px] after:left-[2px] 
                            after:bg-white after:border-gray-300 after:border after:rounded-full 
                            after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 
                            border border-gray-200"></div>
                        <span
                            class="ml-3 text-[11px] font-bold uppercase text-gray-500 group-hover:text-blue-600 transition-colors">Authorize
                            Recursive Draws</span>
                    </label>
                </div>

                <div class="col-span-2 pt-6 grid grid-cols-2 gap-4">
                    <button type="button"
                        class="bg-blue-600 text-white py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-blue-700 transition-all shadow-lg shadow-blue-200"
                        onclick="submitNewReward()">
                        Confirm Entry
                    </button>
                    <button type="button"
                        class="bg-gray-100 text-gray-600 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-gray-200 transition-all"
                        onclick="closeRewardModal()">
                        Abort
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-80 glass-card m-4 flex flex-col p-6 overflow-hidden">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h1 class="font-extrabold text-xl tracking-tighter">LAB 35</h1>
                    <p class="text-[10px] font-medium text-gray-400 uppercase tracking-widest">Raffle Control</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto pr-2 space-y-2">
                <p class="text-[11px] font-bold text-gray-400 uppercase mb-4 px-2 tracking-widest">Prize Collection</p>
                <?php foreach ($prizeRounds as $round): ?>
                    <div class="sidebar-item p-4 border border-transparent flex justify-between items-center group relative overflow-hidden"
                        onclick="selectRound(<?= $round['id'] ?>)" id="round-nav-<?= $round['id'] ?>">
                        <div class="z-10">
                            <h3 class="font-bold text-sm">
                                <?= htmlspecialchars($round['title']) ?>
                            </h3>
                            <p class="text-[11px] opacity-60">
                                <?= htmlspecialchars($round['subtitle']) ?>
                            </p>
                        </div>
                        <div class="text-right z-10">
                            <span class="text-xs font-bold">
                                <?= $round['winners_count'] ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </nav>

            <div class="mt-10 pt-6 border-t border-gray-100">
                <button
                    class="premium-btn w-full py-4 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2"
                    onclick="addNewRound()">
                    <i class="fas fa-plus"></i> New Catalog Item
                </button>
            </div>
        </div>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col p-4 overflow-hidden">
            <!-- Top Bar -->
            <div class="flex justify-between items-center px-4 mb-6">
                <div class="flex gap-10">
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Stock</p>
                        <p class="text-2xl font-black italic tracking-tighter">
                            <?= $totalCount ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Available</p>
                        <p class="text-2xl font-black italic tracking-tighter text-blue-600">
                            <?= $eligibleCount ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Allocated</p>
                        <p class="text-2xl font-black italic tracking-tighter text-emerald-500">
                            <?= $totalCount - $eligibleCount ?>
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="premium-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest"
                        onclick="window.open('display.php', '_blank')">
                        <i class="fas fa-external-link-alt mr-2"></i> View Display
                    </button>
                    <button
                        class="bg-red-50 text-red-600 border border-red-100 px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all shadow-sm"
                        onclick="resetRaffle()">
                        <i class="fas fa-redo-alt mr-2"></i> Reset Session
                    </button>
                    <a href="../lottery.php"
                        class="premium-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-widest">
                        <i class="fas fa-arrow-left mr-2"></i> Legacy Mode
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div id="roundEditor" class="hidden flex-1 overflow-y-auto pr-2">
                <div class="grid grid-cols-12 gap-6">
                    <!-- Prize Preview -->
                    <div class="col-span-12 lg:col-span-5 h-full">
                        <div class="glass-card p-10 h-full flex flex-col items-center justify-center prize-3d-wrap">
                            <div class="prize-3d-card relative w-64 h-64 flex items-center justify-center">
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-gray-100 to-white rounded-full blur-3xl opacity-50">
                                </div>
                                <div id="prizeImage" class="relative z-10 text-8xl transition-all duration-700">
                                    <i class="fas fa-tv text-gray-800"></i>
                                </div>
                            </div>
                            <div class="text-center mt-12">
                                <h2 id="previewTitle" class="text-3xl font-black tracking-tighter uppercase">--</h2>
                                <p id="previewSubtitle" class="text-gray-400 font-medium tracking-wide">Select a prize
                                    to edit</p>
                            </div>
                        </div>
                    </div>

                    <!-- Editor Form -->
                    <div class="col-span-12 lg:col-span-7 flex flex-col gap-6 overflow-hidden pr-2 h-full">
                        <div class="glass-card p-8 h-auto overflow-y-auto custom-scroll">
                            <div class="flex justify-between items-center mb-8 border-b border-gray-100 pb-4">
                                <h3 class="text-[11px] font-bold uppercase tracking-[0.4em] text-gray-500">
                                    Configuration Detai<span onclick="toggleProbabilityMatrix()">l</span>s
                                </h3>
                                <button type="button"
                                    class="text-[10px] font-bold uppercase tracking-widest text-red-300 hover:text-red-500 transition-colors flex items-center gap-2"
                                    onclick="deleteRound()">
                                    <i class="fas fa-trash-alt"></i> Delete Round
                                </button>
                            </div>
                            <form id="prizeForm" class="grid grid-cols-2 gap-x-8 gap-y-8">
                                <input type="hidden" name="id" id="editId">
                                <div class="col-span-2 space-y-2">
                                    <label class="text-[11px] font-bold uppercase text-gray-500">Catalog Title</label>
                                    <input type="text" name="title" id="editTitle" class="input-tech"
                                        placeholder="e.g., UHD SMART TV">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold uppercase text-gray-500">Subtitle /
                                        Model</label>
                                    <input type="text" name="subtitle" id="editSubtitle" class="input-tech"
                                        placeholder="e.g., 55' OLED Series G3">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold uppercase text-gray-500">Prize Type</label>
                                    <input type="text" name="prize_type" id="editPrizeType" class="input-tech"
                                        placeholder="e.g., Minor Prize">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold uppercase text-gray-500">Units in Stock</label>
                                    <input type="number" name="winners_count" id="editWinners" class="input-tech"
                                        value="1">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[11px] font-bold uppercase text-gray-500">Draw Speed</label>
                                    <input type="number" name="simultaneous_winners" id="editSimult" class="input-tech"
                                        value="1">
                                </div>
                                <div class="col-span-2 flex items-center gap-3 py-2">
                                    <label class="relative inline-flex items-center cursor-pointer group">
                                        <input type="checkbox" name="allow_repeat_wins" id="editRepeat"
                                            class="sr-only peer">
                                        <div class="w-12 h-6 bg-gray-100 peer-focus:outline-none rounded-full peer 
                                            peer-checked:after:translate-x-full peer-checked:after:border-white 
                                            after:content-[''] after:absolute after:top-[2px] after:left-[2px] 
                                            after:bg-white after:border-gray-300 after:border after:rounded-full 
                                            after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 
                                            border border-gray-200"></div>
                                        <span
                                            class="ml-3 text-[11px] font-bold uppercase text-gray-500 group-hover:text-blue-600 transition-colors">
                                            Allow Repeat Participation
                                        </span>
                                    </label>
                                </div>

                                <div class="col-span-2 pt-2 hidden">
                                    <button type="button" id="toggleProbBtn" onclick="toggleProbabilityMatrix()"
                                        class="text-[11px] font-bold uppercase tracking-widest text-blue-600 hover:text-black transition-all flex items-center gap-2">
                                        <i class="fas fa-sliders-h"></i> Probability Calibration
                                    </button>
                                </div>
                            </form>

                            <!-- Probability Matrix Container (Inside Card) -->
                            <div id="probMatrixContainer" class="hidden mt-10 border-t border-gray-100 pt-8">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gray-400">
                                        Probability Calibration (Chances)
                                    </h3>
                                    <button type="button" onclick="toggleProbabilityMatrix()"
                                        class="text-gray-400 hover:text-black transition-colors">
                                        <i class="fas fa-times text-[10px]"></i>
                                    </button>
                                </div>

                                <div class="grid grid-cols-3 gap-6">
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between">
                                            <label
                                                class="text-[10px] font-bold uppercase text-gray-400">Production</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-gray-100 text-[10px] font-mono text-right focus:outline-none focus:border-black"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_production" id="editWeightProd" min="0.1"
                                            max="10.0" step="0.1" value="1.0"
                                            class="w-full accent-black h-1 bg-gray-100 rounded-lg appearance-none cursor-pointer"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between">
                                            <label class="text-[10px] font-bold uppercase text-gray-400">IT Dept</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-gray-100 text-[10px] font-mono text-right focus:outline-none focus:border-black"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_it" id="editWeightIT" min="0.1" max="1000.0"
                                            step="0.1" value="1.0"
                                            class="w-full accent-black h-1 bg-gray-100 rounded-lg appearance-none cursor-pointer"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between">
                                            <label class="text-[10px] font-bold uppercase text-gray-400">Gen
                                                Office</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-gray-100 text-[10px] font-mono text-right focus:outline-none focus:border-black"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_office" id="editWeightOffice" min="0.1"
                                            max="1000.0" step="0.1" value="1.0"
                                            class="w-full accent-black h-1 bg-gray-100 rounded-lg appearance-none cursor-pointer"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto glass-card p-6 flex gap-4">
                            <button type="button"
                                class="bg-black text-white px-8 py-4 rounded-xl flex-1 font-bold text-xs uppercase tracking-widest shadow-xl shadow-black/10"
                                onclick="saveRound()">
                                <i class="fas fa-save mr-2"></i> Sync Specifications
                            </button>
                            <button id="drawBtn" type="button"
                                class="bg-blue-600 text-white px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition-all"
                                onclick="startDraw()">
                                Authorize Draw <i class="fas fa-play ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="flex-1 flex flex-col items-center justify-center opacity-40">
                <i class="fas fa-cube text-8xl mb-6"></i>
                <p class="font-bold uppercase tracking-[0.3em] text-xs">Catalog Offline</p>
                <p class="text-sm mt-2">Select a prize round from the sidebar to begin</p>
            </div>
        </div>
    </div>

    <script>
        const rounds = <?= json_encode($prizeRounds) ?>;
        let selectedRoundId = null;

        function updateWeightSync(input, targetType) {
            const parent = input.closest('.weight-group');
            if (targetType === 'range') {
                parent.querySelector('input[type="range"]').value = input.value;
            } else {
                parent.querySelector('.weight-input').value = parseFloat(input.value).toFixed(1);
            }
        }

        function selectRound(id) {
            selectedRoundId = id;
            sessionStorage.setItem('selectedRaffleRound', id);
            const round = rounds.find(r => r.id == id);

            // UI navigation
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            document.getElementById(`round-nav-${id}`).classList.add('active');

            // Show editor
            document.getElementById('emptyState').classList.add('hidden');
            document.getElementById('roundEditor').classList.remove('hidden');

            // Fill Form
            document.getElementById('editId').value = round.id;
            document.getElementById('editTitle').value = round.title;
            document.getElementById('editSubtitle').value = round.subtitle;
            document.getElementById('editPrizeType').value = round.prize_type || 'Raffle Item';
            document.getElementById('editWinners').value = round.winners_count;
            document.getElementById('editSimult').value = round.simultaneous_winners;
            document.getElementById('editRepeat').checked = round.allow_repeat_wins == 1;

            // Weights
            document.getElementById('editWeightProd').value = round.weight_production;
            document.getElementById('editWeightIT').value = round.weight_it;
            document.getElementById('editWeightOffice').value = round.weight_office;

            document.querySelectorAll('.weight-input').forEach(ni => {
                const group = ni.closest('.weight-group');
                if (group) {
                    const range = group.querySelector('input[type="range"]');
                    ni.value = parseFloat(range.value).toFixed(1);
                }
            });

            // Preview
            document.getElementById('previewTitle').innerText = round.title;
            document.getElementById('previewSubtitle').innerText = round.subtitle;

            // Icon logic based on title keywords
            const iconEl = document.querySelector('#prizeImage i');
            iconEl.className = 'fas text-gray-800';
            const title = round.title.toLowerCase();
            if (title.includes('tv') || title.includes('monitor')) iconEl.classList.add('fa-tv');
            else if (title.includes('phone')) iconEl.classList.add('fa-mobile-alt');
            else if (title.includes('fridge') || title.includes('refrigerator')) iconEl.classList.add('fa-snowflake');
            else if (title.includes('washing')) iconEl.classList.add('fa-soap');
            else if (title.includes('aircon')) iconEl.classList.add('fa-wind');
            else if (title.includes('cash')) iconEl.classList.add('fa-money-bill-wave');
            else iconEl.classList.add('fa-box-open');

            gsap.fromTo('#prizeImage', { rotateY: 360 }, { rotateY: 0, duration: 1, ease: "power2.out" });
            gsap.fromTo('#prizeForm', { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.5 });
        }

        function toggleProbabilityMatrix() {
            const container = document.getElementById('probMatrixContainer');
            const btn = document.getElementById('toggleProbBtn');
            const isHidden = container.classList.contains('hidden');

            if (isHidden) {
                container.classList.remove('hidden');
                btn.classList.add('opacity-0', 'pointer-events-none');
                gsap.from(container, { y: 20, opacity: 0, duration: 0.4, ease: "back.out(1.7)" });
            } else {
                gsap.to(container, {
                    y: 20, opacity: 0, duration: 0.3, onComplete: () => {
                        container.classList.add('hidden');
                        container.style.opacity = 1;
                        container.style.transform = "none";
                        btn.classList.remove('opacity-0', 'pointer-events-none');
                    }
                });
            }
        }

        function saveRound() {
            const formData = new FormData(document.getElementById('prizeForm'));
            // Collect matrix fields manually
            document.querySelectorAll('#probMatrixContainer input').forEach(input => {
                formData.append(input.name, input.value);
            });
            formData.append('action', 'save_round');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        }

        function startDraw() {
            if (!confirm('Authorize this draw across the network?')) return;

            const btn = document.getElementById('drawBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';

            const formData = new FormData();
            formData.append('action', 'draw_winner');
            formData.append('round_id', selectedRoundId);

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        btn.innerHTML = 'Authorized <i class="fas fa-check ml-2"></i>';
                        btn.classList.replace('bg-blue-600', 'bg-emerald-600');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        alert('Error: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = 'Authorize Draw <i class="fas fa-play ml-2"></i>';
                    }
                });
        }

        function resetRaffle() {
            if (!confirm('CRITICAL: This will reset all raffle data and eligibility. Proceed?')) return;

            const formData = new FormData();
            formData.append('action', 'reset_lottery');

            fetch('api.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) location.reload();
                });
        }

        function deleteRound() {
            if (!confirm('Are you sure you want to delete this prize? This cannot be undone.')) return;

            const formData = new FormData();
            formData.append('action', 'delete_round');
            formData.append('id', selectedRoundId);

            fetch('api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        sessionStorage.removeItem('selectedRaffleRound');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        }

        function addNewRound() {
            document.getElementById('rewardModal').classList.remove('hidden');
            gsap.fromTo('#rewardModalContent', { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.4, ease: "back.out(1.7)" });
        }

        function closeRewardModal() {
            gsap.to('#rewardModalContent', {
                scale: 0.8, opacity: 0, duration: 0.3, onComplete: () => {
                    document.getElementById('rewardModal').classList.add('hidden');
                }
            });
        }

        function submitNewReward() {
            const formData = new FormData(document.getElementById('newRewardForm'));
            formData.append('action', 'save_round');

            fetch('api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        }
        window.onload = () => {
            const lastSessionId = sessionStorage.getItem('selectedRaffleRound');
            if (lastSessionId) {
                selectRound(lastSessionId);
            }
        };
    </script>
</body>

</html>