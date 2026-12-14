
<?php
session_start();

if (!isset($_SESSION["member_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";
require_once "../config/paystack.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $memberDbId = (int) $_SESSION["member_id"];
    $amountInput = trim($_POST["amount"] ?? "");

    // Accept positive amounts with up to 2 decimal places.
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $amountInput)
        || (float) $amountInput <= 0) {

        $message = "Enter a valid contribution amount.";

    } else {

        $amount = (float) $amountInput;
        $amountKobo = (int) round($amount * 100);

        // Get the logged-in member's email from the database.
        $stmt = $conn->prepare(
            "SELECT email FROM members WHERE id = ? AND status = 'Active'"
        );
        $stmt->bind_param("i", $memberDbId);
        $stmt->execute();

        $member = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$member || !filter_var($member["email"], FILTER_VALIDATE_EMAIL)) {

            $message = "Your account needs a valid email address before payment.";

        } else {

            // Generate a unique reference for this transaction.
            $reference = bin2hex(random_bytes(16));

            // Save a pending transaction before contacting Paystack.
            $stmt = $conn->prepare(
                "INSERT INTO payment_transactions
                (member_id, reference, amount, status)
                VALUES (?, ?, ?, 'pending')"
            );

            $stmt->bind_param(
                "isd",
                $memberDbId,
                $reference,
                $amount
            );

            if (!$stmt->execute()) {
                $message = "Could not create your payment record.";
            }

            $stmt->close();

            if ($message === "") {

                $payload = [
                    "email" => $member["email"],
                    "amount" => $amountKobo,
                    "currency" => "NGN",
                    "reference" => $reference,
                    "callback_url" => PAYSTACK_CALLBACK_URL
                ];

                $ch = curl_init(
                    "https://api.paystack.co/transaction/initialize"
                );

                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_HTTPHEADER => [
                        "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
                        "Content-Type: application/json"
                    ],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_TIMEOUT => 30
                ]);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlError = curl_error($ch);

                curl_close($ch);

                $result = is_string($response)
                    ? json_decode($response, true)
                    : null;

                if (
                    !$curlError &&
                    $httpCode >= 200 &&
                    $httpCode < 300 &&
                    !empty($result["status"]) &&
                    !empty($result["data"]["authorization_url"])
                ) {

                    // Send the member to Paystack's hosted checkout.
                    header(
                        "Location: " .
                        $result["data"]["authorization_url"]
                    );
                    exit();

                } else {

                    // Keep a record of the failed initialization.
                    $stmt = $conn->prepare(
                        "UPDATE payment_transactions
                         SET status = 'failed'
                         WHERE reference = ? AND status = 'pending'"
                    );

                    $stmt->bind_param("s", $reference);
                    $stmt->execute();
                    $stmt->close();

                    $message = "Unable to start payment. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pay Contribution</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="../style.css">
    <script src="../ui.js" defer></script>
</head>

<body>

<div class="d-flex">

    <div class="sidebar">
        <h4>Digital Cooperative</h4>
        <hr>
        <a href="pages/dashboard.php">Dashboard</a>
        <a href="pages/contribution/contributions.php">My Contributions</a>
        <a href="pay-contribution.php" class="sidebar-action">Pay Contribution</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h4>Pay Contribution</h4>
                <h6>Record the amount you want to fcontribute</h6>
            </div>
        </div>

        <div class="container-fluid p-4">
            <section class="auth-card wide">

                <p class="auth-lead">
                    Enter the amount you want to contribute.
                    You will be redirected to Paystack checkout.
                </p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <label for="amount" class="form-label">
                        Contribution Amount (₦)
                    </label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        class="form-control mb-3"
                        min="1"
                        max="1000000"
                        step="0.01"
                        required
                    >

                    <button type="submit" class="btn btn-primary w-100">
                        Proceed to Payment
                    </button>
                </form>

            </section>
        </div>

    </div>

</div>

</body>
</html>
