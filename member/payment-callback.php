
<?php
session_start();

require_once "../config/database.php";
require_once "../config/paystack.php";

function show_payment_result($title, $message, $success)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../style.css">
    </head>
    <body>
    <main class="auth-screen">
        <section class="auth-card">
            <a class="brand-link" href="pages/dashboard.php">Digital Cooperative</a>
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <p class="auth-lead"><?php echo htmlspecialchars($message); ?></p>
            <a class="btn <?php echo $success ? "btn-primary" : "btn-outline"; ?> w-100" href="pages/dashboard.php">
                Return to Dashboard
            </a>
        </section>
    </main>
    </body>
    </html>
    <?php
    exit();
}

if (!isset($_GET["reference"]) && !isset($_GET["trxref"])) {
    show_payment_result("Payment incomplete", "Payment reference is missing.", false);
}

$reference = $_GET["reference"] ?? $_GET["trxref"];

// Ask Paystack to verify the payment
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" .
                   rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
        "Cache-Control: no-cache"
    ],
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($curl);
$curlError = curl_error($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

if ($response === false || $curlError || $httpCode !== 200) {
    show_payment_result("Payment incomplete", "Unable to verify payment. Please contact the administrator.", false);
}

$result = json_decode($response, true);

if (
    !isset($result["status"]) ||
    $result["status"] !== true ||
    !isset($result["data"])
) {
    show_payment_result("Payment incomplete", "Paystack could not verify this payment.", false);
}

$payment = $result["data"];

// Get the pending transaction from our database
$stmt = $conn->prepare("
    SELECT pt.id, pt.member_id, pt.amount, pt.status,
           pt.contribution_id, m.name
    FROM payment_transactions pt
    JOIN members m ON pt.member_id = m.id
    WHERE pt.reference = ?
");

$stmt->bind_param("s", $reference);
$stmt->execute();

$transaction = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$transaction) {
    show_payment_result("Payment incomplete", "Payment transaction was not found.", false);
}

// Confirm the payment details match our database
$expectedAmount = (int) round((float)$transaction["amount"] * 100);

if (
    $payment["status"] !== "success" ||
    $payment["reference"] !== $reference ||
    $payment["currency"] !== "NGN" ||
    (int)$payment["amount"] !== $expectedAmount
) {
    show_payment_result("Payment incomplete", "Payment details could not be confirmed.", false);
}

// Save the contribution and notification only once
try {
    $conn->begin_transaction();

    $stmt = $conn->prepare("
        SELECT status, contribution_id
        FROM payment_transactions
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->bind_param("i", $transaction["id"]);
    $stmt->execute();
    $locked = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$locked) {
        throw new Exception("Transaction not found.");
    }

    if ($locked["status"] === "success" &&
        $locked["contribution_id"] !== null) {

        // Payment was already processed. Do not create another record.
        $conn->commit();

    } else {
        if ($locked["status"] !== "pending") {
            throw new Exception("This transaction is not pending.");
        }

        // Save the member's contribution
        $stmt = $conn->prepare("
            INSERT INTO contributions
            (member_id, amount, contribution_date)
            VALUES (?, ?, CURDATE())
        ");

        $stmt->bind_param(
            "id",
            $transaction["member_id"],
            $transaction["amount"]
        );

        $stmt->execute();
        $contributionId = $conn->insert_id;
        $stmt->close();

        // Mark the payment as successful
        $stmt = $conn->prepare("
            UPDATE payment_transactions
            SET status = 'success',
                contribution_id = ?,
                paid_at = NOW()
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ii",
            $contributionId,
            $transaction["id"]
        );

        $stmt->execute();
        $stmt->close();

        // Create the administrator's notification
        $message = $transaction["name"] .
                   " has successfully paid ₦" .
                   number_format((float)$transaction["amount"], 2) .
                   " as a contribution.";

        $stmt = $conn->prepare("
            INSERT INTO notifications
            (payment_transaction_id, message)
            VALUES (?, ?)
        ");

        $stmt->bind_param("is", $transaction["id"], $message);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
    }

    show_payment_result(
        "Payment successful",
        "Your contribution has been recorded.",
        true
    );

} catch (Exception $e) {
    $conn->rollback();
    error_log("Payment callback error: " . $e->getMessage());
    show_payment_result(
        "Payment incomplete",
        "We could not complete the payment record. Please contact the administrator.",
        false
    );
}
?>
