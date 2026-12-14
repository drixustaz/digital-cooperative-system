<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";

$sql = "SELECT * FROM members ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Members</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../../style.css"
    >
    <script src="../../../ui.js" defer></script>

</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->

    <div class="sidebar">

        <h4>Digital Cooperative</h4>

        <hr>

        <a href="../dashboard.php">
            Dashboard
        </a>

        <a href="members.php" class="active">
            Members
        </a>

        <a href="contributions.php">
            Contributions
        </a>

        <a href="notifications.php">
            Notifications
        </a>

        <a href="../../../logout.php">
            Logout
        </a>

    </div>


    <!-- Main -->

    <div class="main-content">

        <div class="topbar">

            <h4>Members</h4>

            <span>
                Admin:
                <strong>
                    <?php echo $_SESSION["admin_username"]; ?>
                </strong>
            </span>

        </div>


        <div class="container-fluid p-4">

            <div class="card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h5>Registered Members</h5>

                        <a
                            href="../crud/add-member.php"
                            class="btn btn-primary"
                        >
                            + Add Member
                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table table-hover table-bordered">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>

                                    <th>Member ID</th>

                                    <th>Name</th>

                                    <th>Phone</th>

                                    <th>Email</th>

                                    <th>Date Joined</th>

                                    <th>Status</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php

                            $number = 1;

                            while ($member = $result->fetch_assoc()):

                            ?>

                                <tr>

                                    <td>
                                        <?php echo $number++; ?>
                                    </td>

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

                                    <td>

                                        <span class="badge bg-success">

                                            <?php echo htmlspecialchars($member["status"]); ?>

                                        </span>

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