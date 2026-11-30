<?php
require_once __DIR__ . "/db_connect.php";

function showMessage(string $title, string $message, bool $success = false): void {
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, "UTF-8");
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, "UTF-8");
    $color = $success ? "#263d2c" : "#9a2e24";
    echo "<!doctype html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>$safeTitle</title><style>body{font-family:Arial;background:#fff8ea;color:#302b25;display:grid;place-items:center;min-height:100vh;margin:0}.box{background:white;padding:32px;border-radius:10px;max-width:520px;width:90%;box-shadow:0 8px 24px #263d2c20;text-align:center}h1{color:$color}a{display:inline-block;margin-top:18px;background:#263d2c;color:white;padding:12px 20px;text-decoration:none;border-radius:4px}</style></head><body><main class='box'><h1>$safeTitle</h1><p>$safeMessage</p><a href='../html/index.html#reservation'>Return to website</a></main></body></html>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../html/index.html#reservation");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$date = trim($_POST["reservation_date"] ?? "");
$time = trim($_POST["reservation_time"] ?? "");
$guests = filter_var($_POST["guests"] ?? null, FILTER_VALIDATE_INT);
$meal = trim($_POST["meal"] ?? "");
$requests = trim($_POST["requests"] ?? "");

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    showMessage("Check your details", "Please enter a valid full name.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    showMessage("Check your details", "Please enter a valid email address.");
}
if (!preg_match('/^[+]?[\d\s()-]{9,20}$/', $phone)) {
    showMessage("Check your details", "Please enter a valid telephone number.");
}
$dateObject = DateTime::createFromFormat("Y-m-d", $date);
if (!$dateObject || $dateObject->format("Y-m-d") !== $date || $date < date("Y-m-d")) {
    showMessage("Check your details", "Please select a valid date today or in the future.");
}
if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
    showMessage("Check your details", "Please select a valid reservation time.");
}
if ($guests === false || $guests < 1 || $guests > 30) {
    showMessage("Check your details", "The number of guests must be between 1 and 30.");
}
if (mb_strlen($meal) > 80 || mb_strlen($requests) > 1000) {
    showMessage("Check your details", "One of your entries is too long.");
}

try {
    $sql = "INSERT INTO reservations
            (full_name, email, phone, reservation_date, reservation_time, guests, preferred_meal, special_requests)
            VALUES
            (:full_name, :email, :phone, :reservation_date, :reservation_time, :guests, :preferred_meal, :special_requests)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":full_name" => $name,
        ":email" => $email,
        ":phone" => $phone,
        ":reservation_date" => $date,
        ":reservation_time" => $time,
        ":guests" => $guests,
        ":preferred_meal" => $meal ?: null,
        ":special_requests" => $requests ?: null
    ]);
    showMessage("Reservation request received!", "Thank you, $name. Your request has been saved. The restaurant will contact you to confirm your table.", true);
} catch (PDOException $e) {
    error_log("Reservation insert failed: " . $e->getMessage());
    showMessage("Unable to save reservation", "We could not save your request at this time. Please try again later.");
}
?>
