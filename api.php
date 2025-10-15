<?php
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing JSON input']);
    exit;
}

switch ($action) {
    case 'buySnack':
        $snack = trim($input['snack'] ?? '');
        $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_FLOAT);
        $cash = filter_var($input['cash'] ?? null, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT);

        if ($snack === '' || $price === false || $cash === false || $quantity === false) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid or missing fields']);
            exit;
        }

        if ($quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Quantity must be greater than zero']);
            exit;
        }

        $total = $price * $quantity;

        if ($cash < $total) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Not enough cash. Total: ₱$total"]);
            exit;
        }

        $change = $cash - $total;

        echo json_encode([
            'success' => true,
            'message' => "You bought $quantity $snack(s). Change: ₱$change"
        ]);
        exit;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        exit;
}
?>
