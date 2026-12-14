
<?php
session_start();

require_once "../../../config/database.php";

// Check that the administrator is logged in.
// Use the same session variable as your admin dashboard.
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

// Mark a notification as read
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["notification_id"])) {

    $notificationId = (int) $_POST["notification_id"];

    $stmt = $conn->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ?
    ");

    $stmt->bind_param("i", $notificationId);
    $stmt->execute();
    $stmt->close();

    header("Location: notifications.php");
    exit();
}

// Get all notifications
$sql = "
    SELECT
        n.id,
        n.message,
        n.is_read,
        n.created_at,
        pt.reference,
        m.name AS member_name
    FROM notifications n
    JOIN payment_transactions pt
        ON n.payment_transaction_id = pt.id
    JOIN members m
        ON pt.member_id = m.id
    ORDER BY n.created_at DESC
";

$notifications = $conn->query($sql);

// Count unread notifications
$countResult = $conn->query("
    SELECT COUNT(*) AS total
    FROM notifications
    WHERE is_read = 0
");

$unreadCount = $countResult->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Notifications</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../style.css">
    <script src="../../../ui.js" defer></script>
</head>

<body>

<div class="d-flex">

    <div class="sidebar">

        <h4>Digital Cooperative</h4>

        <hr>

        <a href="../dashboard.php">Dashboard</a>
        <a href="members.php">Members</a>
        <a href="contributions.php">Contributions</a>
        <a href="notifications.php" class="active">Notifications</a>
        <a href="../../../logout.php">Logout</a>

    </div>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h4>Notifications</h4>
                <h6><?php echo (int) $unreadCount; ?> unread</h6>
            </div>
            <span>
                Admin:
                <strong><?php echo htmlspecialchars($_SESSION["admin_username"]); ?></strong>
            </span>
        </div>

        <div class="container-fluid p-4">

            <?php if ($notifications && $notifications->num_rows > 0): ?>

                <?php while ($row = $notifications->fetch_assoc()): ?>

                    <article class="notice <?php echo $row["is_read"] ? "" : "unread"; ?>">
                        <div>
                            <h5><?php echo htmlspecialchars($row["member_name"]); ?></h5>
                            <p class="mb-1"><?php echo htmlspecialchars($row["message"]); ?></p>
                            <small class="text-muted">
                                Reference: <?php echo htmlspecialchars($row["reference"]); ?>
                                · <?php echo htmlspecialchars($row["created_at"]); ?>
                            </small>
                        </div>

                        <div>
                            <?php if ($row["is_read"] == 0): ?>
                                <span class="badge bg-success">New</span>
                                <form method="POST" class="mt-2">
                                    <input type="hidden" name="notification_id" value="<?php echo (int) $row["id"]; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline">Mark as read</button>
                                </form>
                            <?php else: ?>
                                <span class="badge bg-secondary">Read</span>
                            <?php endif; ?>
                        </div>
                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="alert alert-info">
                    No payment notifications yet.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
