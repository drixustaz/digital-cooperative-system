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

$sql = "
    DELETE FROM contributions
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: ../list/contributions.php");

exit();

?>