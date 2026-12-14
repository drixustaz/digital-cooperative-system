<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../../login.php");
    exit();
}

include "../../../config/database.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_id = $_POST["member_id"];
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $password = md5($_POST["password"]);
    $date_joined = $_POST["date_joined"];

    $check = $conn->prepare(
        "SELECT id FROM members WHERE member_id = ?"
    );

    $check->bind_param("s", $member_id);

    $check->execute();

    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {

        $error = "This Member ID already exists.";

    } else {

        $sql = "INSERT INTO members
                (member_id, name, phone, email, password, date_joined)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $member_id,
            $name,
            $phone,
            $email,
            $password,
            $date_joined
        );

        if ($stmt->execute()) {

            $message = "Member added successfully.";

        } else {

            $error = "Unable to add member.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Member</title>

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

        <a href="../list/members.php" class="active">
            Members
        </a>

        <a href="../list/contributions.php">
            Contributions
        </a>

        <a href="../list/notifications.php">
            Notifications
        </a>

        <a href="../../../logout.php">
            Logout
        </a>

    </div>


    <!-- Main Content -->

    <div class="main-content">

        <div class="topbar">

            <h4>Add Member</h4>

            <span>
                Admin:
                <strong>
                    <?php echo $_SESSION["admin_username"]; ?>
                </strong>
            </span>

        </div>

        <a href="../list/members.php" class="add-member-back-btn mt-4">Back</a>


        <div class="container p-4">

            <div class="card">

                <div class="card-body">

                    <h5 class="mb-4">
                        Register New Member
                    </h5>


                    <?php if ($message): ?>

                        <div class="alert alert-success">
                            <?php echo $message; ?>
                        </div>

                    <?php endif; ?>


                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Member ID
                                </label>

                                <input
                                    type="text"
                                    name="member_id"
                                    class="form-control"
                                    placeholder="MEM002"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Phone
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Date Joined
                                </label>

                                <input
                                    type="date"
                                    name="date_joined"
                                    class="form-control"
                                    value="<?php echo date('Y-m-d'); ?>"
                                    required
                                >

                            </div>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Save Member
                        </button>

                        <a
                            href="../list/members.php"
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