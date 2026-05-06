<?php include("../includes/header.php"); ?>

<?php
include("../config/db.php");

//   ROLE CHECK
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'candidate') {
    header("Location: ../login.php");
    exit();
}

//   candidate_id check
if (!isset($_SESSION['candidate_id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger text-center'>Candidate session not found!</div></div>";
    exit();
}

$id = $_SESSION['candidate_id'];

//   fetch candidate data
$result = $conn->query("SELECT * FROM candidates WHERE id=$id");
$user = $result->fetch_assoc();
?>

<div class="container mt-5">

    <h2 class="text-center mb-4 fw-bold">Welcome, <?php echo $user['name']; ?> 👋</h2>

    <!--   STATUS CARD -->
    <div class="card shadow p-4 mb-4 text-center">

        <h4>Status: 
            <?php if ($user['status'] == 'approved') { ?>
                <span class="badge bg-success">APPROVED</span>
            <?php } elseif ($user['status'] == 'pending') { ?>
                <span class="badge bg-warning text-dark">PENDING</span>
            <?php } else { ?>
                <span class="badge bg-danger">REJECTED</span>
            <?php } ?>
        </h4>

        <hr>

        <?php if ($user['status'] == 'pending') { ?>

            <div class="alert alert-warning">
                🟡 Your application is under review. Please wait for admin approval.
            </div>

        <?php } elseif ($user['status'] == 'rejected') { ?>

            <div class="alert alert-danger">
                🔴 Your application has been rejected / terminated
            </div>

            <?php if (!empty($user['rejection_reason'])) { ?>
                <p><b>Reason:</b> <?php echo $user['rejection_reason']; ?></p>
            <?php } else { ?>
                <p>No reason provided by admin.</p>
            <?php } ?>

        <?php } elseif ($user['status'] == 'approved') { ?>

            <div class="alert alert-success mb-4">
                🟢 Approved! You can now participate.
            </div>

            <!--   ACTION BUTTONS -->
            <div class="d-flex justify-content-center gap-3 flex-wrap">

                <a href="../user/vote.php" class="btn btn-primary px-4">
                    🗳️ Go to Voting Panel
                </a>

                <a href="../results.php" class="btn btn-success px-4">
                    📊 View Results
                </a>

            </div>

        <?php } ?>

    </div>

    <!--   PROFILE CARD -->
    <div class="card shadow p-4 text-center">

        <h4 class="mb-3">Your Profile</h4>

        <div class="d-flex justify-content-center mb-3">
            <img src="../uploads/<?php echo $user['photo']; ?>" 
                 class="rounded-circle shadow"
                 style="width:150px; height:150px; object-fit:cover;">
        </div>

        <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Party:</strong> <?php echo $user['party']; ?></p>
        <p><strong>Qualification:</strong> <?php echo $user['qualification']; ?></p>

    </div>

</div>

<!--   EXTRA STYLE -->
<style>
.btn {
    border-radius: 10px;
    transition: 0.3s;
}
.btn:hover {
    transform: translateY(-2px);
}
</style>

<?php include("../includes/footer.php"); ?>