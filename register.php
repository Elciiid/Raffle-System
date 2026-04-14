<?php
// Raffle-35th/register.php - Tech Store Aesthetic Registration
require_once __DIR__ . '/connection/database.php';
// session_start() handled inside database.php

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bioId = $_POST['biometrics_id'] ?? '';
    // Fetch employee via the bridge function
    $employee = getEmployeeByBiometricId($bioId);

    if ($employee) {
        $reg = registerEmployeeForEvent($employee['biometricsID'], $employee['FullName'], $employee['Department']);
        $message = $reg['message'];
        $status = $reg['success'] ? 'success' : 'error';
    } else {
        $message = "Identification failed. ID not found in master database.";
        $status = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB 35 | Participation Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: #000;
            overflow-x: hidden;
        }

        .hero-bg {
            background: radial-gradient(circle at 100% 0%, #f8f9fa 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .tech-input {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            border: none;
            border-bottom: 2px solid #f1f5f9;
            width: 100%;
            padding: 20px 0;
            transition: all 0.3s;
            background: transparent;
        }

        .tech-input:focus {
            outline: none;
            border-color: #000;
        }

        .tech-input::placeholder {
            color: #e2e8f0;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
    </style>
</head>

<body class="hero-bg">
    <div class="max-w-7xl mx-auto px-8 py-12 flex flex-col min-h-screen">
        <header class="flex justify-between items-center mb-32">
            <div>
                <h1 class="text-3xl font-black tracking-tighter">LAB 35<span class="text-blue-600">.</span></h1>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400 mt-1">Self-Registration Portal
                </p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400">Security Multi-Layer</p>
                <p class="text-xs font-bold">Biometric Authentication</p>
            </div>
        </header>

        <main class="flex-1 grid grid-cols-12 gap-20">
            <div class="col-span-12 lg:col-span-7">
                <h2 class="text-7xl font-black tracking-tighter leading-tight mb-12">Authorized <br><span
                        class="text-gray-200">Participant Entry.</span></h2>

                <form method="POST" class="space-y-12">
                    <div class="relative group">
                        <label
                            class="text-xs font-black uppercase tracking-widest text-gray-400 group-focus-within:text-black transition-colors">Identification
                            Code</label>
                        <input type="text" name="biometrics_id" class="tech-input" placeholder="0000" id="bioInput"
                            autocomplete="off" autofocus required>
                    </div>

                    <div class="flex items-center gap-6">
                        <button type="submit"
                            class="bg-black text-white px-12 py-5 rounded-full font-bold text-sm uppercase tracking-widest shadow-2xl shadow-black/20 hover:scale-105 active:scale-95 transition-all">
                            Scan Presence
                        </button>
                        <?php if ($status): ?>
                            <div
                                class="status-pill <?= $status === 'success' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-red-50 text-red-600 border border-red-100' ?>">
                                <i
                                    class="fas <?= $status === 'success' ? 'fa-check-circle' : 'fa-times-circle' ?> mr-2"></i>
                                <?= $message ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="col-span-12 lg:col-span-5 relative">
                <div
                    class="absolute inset-0 bg-blue-50 rounded-[4rem] -rotate-3 transition-transform hover:rotate-0 duration-700">
                </div>
                <div class="relative h-full border border-gray-100 rounded-[4rem] p-12 flex flex-col bg-white">
                    <div class="mb-auto">
                        <div
                            class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 mb-6">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h4 class="text-xl font-bold tracking-tight mb-4">Protocol Information</h4>
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="text-blue-600 font-bold">01</div>
                                <p class="text-sm text-gray-500 leading-relaxed font-medium">Please enter your unique
                                    Biometric ID provided during deployment.</p>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-blue-600 font-bold">02</div>
                                <p class="text-sm text-gray-500 leading-relaxed font-medium">Verify your credentials on
                                    the screen before proceeding to the showcase.</p>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-blue-600 font-bold">03</div>
                                <p class="text-sm text-gray-500 leading-relaxed font-medium">A single registration per
                                    deployment is authorized for the current session.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-12 border-t border-gray-50">
                        <p class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-300">Encryption Status</p>
                        <p class="text-xs font-bold text-gray-400">AES-256 Integrated</p>
                    </div>
                </div>
            </div>
        </main>

        <footer
            class="mt-20 pt-10 border-t border-gray-50 flex justify-between items-center text-[10px] font-black uppercase tracking-[0.4em] text-gray-300">
            <p>© 2026 LAB 35 INFRASTRUCTURE</p>
            <p>Secure Node:
                <?= $_SERVER['REMOTE_ADDR'] ?>
            </p>
        </footer>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        gsap.from('h2', { opacity: 0, x: -50, duration: 1, ease: "power4.out" });
        gsap.from('form > div', { opacity: 0, y: 30, duration: 1, delay: 0.3, stagger: 0.2 });
    </script>
</body>

</html>