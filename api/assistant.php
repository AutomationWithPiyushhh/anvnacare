<?php
// API - Smart Care Assistant (Searches Medicines, Lab Tests & Doctors)
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$q = trim($_GET['q'] ?? '');
if ($q === '' || strlen($q) < 2) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter at least 2 characters to search.']);
    exit;
}

// Lightweight symptom-to-keyword expansion
$symptomMap = [
    'fever'    => 'paracetamol',
    'headache' => 'paracetamol',
    'pain'     => 'ibuprofen',
    'cold'     => 'cetirizine',
    'cough'    => 'syrup',
    'sugar'    => 'diabetes',
    'bp'       => 'cardio',
    'heart'    => 'cardio',
    'skin'     => 'derma',
];

$lower = strtolower($q);
$searchTerms = [$q];
foreach ($symptomMap as $symptom => $mapped) {
    if (str_contains($lower, $symptom)) {
        $searchTerms[] = $mapped;
    }
}

$items = [];

try {
    foreach (array_unique($searchTerms) as $term) {
        $like = '%' . $term . '%';

        $mStmt = $pdo->prepare("SELECT id, name, category, discount_price FROM medicines WHERE name LIKE ? OR category LIKE ? OR description LIKE ? LIMIT 3");
        $mStmt->execute([$like, $like, $like]);
        foreach ($mStmt->fetchAll() as $m) {
            $items['med_' . $m['id']] = [
                'type'     => 'Medicine',
                'title'    => $m['name'],
                'subtitle' => $m['category'],
                'price'    => '₹' . number_format((float)$m['discount_price'], 2),
                'url'      => 'medicine-details?id=' . (int)$m['id'],
            ];
        }

        $tStmt = $pdo->prepare("SELECT id, name, category, discount_price FROM tests WHERE name LIKE ? OR category LIKE ? LIMIT 3");
        $tStmt->execute([$like, $like]);
        foreach ($tStmt->fetchAll() as $t) {
            $items['test_' . $t['id']] = [
                'type'     => 'Lab Test',
                'title'    => $t['name'],
                'subtitle' => $t['category'],
                'price'    => '₹' . number_format((float)$t['discount_price'], 2),
                'url'      => 'lab-tests?search=' . urlencode($t['name']),
            ];
        }

        $dStmt = $pdo->prepare("SELECT id, name, specialization, fee FROM doctors WHERE name LIKE ? OR specialization LIKE ? LIMIT 3");
        $dStmt->execute([$like, $like]);
        foreach ($dStmt->fetchAll() as $d) {
            $items['doc_' . $d['id']] = [
                'type'     => 'Doctor',
                'title'    => $d['name'],
                'subtitle' => $d['specialization'],
                'price'    => '₹' . number_format((float)$d['fee'], 2),
                'url'      => 'doctor-details?id=' . (int)$d['id'],
            ];
        }
    }

    $results = array_slice(array_values($items), 0, 6);
    echo json_encode([
        'success' => true,
        'items' => $results,
        'summary' => empty($results)
            ? 'No exact matches found. Try searching "Paracetamol", "Cardio", "Vitamin", or "Diabetes".'
            : 'Here are the top matches from ANVNA Care:',
    ]);
} catch (PDOException $e) {
    error_log('Care Assistant API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Assistant is temporarily unavailable.']);
}
