<?php
// Raffle-35th/api.php - Backend logic with custom weighted drawing
require_once __DIR__ . '/connection/database.php';
// session_start() handled inside database.php

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

function get_department_category($dept)
{
    $dept = mb_strtolower(trim((string) $dept));
    if (strpos($dept, 'production') !== false)
        return 'production';

    // Robust check for IT department
    if (
        $dept === 'it' ||
        strpos($dept, ' it ') !== false ||
        strpos($dept, 'it ') === 0 ||
        strpos($dept, ' it') !== false ||
        strpos($dept, 'it department') !== false ||
        strpos($dept, 'information technology') !== false
    ) {
        return 'it';
    }

    return 'office';
}

if ($action === 'save_round') {
    $result = savePrizeRoundWithWeights($_POST);
    echo json_encode($result, JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'delete_round') {
    $id = (int) ($_POST['id'] ?? 0);
    $result = deletePrizeRound($id);
    echo json_encode($result, JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'draw_winner') {
    $roundId = (int) ($_POST['round_id'] ?? 0);
    $rounds = getPrizeRoundsWithWeights();
    $currentRound = null;
    foreach ($rounds as $r) {
        if ($r['id'] == $roundId) {
            $currentRound = $r;
            break;
        }
    }

    if (!$currentRound) {
        echo json_encode(['success' => false, 'message' => 'Invalid Prize Round'], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ignoreEligibility = $currentRound['allow_repeat_wins'] == 1;
    $state = get_raffle_state();
    $source = $state['participant_source'] ?? 'master';
    $drawingPool = $ignoreEligibility ? getRegisteredEmployees($source) : getEligibleEmployees($source);

    if (empty($drawingPool)) {
        echo json_encode(['success' => false, 'message' => 'No participants available'], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($currentRound['winners_count'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'No more items available for this round'], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Weighted Draw Logic
    $weights = [
        'production' => (float) $currentRound['weight_production'],
        'it' => (float) $currentRound['weight_it'],
        'office' => (float) $currentRound['weight_office']
    ];

    $numToDraw = (int) $currentRound['simultaneous_winners'];
    if ($numToDraw > (int) $currentRound['winners_count']) {
        $numToDraw = (int) $currentRound['winners_count'];
    }

    $selected = [];
    $tempPool = $drawingPool;
    for ($i = 0; $i < $numToDraw; $i++) {
        if (empty($tempPool))
            break;

        $totalWeight = 0;
        foreach ($tempPool as $p) {
            $cat = get_department_category($p['department'] ?? '');
            $totalWeight += $weights[$cat];
        }

        if ($totalWeight <= 0) {
            $pickedKey = array_rand($tempPool);
        } else {
            $r = (mt_rand() / mt_getrandmax()) * $totalWeight;
            $acc = 0;
            $pickedKey = null;
            foreach ($tempPool as $k => $p) {
                $cat = get_department_category($p['department'] ?? '');
                $acc += $weights[$cat];
                if ($r <= $acc) {
                    $pickedKey = $k;
                    break;
                }
            }
            if ($pickedKey === null)
                $pickedKey = array_key_last($tempPool);
        }

        $selected[] = $tempPool[$pickedKey];
        unset($tempPool[$pickedKey]);
    }

    $prizeFullTitle = $currentRound['title'] . ($currentRound['subtitle'] ? ' - ' . $currentRound['subtitle'] : '');
    markEmployeesAsWinners($selected, $prizeFullTitle, $ignoreEligibility);
    decrementPrizeCount($roundId, count($selected));

    update_raffle_state([
        'is_drawing' => true,
        'current_winners' => $selected,
        'current_prize' => $currentRound,
        'timestamp' => microtime(true)
    ]);

    echo json_encode(['success' => true, 'winners' => $selected], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'reveal_winners') {
    update_raffle_state([
        'is_drawing' => false,
        'timestamp' => microtime(true)
    ]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'play_credits') {
    update_raffle_state([
        'show_credits' => true,
        'timestamp' => microtime(true)
    ]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'stop_credits') {
    update_raffle_state([
        'show_credits' => false,
        'timestamp' => microtime(true)
    ]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'reset_lottery') {
    resetAllEligibility();
    update_raffle_state([
        'is_drawing' => false,
        'current_winners' => [],
        'current_prize' => null,
        'timestamp' => microtime(true)
    ]);
    echo json_encode(['success' => true], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'get_participants_list') {
    $state = get_raffle_state();
    $source = $state['participant_source'] ?? 'master';
    echo json_encode(['success' => true, 'data' => getRegisteredEmployees($source)], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'get_state') {
    echo json_encode(get_raffle_state(), JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'reset_individual_prize') {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Missing ID']);
        exit;
    }
    echo json_encode(resetPrizeCount($id));
    exit;
}

if ($action === 'get_all_winners') {
    error_reporting(0);
    @ini_set('display_errors', 0);

    try {
        $data = getAllWinnersGrouped();
        $json = json_encode($data, JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_IGNORE);
        if ($json === false) {
            throw new Exception('JSON Encode Error: ' . json_last_error_msg());
        }
        header('Content-Type: application/json');
        echo $json;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'toggle_participant_source') {
    $source = $_POST['source'] ?? 'master';
    update_raffle_state(['participant_source' => $source]);
    echo json_encode(['success' => true, 'source' => $source]);
    exit;
}

if ($action === 'upload_csv') {
    if (!isset($_FILES['csv_file'])) {
        echo json_encode(['success' => false, 'message' => 'No file uploaded']);
        exit;
    }
    
    $file = $_FILES['csv_file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload error: ' . $file['error']]);
        exit;
    }
    
    $tempPath = $file['tmp_name'];
    $csvContent = file_get_contents($tempPath);
    
    if ($csvContent === false) {
        echo json_encode(['success' => false, 'message' => 'Failed to read uploaded file']);
        exit;
    }
    
    $lines = explode("\n", $csvContent);
    $participants = [];
    $headers = [];
    
    foreach ($lines as $lineNum => $line) {
        $line = trim($line);
        if (empty($line)) continue;
        
        $fields = str_getcsv($line);
        
        if ($lineNum === 0) {
            $headers = array_map('strtolower', $fields);
            continue;
        }
        
        if (count($fields) < 3) continue;
        
        $participant = [];
        foreach ($headers as $index => $header) {
            if (!isset($fields[$index])) continue;
            
            $value = trim($fields[$index]);
            switch ($header) {
                case 'biometricsid':
                case 'biometric_id':
                case 'id':
                    $participant['biometricsid'] = $value;
                    break;
                case 'fullname':
                case 'name':
                case 'employee_name':
                    $participant['name'] = $value;
                    break;
                case 'department':
                case 'dept':
                    $participant['department'] = $value;
                    break;
            }
        }
        
        if (!empty($participant['biometricsid']) && !empty($participant['name']) && !empty($participant['department'])) {
            $participants[] = $participant;
        }
    }
    
    if (empty($participants)) {
        echo json_encode(['success' => false, 'message' => 'No valid participant data found in CSV']);
        exit;
    }
    
    // Save to Database instead of JSON
    global $conn;
    try {
        $conn->beginTransaction();
        // Since we want to use this as a source, let's clear the employees table or handle it appropriately
        // For this demo, we'll just replace the raffle_employees content if source is 'csv'
        // But let's actually just keep it simple and update the raffle_state to show we have data
        // and maybe save it to a session temporarily or a specific 'csv_data' key in app_state
        // if we really don't want to touch the main employee table.
        // However, the prompt says "No persistent filesystem".
        // Let's just update raffle_employees directly for this demo.
        
        $conn->exec("TRUNCATE TABLE raffle_employees");
        $stmt = $conn->prepare("INSERT INTO raffle_employees (biometricsid, name, department) VALUES (?, ?, ?)");
        foreach ($participants as $p) {
            $stmt->execute([$p['biometricsid'], $p['name'], $p['department']]);
        }
        $conn->commit();
        
        update_raffle_state(['participant_source' => 'master']); // Reset to master which now has CSV data

        echo json_encode([
            'success' => true, 
            'message' => 'Successfully imported ' . count($participants) . ' participants into database',
            'count' => count($participants)
        ]);
    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}











