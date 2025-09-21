<?php
include "../connection.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$id         = $input['id'] ?? '';
$name       = $input['name'] ?? '';
$program_id = $input['program_id'] ?? '';
$allowance  = $input['allowance'] ?? '';

if (!$id || !$name || !$program_id || $allowance === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

try {
    $sql = "UPDATE student_tbl 
            SET name = :name, program_id = :program_id, allowance = :allowance
            WHERE stud_id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'       => $name,
        ':program_id' => $program_id,
        ':allowance'  => $allowance,
        ':id'         => $id
    ]);

    echo json_encode(['success' => true, 'message' => 'Student updated']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
