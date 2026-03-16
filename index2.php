<?php
// Raffle-35th/index2.php - Raffle Controller with Grand Celebration Aesthetic
session_start();
require_once 'db_config.php';

// Simple login check (mimicking parent logic)
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

$stateFile = 'raffle_state.json';
$state = file_exists($stateFile) ? json_decode(file_get_contents($stateFile), true) : [];
$isDrawing = $state['is_drawing'] ?? false;
$source = $state['participant_source'] ?? 'master';

$prizeRounds = getPrizeRoundsWithWeights();
$totalCount = getTotalEmployeeCount($source);
$eligibleCount = getEligibleEmployeeCount($source);
$wonCount = $totalCount - $eligibleCount;
if ($wonCount < 0)
    $wonCount = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>35th Anniversary Raffle | Grand Controller</title>
    <!-- CSS & Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Tenor+Sans&family=Cormorant+Garamond:wght@300;400;600;700&family=Outfit:wght@300;400;600;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold-primary': '#D4AF37',
                        'gold-dark': '#996515',
                        'gold-light': '#F3E5AB',
                        'rose-pink': '#E9508F',
                        'party-dark': '#050505',
                    }
                }
            }
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-dark: #996515;
            --rose-pink: #E9508F;
            --party-bg: #050505;
            --glass-bg: rgba(10, 10, 10, 0.7);
            --text-gold: #f3cf7a;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--party-bg);
            color: #fff;
            background-image:
                radial-gradient(circle at 10% 10%, rgba(233, 80, 143, 0.08), transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(212, 175, 55, 0.1), transparent 40%),
                radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
            opacity: 0.2;
            pointer-events: none;
            z-index: 0;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 24px;
        }

        .sidebar-item {
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 16px;
            border-left: 2px solid transparent;
        }

        .sidebar-item:hover {
            background: rgba(233, 80, 143, 0.05);
            padding-left: 1.5rem;
            border-left-color: var(--rose-pink);
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(233, 80, 143, 0.1), transparent);
            border-left-color: var(--rose-pink);
            padding-left: 1.5rem;
        }

        .premium-btn {
            background: transparent;
            border: 1px solid var(--rose-pink);
            color: var(--rose-pink);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
        }

        .premium-btn:hover {
            background: var(--rose-pink);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(233, 80, 143, 0.3);
        }

        .gold-glow {
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.3), 0 0 20px rgba(233, 80, 143, 0.2);
        }

        .pink-glow {
            text-shadow: 0 0 15px rgba(233, 80, 143, 0.5);
        }

        .input-gold {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 12px;
            padding: 10px 16px;
            color: #fff;
            transition: all 0.3s;
        }

        .input-gold:focus {
            outline: none;
            border-color: var(--rose-pink);
            background: rgba(255, 255, 255, 0.07);
            box-shadow: 0 0 15px rgba(233, 80, 143, 0.2);
        }

        .action-button-draw {
            background: linear-gradient(135deg, var(--gold-dark), var(--gold-primary), var(--rose-pink));
            background-size: 200% auto;
            color: #fff;
            border: none;
            font-weight: 950;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .action-button-draw:hover {
            background-position: right center;
            transform: scale(1.02) translateY(-2px);
            box-shadow: 0 15px 40px rgba(233, 80, 143, 0.3);
        }

        .action-button-draw::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            transition: 0.6s;
        }

        .action-button-draw:hover::before {
            left: 100%;
        }

        .action-button-draw:hover {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
            background: linear-gradient(135deg, var(--gold-primary), #fff);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gold-dark);
            border-radius: 10px;
        }
    </style>
</head>

<body class="h-screen overflow-hidden">
    <!-- Reward Addition Modal -->
    <div id="rewardModal"
        class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-md p-4">
        <div id="rewardModalContent" class="glass-card w-full max-w-2xl p-10 overflow-hidden">
            <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-6">
                <h3 class="text-xl font-bold gold-glow uppercase tracking-tighter"
                    style="font-family: 'Cormorant Garamond', serif;">New Discovery Configuration</h3>
                <button onclick="closeRewardModal()" class="text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="newRewardForm" class="grid grid-cols-2 gap-8">
                <div class="col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Target Reward
                        Designation</label>
                    <input type="text" name="title" class="input-gold w-full" placeholder="e.g., PREMIUM SMART TV"
                        required>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Descriptor / Model
                        Identification</label>
                    <input type="text" name="subtitle" class="input-gold w-full"
                        placeholder="e.g., 65-inch UHD Crystal Display">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Prize
                        Classification</label>
                    <input type="text" name="prize_type" class="input-gold w-full" placeholder="e.g., Major Prize"
                        value="Raffle Item">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Inventory
                        Quota</label>
                    <input type="number" name="winners_count" class="input-gold w-full" value="1" min="1">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Release per
                        Pulse</label>
                    <input type="number" name="simultaneous_winners" class="input-gold w-full" value="1" min="1">
                </div>
                <div class="col-span-2 flex items-center gap-3 py-4">
                    <label class="relative inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="allow_repeat_wins" class="sr-only peer">
                        <div class="w-14 h-7 bg-white/5 peer-focus:outline-none rounded-full peer 
                            peer-checked:after:translate-x-[28px] peer-checked:after:border-white 
                            after:content-[''] after:absolute after:top-[4px] after:left-[4px] 
                            after:bg-gray-600 after:border-gray-300 after:border after:rounded-full 
                            after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-primary 
                            border border-white/10 group-hover:border-gold-primary/30 shadow-inner"></div>
                        <span
                            class="ml-4 text-[10px] font-black uppercase text-gray-500 group-hover:text-gold-primary peer-checked:text-gold-primary transition-colors tracking-widest">
                            Authorize Recursive Engagement
                        </span>
                    </label>
                </div>

                <div class="col-span-2 pt-6 grid grid-cols-2 gap-4">
                    <button type="button" class="premium-btn py-4 rounded-xl" onclick="submitNewReward()">
                        <i class="fas fa-check-circle mr-2"></i> Confirm Configuration
                    </button>
                    <button type="button"
                        class="bg-white/5 text-gray-400 py-4 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-white/10 transition-all"
                        onclick="closeRewardModal()">
                        Abort Entry
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="flex h-screen p-4 gap-4 overflow-hidden">
        <!-- Sidebar -->
        <div class="w-80 glass-card flex flex-col p-6 overflow-hidden">
            <div class="mb-10 text-center">
                <h1 class="font-bold text-4xl tracking-tighter" style="font-family: 'Cormorant Garamond', serif;">
                    <span style="color: var(--rose-pink)">LA ROSE</span> <span class="gold-glow text-white">NOIRE</span>
                </h1>
                <p class="text-[10px] font-bold text-gold-primary uppercase tracking-[0.5em] opacity-80 mt-2"
                    style="font-family: 'Tenor Sans', sans-serif;">35th
                    Anniversary
                </p>
            </div>

            <nav class="flex-1 overflow-y-auto pr-2 custom-scroll space-y-3">
                <p class="text-[11px] font-black text-gold-dark uppercase mb-4 px-2 tracking-[0.2em]">Prize Catalog</p>
                <?php foreach ($prizeRounds as $round): ?>
                    <div class="sidebar-item p-4 border border-transparent flex justify-between items-center group relative overflow-hidden"
                        onclick="selectRound(<?= $round['id'] ?>)" id="round-nav-<?= $round['id'] ?>">
                        <div class="z-10">
                            <h3 class="font-bold text-sm tracking-wide">
                                <?= htmlspecialchars($round['title']) ?>
                            </h3>
                            <p class="text-[11px] text-gray-400">
                                <?= htmlspecialchars($round['subtitle']) ?>
                            </p>
                        </div>
                        <div class="text-right z-10">
                            <span class="text-xs font-black text-gold-primary">
                                x
                                <?= $round['winners_count'] ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </nav>

            <div class="mt-8 pt-6 border-t border-white/5">
                <button class="premium-btn w-full py-4 rounded-xl flex items-center justify-center gap-2 text-[10px]"
                    onclick="addNewRound()">
                    <i class="fas fa-plus"></i> Add New Reward
                </button>
            </div>
        </div>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col gap-4 overflow-visible relative z-10">
            <!-- Top Status Bar -->
            <div class="glass-card flex justify-between items-center px-8 py-5 relative z-50">
                <div class="flex gap-12">
                    <div class="text-center">
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Participants</p>
                        <p class="text-3xl font-black text-white italic">
                            <?= $totalCount ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] font-black text-gold-primary uppercase tracking-widest mb-1">Eligible</p>
                        <p class="text-3xl font-black text-gold-primary italic">
                            <?= $eligibleCount ?>
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] font-black text-party-red uppercase tracking-widest mb-1">Won</p>
                        <p class="text-3xl font-black text-red-500 italic">
                            <?= $wonCount ?>
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button class="premium-btn px-6 py-3 rounded-full text-[10px]" onclick="showWinnersModal()">
                        <i class="fas fa-trophy mr-2"></i> View Raffle Winners
                    </button>
                    <button class="premium-btn px-6 py-3 rounded-full text-[10px] <?= $isDrawing ? '' : 'hidden' ?>"
                        id="revealCloseBtn" onclick="closeRemoteReveal()">
                        <i class="fas fa-eye-slash mr-2"></i> Close Display Reveal
                    </button>
                    <!-- CSV Actions Dropdown -->
                    <div class="relative z-50">
                        <input type="file" id="csvUploadInput" accept=".csv" class="hidden" onchange="uploadCsv(this)">
                        <button onclick="toggleDropdown('csvDropdown')"
                            class="premium-btn px-6 py-3 rounded-full text-[10px] flex items-center gap-2">
                            <i class="fas fa-file-csv"></i> CSV Options <i
                                class="fas fa-chevron-down text-[8px] ml-1"></i>
                        </button>

                        <div id="csvDropdown"
                            class="absolute top-full left-0 mt-2 w-48 glass-card border border-white/10 overflow-hidden hidden animate-fade-in shadow-xl z-[60]">
                            <a href="javascript:void(0)"
                                onclick="document.getElementById('csvUploadInput').click(); toggleDropdown('csvDropdown');"
                                class="block px-4 py-3 text-[10px] uppercase font-bold text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2">
                                <i class="fas fa-file-upload text-gold-primary"></i> Import Data
                            </a>
                            <a href="raffle_template.csv" download="Raffle_Participants_Template.csv"
                                onclick="event.stopPropagation(); toggleDropdown('csvDropdown');"
                                class="block px-4 py-3 text-[10px] uppercase font-bold text-gray-300 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2 border-t border-white/5">
                                <i class="fas fa-file-download text-rose-pink"></i> Get Template
                            </a>
                        </div>
                    </div>

                    <!-- Source Selection Dropdown -->
                    <div class="relative z-50">
                        <?php
                        $sourceLabel = 'Master List';
                        $sourceIcon = 'fa-users';
                        $sourceClass = 'bg-white/5 text-gray-400 border border-white/5';

                        if ($source === 'attendance') {
                            $sourceLabel = 'Attendance Logs';
                            $sourceIcon = 'fa-id-card';
                            $sourceClass = 'bg-blue-600/20 text-blue-400 border border-blue-500/50';
                        } elseif ($source === 'csv') {
                            $sourceLabel = 'CSV Import';
                            $sourceIcon = 'fa-file-csv';
                            $sourceClass = 'bg-emerald-600/20 text-emerald-400 border border-emerald-500/50';
                        }
                        ?>
                        <button onclick="toggleDropdown('sourceDropdown')"
                            class="px-6 py-3 rounded-full text-[10px] font-bold uppercase tracking-widest transition-allflex items-center gap-2 <?= $sourceClass ?>">
                            <i class="fas <?= $sourceIcon ?> mr-2"></i>
                            Source: <?= $sourceLabel ?> <i class="fas fa-chevron-down text-[8px] ml-1"></i>
                        </button>

                        <div id="sourceDropdown"
                            class="absolute top-full right-0 mt-2 w-56 glass-card border border-white/10 overflow-hidden hidden animate-fade-in shadow-xl z-[60]">
                            <a href="javascript:void(0)"
                                onclick="toggleSource('master'); toggleDropdown('sourceDropdown');"
                                class="block px-4 py-3 text-[10px] uppercase font-bold text-gray-400 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2 <?= $source === 'master' ? 'text-gold-primary bg-white/5' : '' ?>">
                                <i class="fas fa-users w-4 text-center"></i> Master List
                            </a>
                            <a href="javascript:void(0)"
                                onclick="toggleSource('attendance'); toggleDropdown('sourceDropdown');"
                                class="block px-4 py-3 text-[10px] uppercase font-bold text-gray-400 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2 border-t border-white/5 <?= $source === 'attendance' ? 'text-blue-400 bg-white/5' : '' ?>">
                                <i class="fas fa-id-card w-4 text-center"></i> Attendance Logs
                            </a>
                            <a href="javascript:void(0)"
                                onclick="toggleSource('csv'); toggleDropdown('sourceDropdown');"
                                class="block px-4 py-3 text-[10px] uppercase font-bold text-gray-400 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-2 border-t border-white/5 <?= $source === 'csv' ? 'text-emerald-400 bg-white/5' : '' ?>">
                                <i class="fas fa-file-csv w-4 text-center"></i> CSV Import
                            </a>
                        </div>
                    </div>
                    <button
                        class="px-6 py-3 rounded-full text-[10px] font-bold uppercase tracking-widest bg-red-950/30 text-red-400 border border-red-900/50 hover:bg-red-600 hover:text-white transition-all"
                        onclick="resetRaffle()">
                        <i class="fas fa-sync-alt mr-2"></i> Reset Session
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div id="emptyState" class="flex-1 glass-card flex flex-col items-center justify-center opacity-30">
                <i class="fas fa-gem text-6xl mb-6 text-gold-primary"></i>
                <p class="font-black uppercase tracking-[0.5em] text-xs">Awaiting Command</p>
                <p class="text-xs mt-3">Select a prize from the catalog to configure</p>
            </div>

            <div id="roundEditor" class="hidden flex-1 flex flex-col gap-4 overflow-hidden">
                <div class="grid grid-cols-12 gap-4 h-full">
                    <!-- Prize Preview -->
                    <div class="col-span-12 lg:col-span-4 h-full">
                        <div class="glass-card p-10 h-full flex flex-col items-center justify-center text-center">
                            <div id="prizeImageWrapper" class="relative group">
                                <div
                                    class="absolute inset-0 bg-rose-pink blur-[60px] opacity-20 group-hover:opacity-40 transition-opacity">
                                </div>
                                <div id="prizeImage"
                                    class="relative z-10 text-9xl text-white drop-shadow-[0_0_20px_rgba(233,80,143,0.5)]">
                                    <i class="fas fa-gift"></i>
                                </div>
                            </div>
                            <div class="mt-12">
                                <h2 id="previewTitle"
                                    class="text-4xl font-bold tracking-tighter uppercase pink-glow mt-2"
                                    style="font-family: 'Cormorant Garamond', serif;">--</h2>
                                <p id="previewSubtitle"
                                    class="text-gray-400 font-medium tracking-widest text-xs mt-2 uppercase">--</p>
                            </div>
                        </div>
                    </div>

                    <!-- Editor Form -->
                    <div class="col-span-12 lg:col-span-8 flex flex-col gap-4 overflow-hidden pr-2 h-full">
                        <div class="glass-card p-10 h-auto overflow-y-auto custom-scroll">
                            <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-4">
                                <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-gold-dark">
                                    Configuration Detai<span onclick="toggleProbabilityMatrix()">l</span>s
                                </h3>
                                <div class="flex items-center gap-4">
                                    <button type="button"
                                        class="text-[9px] font-black uppercase tracking-widest text-gold-primary/50 hover:text-gold-primary transition-colors flex items-center gap-2"
                                        id="resetIndvBtn" style="display: none;" onclick="resetIndividualPrize()">
                                        <i class="fas fa-undo"></i> Reset Quantity
                                    </button>
                                    <button type="button"
                                        class="text-[9px] font-black uppercase tracking-widest text-red-500/50 hover:text-red-500 transition-colors flex items-center gap-2"
                                        onclick="deleteRound()">
                                        <i class="fas fa-trash-alt"></i> Delete Item
                                    </button>
                                </div>
                            </div>
                            <form id="prizeForm" class="grid grid-cols-2 gap-x-8 gap-y-10">
                                <input type="hidden" name="id" id="editId">
                                <div class="col-span-2 space-y-2">
                                    <label class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Prize
                                        Heading</label>
                                    <input type="text" name="title" id="editTitle" class="input-gold w-full"
                                        placeholder="e.g., PREMIUM SMART TV">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Sub-description</label>
                                    <input type="text" name="subtitle" id="editSubtitle" class="input-gold w-full"
                                        placeholder="e.g., 65-inch UHD Crystal Display">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Classification</label>
                                    <input type="text" name="prize_type" id="editPrizeType" class="input-gold w-full"
                                        placeholder="e.g., Major Prize">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Inventory
                                        Quantity</label>
                                    <input type="number" name="winners_count" id="editWinners" class="input-gold w-full"
                                        value="1">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Winners
                                        per Round</label>
                                    <input type="number" name="simultaneous_winners" id="editSimult"
                                        class="input-gold w-full" value="1">
                                </div>

                                <div class="col-span-2 pt-2">
                                    <label class="relative inline-flex items-center cursor-pointer group">
                                        <input type="checkbox" name="allow_repeat_wins" id="editRepeat"
                                            class="sr-only peer">
                                        <div class="w-14 h-7 bg-white/5 peer-focus:outline-none rounded-full peer 
                                            peer-checked:after:translate-x-[28px] peer-checked:after:border-white 
                                            after:content-[''] after:absolute after:top-[4px] after:left-[4px] 
                                            after:bg-gray-600 after:border-gray-300 after:border after:rounded-full 
                                            after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-primary 
                                            border border-white/10 group-hover:border-gold-primary/30 shadow-inner">
                                        </div>
                                        <span
                                            class="ml-4 text-[10px] font-black uppercase text-gray-500 group-hover:text-gold-primary peer-checked:text-gold-primary transition-colors tracking-widest">
                                            Authorize Recursive Engagement
                                        </span>
                                    </label>
                                </div>

                                <div class="col-span-2 pt-4 hidden">
                                    <button type="button" id="toggleProbBtn" onclick="toggleProbabilityMatrix()"
                                        class="text-[10px] font-black uppercase tracking-[0.2em] text-gold-primary hover:text-white transition-all flex items-center gap-2">
                                        <i class="fas fa-sliders-h"></i> Configure Probability Matrix
                                    </button>
                                </div>
                            </form>

                            <!-- Probability Matrix Container (Inside Card) -->
                            <div id="probMatrixContainer" class="hidden mt-6 border-t border-white/5 pt-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-gold-dark">
                                        WINNER PROBABILITY MATRIX
                                    </h3>
                                    <button type="button" onclick="toggleProbabilityMatrix()"
                                        class="text-gray-500 hover:text-white transition-colors">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between items-center">
                                            <label
                                                class="text-[9px] font-black uppercase text-gray-500">Production</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-white/10 text-[10px] font-black text-gold-primary text-right focus:outline-none focus:border-gold-primary"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_production" id="editWeightProd" min="0.1"
                                            max="10.0" step="0.1" value="1.0"
                                            class="w-full h-1 bg-white/5 rounded-lg appearance-none cursor-pointer accent-gold-primary"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between items-center">
                                            <label class="text-[9px] font-black uppercase text-gray-500">IT Team</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-white/10 text-[10px] font-black text-gold-primary text-right focus:outline-none focus:border-gold-primary"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_it" id="editWeightIT" min="0.1" max="1000.0"
                                            step="0.1" value="1.0"
                                            class="w-full h-1 bg-white/5 rounded-lg appearance-none cursor-pointer accent-gold-primary"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                    <div class="space-y-1 weight-group">
                                        <div class="flex justify-between items-center">
                                            <label class="text-[9px] font-black uppercase text-gray-500">General
                                                Office</label>
                                            <input type="number" step="0.1" min="0.1" max="1000.0"
                                                class="weight-input w-12 bg-transparent border-b border-white/10 text-[10px] font-black text-gold-primary text-right focus:outline-none focus:border-gold-primary"
                                                value="1.0" oninput="updateWeightSync(this, 'range')">
                                        </div>
                                        <input type="range" name="weight_office" id="editWeightOffice" min="0.1"
                                            max="1000.0" step="0.1" value="1.0"
                                            class="w-full h-1 bg-white/5 rounded-lg appearance-none cursor-pointer accent-gold-primary"
                                            oninput="updateWeightSync(this, 'number')">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto glass-card p-6 flex gap-4">
                            <button type="button" class="premium-btn flex-1 py-4 rounded-xl text-[10px]"
                                onclick="saveRound()">
                                <i class="fas fa-save mr-2"></i> Update Specifications
                            </button>
                            <button id="drawBtn" type="button"
                                class="action-button-draw px-10 py-4 rounded-xl text-[10px]" onclick="startDraw()">
                                INITIATE GRAND DRAW <i class="fas fa-bolt ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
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

            // UI
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            document.getElementById(`round-nav-${id}`).classList.add('active');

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

            if (round.id) {
                document.getElementById('resetIndvBtn').style.display = 'flex';
            } else {
                document.getElementById('resetIndvBtn').style.display = 'none';
            }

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

            // Icon logic
            const iconEl = document.querySelector('#prizeImage i');
            iconEl.className = 'fas text-gold-primary';
            const title = round.title.toLowerCase();
            if (title.includes('tv') || title.includes('monitor')) iconEl.classList.add('fa-tv');
            else if (title.includes('phone')) iconEl.classList.add('fa-mobile-alt');
            else if (title.includes('fridge') || title.includes('refrigerator')) iconEl.classList.add('fa-snowflake');
            else if (title.includes('oven')) iconEl.classList.add('fa-fire');
            else if (title.includes('coffee')) iconEl.classList.add('fa-mug-hot');
            else if (title.includes('cooker')) iconEl.classList.add('fa-bowl-rice');
            else iconEl.classList.add('fa-gift');

            gsap.fromTo('#prizeImage', { scale: 0.5, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.8, ease: "back.out(1.7)" });
            gsap.fromTo('#prizeForm > *', { opacity: 0, x: 20 }, { opacity: 1, x: 0, stagger: 0.05, duration: 0.5 });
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
            // Add matrix data manually if needed or ensure they are part of the form
            const matrixData = new FormData();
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

            const btn = document.getElementById('drawBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-cog fa-spin mr-2"></i> AUTHORIZING...';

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
                        btn.innerHTML = 'DRAW AUTHORIZED <i class="fas fa-check ml-2"></i>';
                        btn.style.background = 'linear-gradient(135deg, #065f46, #10b981)';
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        alert('Error: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = 'INITIATE GRAND DRAW <i class="fas fa-bolt ml-2 text-sm"></i>';
                    }
                });
        }

        function resetRaffle() {
            if (!confirm('CRITICAL: Reset all session data? This cannot be undone.')) return;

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

        function resetIndividualPrize() {
            if (!selectedRoundId) return;

            if (!confirm('Are you sure you want to restore the quantity of this specific prize to its original value?')) return;

            const fd = new FormData();
            fd.append('action', 'reset_individual_prize');
            fd.append('id', selectedRoundId);

            fetch('api.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Reset failed');
                    }
                })
                .catch(console.error);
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
        function showWinnersModal() {
            document.getElementById('winnersModal').classList.remove('hidden');
            const content = document.getElementById('winnersContent');
            content.innerHTML = `
                <div class="flex flex-col items-center justify-center h-full opacity-30">
                    <i class="fas fa-circle-notch fa-spin text-4xl mb-4"></i>
                    <p class="uppercase tracking-widest text-xs font-tenor">Fetching Records...</p>
                </div>
            `;

            const fd = new FormData();
            fd.append('action', 'get_all_winners');

            fetch('api.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (Object.keys(data).length === 0) {
                        content.innerHTML = `
                            <div class="flex flex-col items-center justify-center h-full opacity-30">
                                <i class="fas fa-ghost text-4xl mb-4"></i>
                                <p class="uppercase tracking-widest text-xs font-tenor">No Winners Recorded Yet</p>
                            </div>
                        `;
                        return;
                    }

                    let html = '';
                    for (const [prize, winners] of Object.entries(data)) {
                        html += `
                            <div class="prize-group">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="h-[1px] flex-1 bg-white/5"></div>
                                    <h4 class="text-gold-primary font-black text-xs uppercase tracking-[0.3em] whitespace-nowrap font-tenor">${prize}</h4>
                                    <div class="h-[1px] flex-1 bg-white/5"></div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    ${winners.map(w => `
                                        <div class="glass-card p-4 border border-white/5 flex items-center gap-4 hover:border-gold-primary/30 transition-all">
                                            <div class="w-10 h-10 rounded-full bg-gold-primary/10 flex items-center justify-center">
                                                <i class="fas fa-crown text-gold-primary text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-white uppercase tracking-tight" style="font-family: 'Cormorant Garamond', serif;">${w.name}</p>
                                                <p class="text-[9px] text-gray-500 uppercase font-tenor tracking-widest">${w.department}</p>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        `;
                    }
                    content.innerHTML = html;
                })
                .catch(err => {
                    console.error('Failed to load winners:', err);
                    content.innerHTML = `<p class="text-red-500 text-center font-tenor">Failed to load winners. Please check console.</p>`;
                });

            gsap.fromTo('#winnersModal .glass-card', { y: 50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, ease: "power4.out" });
        }

        function closeWinnersModal() {
            gsap.to('#winnersModal .glass-card', {
                y: 50, opacity: 0, duration: 0.3, onComplete: () => {
                    document.getElementById('winnersModal').classList.add('hidden');
                }
            });
        }

        function closeRemoteReveal() {
            const fd = new FormData();
            fd.append('action', 'reveal_winners');
            fetch('api.php', { method: 'POST', body: fd })
                .then(() => location.reload());
        }

        let isCreditsRunning = false;
        function toggleCredits() {
            if (isCreditsRunning) {
                if (!confirm("Stop the credits sequence?")) return;
            }
            const fd = new FormData();
            fd.append('action', isCreditsRunning ? 'stop_credits' : 'play_credits');
            fetch('api.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        isCreditsRunning = !isCreditsRunning;
                        const btn = document.getElementById('creditsBtn');
                        if (isCreditsRunning) {
                            btn.innerHTML = '<i class="fas fa-stop"></i> Stop Grand Credits';
                            btn.classList.replace('text-rose-pink', 'text-red-500');
                            btn.classList.replace('bg-rose-pink/20', 'bg-red-500/20');
                            btn.classList.replace('border-rose-pink/30', 'border-red-500/30');
                            btn.classList.replace('hover:bg-rose-pink', 'hover:bg-red-500');
                        } else {
                            btn.innerHTML = '<i class="fas fa-play"></i> Play Grand Credits';
                            btn.classList.replace('text-red-500', 'text-rose-pink');
                            btn.classList.replace('bg-red-500/20', 'bg-rose-pink/20');
                            btn.classList.replace('border-red-500/30', 'border-rose-pink/30');
                            btn.classList.replace('hover:bg-red-500', 'hover:bg-rose-pink');
                        }
                    }
                });
        }

        function uploadCsv(input) {
            if (input.files.length === 0) return;
            const file = input.files[0];
            const formData = new FormData();
            formData.append('action', 'upload_csv');
            formData.append('csv_file', file);

            // Show loading state
            const btn = input.nextElementSibling;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spin fa-circle-notch"></i>';

            fetch('api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Success! Imported ' + data.count + ' participants.');
                        location.reload();
                    } else {
                        alert('Upload failed: ' + data.message);
                        btn.innerHTML = originalHtml;
                    }
                })
                .catch(err => {
                    alert('Upload error');
                    btn.innerHTML = originalHtml;
                });
        }

        function toggleSource(newSource) {
            const fd = new FormData();
            fd.append('action', 'toggle_participant_source');
            fd.append('source', newSource);

            fetch('api.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }

        function exportToExcel() {
            const fd = new FormData();
            fd.append('action', 'get_all_winners');

            fetch('api.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    let csv = "\uFEFF"; // UTF-8 BOM
                    csv += "Prize,Winner Name,Department,ID,Date Won\n";

                    for (const [prize, winners] of Object.entries(data)) {
                        winners.forEach(w => {
                            const row = [
                                `"${prize.replace(/"/g, '""')}"`,
                                `"${w.name.replace(/"/g, '""')}"`,
                                `"${w.department.replace(/"/g, '""')}"`,
                                `"${w.biometrics_id}"`,
                                `"${w.won_at}"`
                            ];
                            csv += row.join(",") + "\n";
                        });
                    }

                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement("a");
                    const url = URL.createObjectURL(blob);
                    link.setAttribute("href", url);
                    link.setAttribute("download", "Raffle_Winners_35th_Anniversary.csv");
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                })
                .catch(console.error);
        }

        function toggleDropdown(id) {
            const el = document.getElementById(id);
            const isHidden = el.classList.contains('hidden');

            // Close all others
            document.querySelectorAll('[id$="Dropdown"]').forEach(d => {
                if (d.id !== id) {
                    d.classList.add('hidden');
                }
            });

            if (isHidden) {
                el.classList.remove('hidden');
                gsap.fromTo(el, { opacity: 0, y: -10 }, { opacity: 1, y: 0, duration: 0.2 });
            } else {
                el.classList.add('hidden');
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function (e) {
            // If click is inside a dropdown button or menu, do nothing
            if (e.target.closest('button[onclick^="toggleDropdown"]') || e.target.closest('[id$="Dropdown"]')) {
                return;
            }

            // Otherwise close all
            document.querySelectorAll('[id$="Dropdown"]').forEach(d => {
                if (!d.classList.contains('hidden')) {
                    d.classList.add('hidden');
                }
            });
        });

        window.onload = () => {
            const lastSessionId = sessionStorage.getItem('selectedRaffleRound');
            if (lastSessionId) {
                selectRound(lastSessionId);
            }
        };
    </script>
    <!-- Winners Modal -->
    <div id="winnersModal"
        class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-md p-4">
        <div
            class="glass-card w-full max-w-5xl h-[85vh] flex flex-col p-10 overflow-hidden relative border-gold-primary/20">
            <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-6">
                <div>
                    <h3 class="text-3xl font-bold gold-glow uppercase tracking-tighter"
                        style="font-family: 'Cormorant Garamond', serif;">Master Winners List</h3>
                    <p class="text-[9px] font-bold text-gray-500 uppercase tracking-[0.3em] mt-2 font-tenor">35th
                        Anniversary
                        Celebration - Winners Roll</p>
                </div>
                <div class="flex gap-4">
                    <button id="creditsBtn" onclick="toggleCredits()"
                        class="bg-rose-pink/20 text-rose-pink border border-rose-pink/30 px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-rose-pink hover:text-white transition-all flex items-center gap-2 font-tenor">
                        <i class="fas fa-play"></i> Play Grand Credits
                    </button>
                    <button onclick="exportToExcel()"
                        class="bg-green-600/10 text-green-400 border border-green-600/30 px-6 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-green-600 hover:text-white transition-all flex items-center gap-2 font-tenor">
                        <i class="fas fa-file-excel"></i> Export to CSV/Excel
                    </button>
                    <button onclick="closeWinnersModal()" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <div id="winnersContent" class="flex-1 overflow-y-auto custom-scroll pr-4 space-y-10 pb-10">
                <!-- Winners per prize will be injected here -->
            </div>
        </div>
    </div>
</body>

</html>