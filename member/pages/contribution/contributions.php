<?php

session_start();

if (!isset($_SESSION["member_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";

$member_id = $_SESSION["member_id"];


// Get member information

$sql = "SELECT * FROM members WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $member_id);
$stmt->execute();

$result = $stmt->get_result();

$member = $result->fetch_assoc();


// Get contributions

$contribution_sql = "
    SELECT *
    FROM contributions
    WHERE member_id = ?
    ORDER BY contribution_date DESC
";

$contribution_stmt = $conn->prepare($contribution_sql);

$contribution_stmt->bind_param(
    "i",
    $member_id
);

$contribution_stmt->execute();

$contribution_result =
    $contribution_stmt->get_result();


// Get total

$total_sql = "
    SELECT SUM(amount) AS total
    FROM contributions
    WHERE member_id = ?
";

$total_stmt = $conn->prepare($total_sql);

$total_stmt->bind_param(
    "i",
    $member_id
);

$total_stmt->execute();

$total_result = $total_stmt->get_result();

$total_data = $total_result->fetch_assoc();

$total = $total_data["total"] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Contributions</title>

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


    <!-- SIDEBAR -->

    <div class="sidebar">

        <h4>Digital Cooperative</h4>

        <hr>

        <a href="../dashboard.php">
            Dashboard
        </a>

        <a href="contributions.php" class="active">
            My Contributions
        </a>

        <a href="../../pay-contribution.php" class="sidebar-action">
            Pay Contribution
        </a>

        <a href="../../../logout.php">
            Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-content">


        <!-- TOP BAR -->

        <div class="topbar">

            <h4>My Contributions</h4>

            <span>

                Member:

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $member["name"]
                    );
                    ?>
                </strong>

            </span>

        </div>


        <div class="container-fluid p-4">


            <!-- TOTAL -->

            <div class="row mb-4">

                <div class="col-md-6">

                    <div class="dashboard-card">

                        <h6>Total Contribution</h6>

                        <h2>

                            ₦<?php
                            echo number_format(
                                $total,
                                2
                            );
                            ?>

                        </h2>

                        <p>
                            Your total recorded contribution
                        </p>

                    </div>

                </div>

            </div>


            <!-- CONTRIBUTION TABLE -->

            <div class="card">

                <div class="card-body">

                    <h5 class="mb-4">
                        Contribution History
                    </h5>


                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>

                                    <th>Amount</th>

                                    <th>Date</th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php

                            $number = 1;

                            if (
                                $contribution_result->num_rows
                                > 0
                            ):

                            ?>

                                <?php while (
                                    $row =
                                    $contribution_result
                                    ->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo $number++;
                                            ?>
                                        </td>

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
                                                $row[
                                                    "contribution_date"
                                                ]
                                            );

                                            ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="3"
                                        class="text-center text-muted"
                                    >

                                        No contribution records found.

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