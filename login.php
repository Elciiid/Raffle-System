<?php
require_once __DIR__ . '/connection/database.php';
// session_start() handled inside database.php

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            // Using PDO from database.php
            $stmt = $conn->prepare("SELECT * FROM raffle_app_users WHERE LOWER(username) = LOWER(?)");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['is_admin'] = true;
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                header("Location: /index2.php");
                exit;
            } else {
                $error = "Authentication failed. Invalid credentials.";
            }
        } catch (PDOException $e) {
            $error = "System Error: " . $e->getMessage();
        }
    } else {
        $error = "Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>35th Anniversary | Admin Login</title>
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
                        'rose-pink': '#E9508F',
                        'party-bg': '#050505',
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-dark: #996515;
            --rose-pink: #E9508F;
            --party-bg: #050505;
            --glass-bg: rgba(10, 10, 10, 0.7);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--party-bg);
            color: #fff;
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Ambient Lights */
        .stage-lights {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .light-beam {
            position: absolute;
            bottom: -50%;
            width: 200px;
            height: 150vh;
            background: linear-gradient(to top, var(--color), transparent 70%);
            filter: blur(40px);
            opacity: 0.4;
            transform-origin: bottom center;
            animation: sway 8s infinite ease-in-out alternate;
        }

        @keyframes sway {
            0% {
                transform: rotate(-20deg);
                opacity: 0.3;
            }

            100% {
                transform: rotate(20deg);
                opacity: 0.6;
            }
        }

        .glass-card {
            background: rgba(15, 15, 15, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 215, 0, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-gold {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: #fff;
            transition: all 0.3s;
        }

        .input-gold:focus {
            outline: none;
            border-color: var(--rose-pink);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 15px rgba(233, 80, 143, 0.2);
        }

        .btn-premium {
            background: linear-gradient(135deg, var(--gold-dark), var(--gold-primary));
            color: #000;
            font-weight: 900;
            letter-spacing: 2px;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }

        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .font-tenor {
            font-family: 'Tenor Sans', sans-serif;
        }
    </style>
</head>

<body>

    <div class="stage-lights">
        <div class="light-beam" style="left: 15%; --color: var(--rose-pink); animation-delay: 0s;"></div>
        <div class="light-beam"
            style="left: 35%; --color: var(--gold-primary); animation-delay: -2s; animation-direction: alternate-reverse;">
        </div>
        <div class="light-beam" style="right: 35%; --color: var(--rose-pink); animation-delay: -4s;"></div>
        <div class="light-beam"
            style="right: 15%; --color: var(--gold-primary); animation-delay: -1s; animation-direction: alternate-reverse;">
        </div>
    </div>

    <div class="glass-card w-full max-w-md p-10 rounded-3xl relative z-10 mx-4">
        <div class="text-center mb-10">
            <h1 class="hero-title text-5xl font-bold mb-2">
                <span class="text-rose-pink">LA ROSE</span> <span class="text-white">NOIRE</span>
            </h1>
            <p class="text-gold-primary uppercase tracking-[0.5em] text-[10px] font-bold font-tenor">35th Anniversary
                Controller</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-900/30 border border-red-500/50 text-red-200 p-4 rounded-xl mb-6 text-sm text-center">
                <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div class="space-y-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 tracking-widest font-tenor">
                    Username
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gold-primary"></i>
                    </div>
                    <input type="text" name="username"
                        class="input-gold w-full pl-12 pr-4 py-4 rounded-xl text-lg font-bold placeholder-gray-600"
                        placeholder="Admin Username" required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-bold uppercase text-gray-500 tracking-widest font-tenor">
                    Access Key
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gold-primary"></i>
                    </div>
                    <input type="password" name="password"
                        class="input-gold w-full pl-12 pr-4 py-4 rounded-xl text-lg font-bold placeholder-gray-600"
                        placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-premium w-full py-4 rounded-xl uppercase shadow-lg text-sm font-tenor">
                Authorize Access
            </button>
        </form>
    </div>

</body>

</html>