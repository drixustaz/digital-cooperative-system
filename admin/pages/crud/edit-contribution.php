<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: ../list/contributions.php");
    exit();
}

$id = $_GET["id"];

$message = "";
$error = "";


/* Get contribution */

$sql = "
    SELECT *
    FROM contributions
    WHERE id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: ../list/contributions.php");
    exit();
}

$contribution = $result->fetch_assoc();


/* Get members */

$members_sql = "
    SELECT id, member_id, name
    FROM members
    WHERE status = 'Active'
    ORDER BY name ASC
";

$members_result = $conn->query($members_sql);


/* Update contribution */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_id = $_POST["member_id"];
    $amount = $_POST["amount"];
    $contribution_date = $_POST["contribution_date"];

    if ($amount <= 0) {

        $error = "Amount must be greater than zero.";

    } else {

        $update_sql = "
            UPDATE contributions
            SET member_id = ?,
                amount = ?,
                contribution_date = ?
            WHERE id = ?
        ";

        $update_stmt = $conn->prepare($update_sql);

        $update_stmt->bind_param(
            "idsi",
            $member_id,
            $amount,
            $contribution_date,
            $id
        );

        if ($update_stmt->execute()) {

            header("Location: ../list/contributions.php");
            exit();

        } else {

            $error = "Unable to update contribution.";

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

    <title>Edit Contribution</title>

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

        <a href="../list/contributions.php" class="active">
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

            <h4>Edit Contribution</h4>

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


        <div class="container p-4">

            <div class="card">

                <div class="card-body">

                    <h5 class="mb-4">
                        Edit Contribution Record
                    </h5>


                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Member
                            </label>

                            <select
                                name="member_id"
                                class="form-select"
                                required
                            >

                                <?php while (
                                    $member =
                                    $members_result
                                    ->fetch_assoc()
                                ): ?>

                                    <option
                                        value="<?php
                                        echo $member["id"];
                                        ?>"
                                        <?php

                                        if (
                                            $member["id"]
                                            ==
                                            $contribution[
                                                "member_id"
                                            ]
                                        ) {

                                            echo "selected";

                                        }

                                        ?>
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $member["member_id"]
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


                        <div class="mb-3">

                            <label class="form-label">
                                Amount
                            </label>

                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="1"
                                step="0.01"
                                value="<?php
                                echo $contribution["amount"];
                                ?>"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Contribution Date
                            </label>

                            <input
                                type="date"
                                name="contribution_date"
                                class="form-control"
                                value="<?php
                                echo $contribution[
                                    "contribution_date"
                                ];
                                ?>"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Contribution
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