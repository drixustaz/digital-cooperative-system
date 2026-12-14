<?php

session_start();

include "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_id = $_POST["member_id"];
    $password = md5($_POST["password"]);

    $sql = "SELECT * FROM members
            WHERE member_id = ? AND password = ? AND status = 'Active'";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $member_id, $password);
  
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result ) {

        $member = $result->fetch_assoc();

        $_SESSION["member_id"] = $member["id"];
        $_SESSION["member_code"] = $member["member_id"];
        $_SESSION["member_name"] = $member["name"];

        header("Location: pages/dashboard.php");
        exit();

    } else {

        $error = "Invalid Member ID or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Member Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="../style.css">

</head>

<body>

<main class="auth-screen">
    <section class="auth-card">

        <a class="brand-link" href="../index.php">Digital Cooperative</a>

        <h1>Member Login</h1>
        <p class="auth-lead">Sign in with your membership ID to view and pay contributions.</p>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Member ID
                </label>

                <input
                    type="text"
                    name="member_id"
                    class="form-control"
                    placeholder="e.g. MEM001"
                    required
                >

            </div>

            <div class="mb-3">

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

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                Login
            </button>

        </form>

        <div class="text-center mt-3">

            <a href="../index.php">
                Back to Home
            </a>

        </div>

    </section>
</main>

</body>

</html>