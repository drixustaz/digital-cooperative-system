<?php

session_start();

if (!isset($_SESSION["member_id"])) {
    header("Location: ../login.php");
    exit();
}

include "../../config/database.php";

$member_id = $_SESSION["member_id"];

/* Get member information */
$sql = "SELECT * FROM members WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $member_id);
$stmt->execute();

$result = $stmt->get_result();
$member = $result->fetch_assoc();


/* Get total contribution */
$contribution_sql = "
    SELECT SUM(amount) AS total
    FROM contributions
    WHERE member_id = ?
";

$contribution_stmt = $conn->prepare($contribution_sql);
$contribution_stmt->bind_param("i", $member_id);
$contribution_stmt->execute();

$contribution_result = $contribution_stmt->get_result();
$contribution_data = $contribution_result->fetch_assoc();

$total_contribution = $contribution_data["total"] ?? 0;


/* Get recent contributions */
$recent_sql = "
    SELECT *
    FROM contributions
    WHERE member_id = ?
    ORDER BY contribution_date DESC
    LIMIT 5
";

$recent_stmt = $conn->prepare($recent_sql);
$recent_stmt->bind_param("i", $member_id);
$recent_stmt->execute();

$recent_result = $recent_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Member Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../style.css"
    >
    <script src="../../ui.js" defer></script>

</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h4>Digital Cooperative</h4>

        <hr>

        <a href="dashboard.php" class="active">
            Dashboard
        </a>

        <a href="contribution/contributions.php">
            My Contributions
        </a>

        <a href="../pay-contribution.php" class="sidebar-action">
            Pay Contribution
        </a>

        <a href="../../logout.php">
            Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOP BAR -->

        <div class="topbar">

            <div>
                <h4>Member Dashboard</h4>
                <h6>OGA BOSS cooperative system</h6>
            </div>

            <span>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($member["name"]); ?>
                </strong>
            </span>

        </div>


        <div class="container-fluid p-4">


            <!-- INFORMATION CARDS -->

            <div class="row">

                <div class="col-md-6 mb-3">

                    <div class="dashboard-card">

                        <h6>Member ID</h6>

                        <h3>
                            <?php echo htmlspecialchars($member["member_id"]); ?>
                        </h3>

                        <p>
                            Your cooperative membership ID
                        </p>

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <div class="dashboard-card">

                        <h6>Total Contribution</h6>

                        <h3>
                            ₦<?php echo number_format($total_contribution, 2); ?>
                        </h3>

                        <p>
                            Total amount contributed
                        </p>

                    </div>

                </div>

            </div>


            <!-- MEMBER INFORMATION -->

            <div class="card mt-3">

                <div class="card-body">

                    <h5 class="mb-4">
                        My Information
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <strong>Full Name</strong>

                            <p>
                                <?php echo htmlspecialchars($member["name"]); ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Phone</strong>

                            <p>
                                <?php echo htmlspecialchars($member["phone"]); ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Email</strong>

                            <p>
                                <?php echo htmlspecialchars($member["email"]); ?>
                            </p>

                        </div>


                        <div class="col-md-6 mb-3">

                            <strong>Date Joined</strong>

                            <p>
                                <?php echo htmlspecialchars($member["date_joined"]); ?>
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RECENT CONTRIBUTIONS -->

            <div class="card mt-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5>
                            Recent Contributions
                        </h5>

                        <a
                            href="contribution/contributions.php"
                            class="btn btn-sm btn-primary"
                        >
                            View All
                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>

                                <tr>

                                    <th>Amount</th>

                                    <th>Date</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php if ($recent_result->num_rows > 0): ?>

                                <?php while ($row = $recent_result->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            ₦<?php
                                            echo number_format(
                                                $row["amount"],
                                                2
                                            );
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $row["contribution_date"]
                                            );
                                            ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="2"
                                        class="text-center text-muted">

                                        No contribution records yet.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>