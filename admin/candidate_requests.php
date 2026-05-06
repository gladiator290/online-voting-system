<?php include("../includes/header.php"); ?>
<?php
include("../config/db.php");
include("auth.php");

// ACCEPT
if (isset($_GET['accept'])) {
    $id = $_GET['accept'];
    $conn->query("UPDATE candidates 
    SET status='approved', rejection_reason=NULL 
    WHERE id=$id");
}

//    REJECT / TERMINATE
if (isset($_POST['reject_submit'])) {
    $id = $_POST['id'];
    $reason = $_POST['reason'];

    $conn->query("UPDATE candidates 
    SET status='rejected', rejection_reason='$reason' 
    WHERE id=$id");
}

// END ELECTION (NEW FEATURE)
if (isset($_POST['end_election'])) {
    $id = $_POST['id'];
    $conn->query("UPDATE candidates SET election_over=1 WHERE id=$id");
}

// Fetch all candidates
$result = $conn->query("SELECT * FROM candidates");
?>

<div class="container mt-5">

<h2 class="mb-4 text-center">Manage Candidates</h2>

<table class="table table-bordered text-center">

<tr class="table-dark">
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>

    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td>
        <?php echo strtoupper($row['status']); ?>

        <?php if (!empty($row['election_over'])) { ?>
            <br><span class="badge bg-dark">Ended</span>
        <?php } ?>
    </td>

    <td>

        <?php if ($row['status'] == 'pending') { ?>

            <!-- ACCEPT -->
            <a href="?accept=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Accept</a>

            <!-- REJECT -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="text" name="reason" placeholder="Reason" required class="form-control d-inline w-50">
                <button name="reject_submit" class="btn btn-danger btn-sm">Reject</button>
            </form>

        <?php } elseif ($row['status'] == 'approved') { ?>

            <!-- TERMINATE -->
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="text" name="reason" placeholder="Termination reason" required class="form-control d-inline w-50">
                <button name="reject_submit" class="btn btn-warning btn-sm">Terminate</button>
            </form>

            <!--   END ELECTION -->
            <?php if (empty($row['election_over'])) { ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button name="end_election" class="btn btn-dark btn-sm">End Election</button>
                </form>
            <?php } ?>

        <?php } else { ?>

            <span class="text-danger">Rejected</span>

        <?php } ?>

    </td>

</tr>
<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>