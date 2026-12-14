<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";


/* Get all contributions */

$sql = "
    SELECT
        contributions.id,
        contributions.amount,
        contributions.contribution_date,
        members.member_id,
        members.name
    FROM contributions
    INNER JOIN members
        ON contributions.member_id = members.id
    ORDER BY contributions.id DESC
";

$result = $conn->query($sql);


/* Calculate total */

$total_sql = "
    SELECT SUM(amount) AS total
    FROM contributions
";

$total_result = $conn->query($total_sql);

$total_data = $total_result->fetch_assoc();

$total_contributions = $total_data["total"] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contributions</title>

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

        <a href="members.php">
            Members
        </a>

        <a href="contributions.php" class="active">
            Contributions
        </a>

        <a href="notifications.php">
            Notifications
        </a>

        <a href="../../../logout.php">
            Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-content">


        <!-- TOP BAR -->

        <div class="topbar">

            <h4>Contributions</h4>

            <span>

                Admin:

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $_SESSION["admin_username"]
                    );
                    ?>
                </strong>

            </span>

        </div>


        <div class="container-fluid p-4">


            <!-- TOTAL CONTRIBUTION -->

            <div class="row mb-4">

                <div class="col-md-6">

                    <div class="dashboard-card">

                        <h6>Total Contributions</h6>

                        <h2>

                            ₦<?php
                            echo number_format(
                                $total_contributions,
                                2
                            );
                            ?>

                        </h2>

                        <p>
                            Total amount contributed by members
                        </p>

                    </div>

                </div>

            </div>


            <!-- CONTRIBUTIONS -->

            <div class="card">

                <div class="card-body">


                    <div class="d-flex
                                justify-content-between
                                align-items-center
                                mb-4">

                        <h5>
                            Contribution Records
                        </h5>

                        <a
                            href="../crud/add-contribution.php"
                            class="btn btn-primary"
                        >
                            + Add Contribution
                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table
                                      table-bordered
                                      table-hover">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>

                                    <th>Member ID</th>

                                    <th>Member Name</th>

                                    <th>Amount</th>

                                    <th>Date</th>
                                    <th>Action</th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php

                            $number = 1;

                            if ($result->num_rows > 0):

                            ?>

                                <?php while (
                                    $row =
                                    $result->fetch_assoc()
                                ):
                                ?>

                                    <tr>

                                        <td>
                                            <?php
                                            echo $number++;
                                            ?>
                                        </td>

                                        <td>

                                            <?php

                                            echo htmlspecialchars(
                                                $row["member_id"]
                                            );

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            echo htmlspecialchars(
                                                $row["name"]
                                            );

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
                                        <td>

    <a
        href="../crud/edit-contribution.php?id=<?php echo $row['id']; ?>"
        class="btn btn-sm btn-warning"
    >
        Edit
    </a>

    <a
        href="../crud/delete-contribution.php?id=<?php echo $row['id']; ?>"
        class="btn btn-sm btn-danger"
        onclick="return confirm('Are you sure you want to delete this contribution?');"
    >
        Delete
    </a>

</td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="6"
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