<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

include "../../config/database.php";

// Count members
$member_query = "SELECT COUNT(*) AS total FROM members";
$member_result = $conn->query($member_query);
$member_data = $member_result->fetch_assoc();
$total_members = $member_data["total"];

// Calculate total contributions
$contribution_query = "SELECT SUM(amount) AS total FROM contributions";
$contribution_result = $conn->query($contribution_query);
$contribution_data = $contribution_result->fetch_assoc();

$total_contributions = $contribution_data["total"] ?? 0;

// Get recent members
$recent_query = "SELECT * FROM members ORDER BY id DESC LIMIT 5";
$recent_result = $conn->query($recent_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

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

    <!-- Sidebar -->

    <div class="sidebar">

        <h4>Digital Cooperative</h4>

        <hr>

        <a href="dashboard.php" class="active">
            Dashboard
        </a>

        <a href="list/members.php">
            Members
        </a>

        <a href="list/contributions.php">
            Contributions
        </a>

        <a href="list/notifications.php">
            Notifications
        </a>

        <a href="../../logout.php">
            Logout
        </a>


    </div>


    <!-- Main Content -->

    <div class="main-content">

        <!-- Top Navigation -->

        <div class="topbar">

            <div>
                <h4>Admin Dashboard</h4>

                <h1>OGA BOSS</h1>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php echo $_SESSION["admin_username"]; ?>
                </strong>
            </div>

        </div>


        <!-- Dashboard Cards -->

        <div class="container-fluid p-4">

        <div class="row">

            <div class="col-md-6">

                <div class="dashboard-card">

                    <h6>Total Members</h6>

                    <h2>
                        <?php echo $total_members; ?>
                    </h2>

                    <p>Registered cooperative members</p>

                </div>

            </div>


            <div class="col-md-6">

                <div class="dashboard-card">

                    <h6>Total Contributions</h6>

                    <h2>
                        ₦<?php echo number_format($total_contributions, 2); ?>
                    </h2>

                    <p>Total recorded contributions</p>

                </div>

            </div>

        </div>


        <!-- Recent Members -->

        <div class="card mt-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h5>Recent Members</h5>

                  

                </div>


                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>

                            <tr>

                                <th>Member ID</th>

                                <th>Name</th>

                                <th>Phone</th>

                                <th>Email</th>

                                <th>Date Joined</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while ($member = $recent_result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($member["member_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($member["name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($member["phone"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($member["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($member["date_joined"]); ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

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