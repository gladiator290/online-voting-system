<?php include("../includes/header.php"); ?>
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include("../config/db.php");
include("auth.php");

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $party = $_POST['party'];

    $conn->query("INSERT INTO candidates (name, party) VALUES ('$name', '$party')");
    echo "Candidate Added!";
}
?>

<h2>Add Candidate</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Candidate Name" required><br><br>
    <input type="text" name="party" placeholder="Party" required><br><br>
    <button name="add">Add</button>
</form>
<?php include("../includes/footer.php"); ?>
