<?php
// connection/database.php - Core Database Discovery & Infrastructure Control
date_default_timezone_set('Asia/Manila');

$databaseUrl = getenv('DATABASE_URL');
if (!$databaseUrl) {
    if (file_exists(__DIR__ . '/../.env')) {
        $env = parse_ini_file(__DIR__ . '/../.env');
        $databaseUrl = $env['DATABASE_URL'] ?? null;
    }
}

if (!$databaseUrl) {
    die("<div style=\"font-family:sans-serif;padding:50px;text-align:center;\">
        <h2>Configuration Error</h2>
        <p>DATABASE_URL environment variable is not set.</p>
    </div>");
}

$databaseUrl = trim($databaseUrl);
if (strpos($databaseUrl, 'DATABASE_URL=') === 0) {
    $databaseUrl = substr($databaseUrl, 13);
}

$user = $pass = $host = $dbname = null;
$port = 6543; // Supabase Transaction Pooler

// Regex parser — handles special chars like [], @, : in passwords
if (preg_match('/^postgres(?:ql)?:\/\/([^:]+):(.*)@([^:\/]+)(?::(\d+))?\/(.+)$/', $databaseUrl, $m)) {
    $user   = $m[1];
    $pass   = $m[2];
    $host   = $m[3];
    $port   = $m[4] ?: 6543;
    $dbname = explode('?', $m[5])[0];
} else {
    $parsed = parse_url($databaseUrl);
    $user   = $parsed['user'] ?? null;
    $pass   = $parsed['pass'] ?? null;
    $host   = $parsed['host'] ?? null;
    $port   = $parsed['port'] ?? 6543;
    $dbname = explode('?', ltrim($parsed['path'] ?? '', '/'))[0];
}

if (!$host || !$user || !$dbname) {
    die("<div style=\"font-family:sans-serif;padding:50px;text-align:center;\">
        <h2>Configuration Error</h2>
        <p>DATABASE_URL is malformed.</p>
    </div>");
}

try {
    $dsn  = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $conn = new PDO($dsn, $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // CRITICAL: Register DB-backed session handler BEFORE session_start()
    require_once __DIR__ . '/../utils/session_handler.php';
    $handler = new PdoSessionHandler($conn);
    session_set_save_handler($handler, true);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
} catch (PDOException $e) {
    error_log("DB Error: " . $e->getMessage());
    die("<div style=\"font-family:sans-serif;padding:50px;text-align:center;\">
        <h2>System Unavailable</h2>
        <p>Database connection failed. Please try again later.</p>
    </div>");
}

/* HELPER FUNCTIONS REFACTOR FOR POSTGRESQL */

function getPrizeRoundsWithWeights() {
    global $conn;
    $stmt = $conn->query("SELECT * FROM raffle_prizes ORDER BY sort_order ASC, id ASC");
    return $stmt->fetchAll();
}

function getTotalEmployeeCount($source = 'master') {
    global $conn;
    $table = ($source === 'attendance') ? 'raffle_attendance' : 'raffle_employees';
    $stmt = $conn->query("SELECT COUNT(*) FROM $table");
    return (int)$stmt->fetchColumn();
}

function getEligibleEmployeeCount($source = 'master') {
    global $conn;
    $table = ($source === 'attendance') ? 'raffle_attendance' : 'raffle_employees';
    $query = "SELECT COUNT(*) FROM $table e 
              WHERE NOT EXISTS (SELECT 1 FROM raffle_winners w WHERE w.biometrics_id = e.biometricsid)";
    $stmt = $conn->query($query);
    return (int)$stmt->fetchColumn();
}

function savePrizeRoundWithWeights($data) {
    global $conn;
    $id = !empty($data['id']) ? (int)$data['id'] : null;
    
    $params = [
        ':title' => $data['title'] ?? '',
        ':subtitle' => $data['subtitle'] ?? '',
        ':winners_count' => (int)($data['winners_count'] ?? 0),
        ':total_inventory' => (int)($data['winners_count'] ?? 0), // Assuming stock = winners_count on update
        ':simultaneous_winners' => (int)($data['simultaneous_winners'] ?? 1),
        ':allow_repeat_wins' => !empty($data['allow_repeat_wins']) ? 1 : 0,
        ':w_prod' => (float)($data['weight_production'] ?? 1.0),
        ':w_it' => (float)($data['weight_it'] ?? 1.0),
        ':w_office' => (float)($data['weight_office'] ?? 1.0),
        ':prize_type' => $data['prize_type'] ?? 'Raffle Item'
    ];

    if ($id) {
        $sql = "UPDATE raffle_prizes SET 
                title = :title, subtitle = :subtitle, winners_count = :winners_count, 
                total_inventory = :total_inventory, simultaneous_winners = :simultaneous_winners, 
                allow_repeat_wins = :allow_repeat_wins, weight_production = :w_prod, 
                weight_it = :w_it, weight_office = :w_office, prize_type = :prize_type 
                WHERE id = :id";
        $params[':id'] = $id;
    } else {
        $sql = "INSERT INTO raffle_prizes (title, subtitle, winners_count, total_inventory, simultaneous_winners, allow_repeat_wins, weight_production, weight_it, weight_office, prize_type) 
                VALUES (:title, :subtitle, :winners_count, :total_inventory, :simultaneous_winners, :allow_repeat_wins, :w_prod, :w_it, :w_office, :prize_type)";
    }

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function deletePrizeRound($id) {
    global $conn;
    try {
        $stmt = $conn->prepare("DELETE FROM raffle_prizes WHERE id = ?");
        $stmt->execute([(int)$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function getRegisteredEmployees($source = 'master') {
    global $conn;
    $table = ($source === 'attendance') ? 'raffle_attendance' : 'raffle_employees';
    $stmt = $conn->query("SELECT biometricsid, name, department FROM $table");
    return $stmt->fetchAll();
}

function getEligibleEmployees($source = 'master') {
    global $conn;
    $table = ($source === 'attendance') ? 'raffle_attendance' : 'raffle_employees';
    $query = "SELECT e.biometricsid, e.name, e.department FROM $table e 
              WHERE NOT EXISTS (SELECT 1 FROM raffle_winners w WHERE w.biometrics_id = e.biometricsid)";
    $stmt = $conn->query($query);
    return $stmt->fetchAll();
}

function markEmployeesAsWinners($winners, $prizeName, $allowRepeat = false) {
    global $conn;
    $sql = "INSERT INTO raffle_winners (biometrics_id, name, department, prize_won) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    foreach ($winners as $winner) {
        $stmt->execute([
            $winner['biometricsid'],
            $winner['name'],
            $winner['department'],
            $prizeName
        ]);
    }
}

function getEmployeeByBiometricId($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT biometricsid as \"biometricsID\", name as \"FullName\", department as \"Department\" FROM raffle_employees WHERE biometricsid = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function registerEmployeeForEvent($id, $name, $dept) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO raffle_attendance (biometricsid, name, department) VALUES (?, ?, ?) ON CONFLICT (biometricsid) DO NOTHING");
        $stmt->execute([$id, $name, $dept]);
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => "Welcome, $name! You are now registered for the raffle."];
        } else {
            return ['success' => true, 'message' => "Welcome back, $name! You are already registered."];
        }
    } catch (PDOException $e) {
        return ['success' => false, 'message' => "Registration failed: " . $e->getMessage()];
    }
}

function decrementPrizeCount($roundId, $count) {
    global $conn;
    $stmt = $conn->prepare("UPDATE raffle_prizes SET winners_count = GREATEST(0, winners_count - ?) WHERE id = ?");
    $stmt->execute([(int)$count, (int)$roundId]);
}

function resetAllEligibility() {
    global $conn;
    $conn->exec("TRUNCATE TABLE raffle_winners");
    $conn->exec("UPDATE raffle_prizes SET winners_count = total_inventory");
}

function resetPrizeCount($id) {
    global $conn;
    try {
        $stmt = $conn->prepare("UPDATE raffle_prizes SET winners_count = total_inventory WHERE id = ?");
        $stmt->execute([(int)$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function getAllWinnersGrouped() {
    global $conn;
    $stmt = $conn->query("SELECT * FROM raffle_winners ORDER BY won_at DESC");
    $winners = $stmt->fetchAll();
    
    $grouped = [];
    foreach ($winners as $w) {
        $prize = $w['prize_won'];
        if (!isset($grouped[$prize])) $grouped[$prize] = [];
        $grouped[$prize][] = $w;
    }
    return $grouped;
}

// App State Management (Replacing raffle_state.json)
function get_raffle_state() {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT value FROM raffle_app_state WHERE key = 'current_raffle'");
        $stmt->execute();
        $row = $stmt->fetch();
        if ($row) {
            return json_decode($row['value'], true);
        }
    } catch (Exception $e) {
        error_log("State read error: " . $e->getMessage());
    }
    return ['is_drawing' => false, 'timestamp' => 0, 'current_winners' => [], 'current_prize' => null, 'participant_source' => 'master'];
}

function update_raffle_state($changes) {
    global $conn;
    $state = get_raffle_state();
    $state = array_merge($state, $changes);
    
    try {
        $stmt = $conn->prepare("INSERT INTO raffle_app_state (key, value) VALUES ('current_raffle', ?) 
                                ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value");
        $stmt->execute([json_encode($state)]);
    } catch (Exception $e) {
        error_log("State write error: " . $e->getMessage());
    }
}
?>
