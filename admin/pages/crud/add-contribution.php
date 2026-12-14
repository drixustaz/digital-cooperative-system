<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";

$message = "";
$error = "";


/* Get members */

$members_sql = "
    SELECT id, member_id, name
    FROM members
    WHERE status = 'Active'
    ORDER BY name ASC
";

$members_result = $conn->query($members_sql);


/* Save contribution */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_id = $_POST["member_id"];
    $amount = $_POST["amount"];
    $contribution_date = $_POST["contribution_date"];


    if ($amount <= 0) {

        $error = "Contribution amount must be greater than zero.";

    } else {

        $sql = "
            INSERT INTO contributions
            (
                member_id,
                amount,
                contribution_date
            )
            VALUES (?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ids",
            $member_id,
            $amount,
            $contribution_date
        );


        if ($stmt->execute()) {

            $message = "Contribution recorded successfully.";

        } else {

            $error = "Unable to record contribution.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Contribution</title>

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

        <a href="../list/members.php">
            Members
        </a>

        <a href="../list/contributions.php"
           class="active">

            Contributions

        </a>

        <a href="../list/notifications.php">
            Notifications
        </a>

        <a href="../../../logout.php">
            Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-content">


        <div class="topbar">

            <h4>Add Contribution</h4>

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

        <a href="../list/contributions.php" class="add-member-back-btn mt-4">Back</a>


        <div class="container p-4">


            <div class="card">

                <div class="card-body">


                    <h5 class="mb-4">
                        Record Member Contribution
                    </h5>


                    <?php if ($message): ?>

                        <div class="alert alert-success">

                            <?php
                            echo $message;
                            ?>

                        </div>

                    <?php endif; ?>


                    <?php if ($error): ?>

                        <div class="alert alert-danger">

                            <?php
                            echo $error;
                            ?>

                        </div>

                    <?php endif; ?>


                    <form method="POST">


                        <!-- MEMBER -->

                        <div class="mb-3">

                            <label class="form-label">
                                Select Member
                            </label>

                            <select
                                name="member_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    -- Select Member --
                                </option>

                                <?php while (
                                    $member =
                                    $members_result
                                    ->fetch_assoc()
                                ):
                                ?>

                                    <option
                                        value="<?php
                                        echo $member["id"];
                                        ?>"
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $member[
                                                "member_id"
                                            ]
                                        );

                                        ?>

                                        -

                                        <?php

                                        echo htmlspecialchars(
                                            $member["name"]
                                        );

                                        ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- AMOUNT -->

                        <div class="mb-3">

                            <label class="form-label">
                                Contribution Amount
                            </label>

                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                placeholder="Enter amount"
                                min="1"
                                step="0.01"
                                required
                            >

                        </div>


                        <!-- DATE -->

                        <div class="mb-3">

                            <label class="form-label">
                                Contribution Date
                            </label>

                            <input
                                type="date"
                                name="contribution_date"
                                class="form-control"
                                value="<?php
                                echo date('Y-m-d');
                                ?>"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            Save Contribution

                        </button>


                        <a
                            href="../list/contributions.php"
                            class="btn btn-secondary"
                        >

                            Cancel

                        </a>


                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>