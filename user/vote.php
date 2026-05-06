<?php ob_start(); ?>

<?php include("../includes/header.php"); ?>

<?php
include("../config/db.php");

//   LOGIN CHECK
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

//   ALLOW ONLY USER + CANDIDATE
if ($_SESSION['role'] != 'user' && $_SESSION['role'] != 'candidate') {

    echo "
    <div class='container mt-5'>
        <div class='alert alert-danger text-center shadow'>
            🚫 Access Denied
        </div>
    </div>
    ";

    include("../includes/footer.php");
    exit();
}

$user_id = $_SESSION['user_id'];

//   SETTINGS
$setting = $conn->query("
    SELECT * FROM settings WHERE id=1
")->fetch_assoc();

//   VOTE LOGIC
if (isset($_POST['vote'])) {

    //   RESULT CHECK
    if ($setting['result_published'] == 1) {

        header("Location: vote.php");
        exit();
    }

    $candidate_id = $_POST['candidate'];

    //   DOUBLE VOTE CHECK
    $checkVote = $conn->query("
        SELECT * FROM votes
        WHERE user_id=$user_id
    ");

    if ($checkVote->num_rows == 0) {

        //   INSERT VOTE
        $conn->query("
            INSERT INTO votes (user_id, candidate_id)
            VALUES ($user_id, $candidate_id)
        ");

        //   UPDATE USER
        $conn->query("
            UPDATE users
            SET has_voted=1
            WHERE id=$user_id
        ");

        header("Location: vote.php?success=1");
        exit();

    } else {

        header("Location: vote.php");
        exit();
    }
}

//   VOTING CLOSED
if ($setting['result_published'] == 1) {

    ?>

    <div class="container py-5">

        <div class="alert alert-danger text-center shadow-lg p-5">

            <h2 class="fw-bold mb-3">
                🚫 Voting Closed
            </h2>

            <p class="fs-5 mb-0">
                Results have already been published.
            </p>

        </div>

    </div>

    <?php

    include("../includes/footer.php");
    exit();
}

//   USER FETCH
$user = $conn->query("
    SELECT * FROM users 
    WHERE id=$user_id
")->fetch_assoc();

//   SUCCESS PAGE
if (isset($_GET['success'])) {

    ?>

    <div class="container py-5">

        <div class="success-card shadow-lg text-center">

            <div class="success-icon">
                ✅
            </div>

            <h1 class="fw-bold mb-3">
                Vote Submitted Successfully
            </h1>

            <p class="text-muted fs-5 mb-4">
                Thank you for participating in the election.
            </p>

            <a href="../index.php" class="btn btn-success btn-lg px-4">

                🏠 Go to Home

            </a>

        </div>

    </div>

    <style>

    .success-card {

        background: white;

        border-radius: 25px;

        padding: 60px 40px;

        max-width: 700px;

        margin: auto;
    }

    .success-icon {

        width: 120px;
        height: 120px;

        background: #198754;

        color: white;

        border-radius: 50%;

        display: flex;

        justify-content: center;
        align-items: center;

        font-size: 60px;

        margin: auto auto 30px;

        box-shadow: 0 10px 25px rgba(25,135,84,0.3);
    }

    </style>

    <?php

    include("../includes/footer.php");
    exit();
}

//   ALREADY VOTED
if ($user['has_voted']) {

    ?>

    <div class="container py-5">

        <div class="already-card shadow-lg text-center">

            <div class="already-icon">
                ⚠️
            </div>

            <h1 class="fw-bold mb-3">
                Already Voted
            </h1>

            <p class="text-muted fs-5 mb-4">
                You have already submitted your vote.
            </p>

            <a href="../results.php" class="btn btn-primary btn-lg px-4">

                📊 View Results

            </a>

        </div>

    </div>

    <style>

    .already-card {

        background: white;

        border-radius: 25px;

        padding: 60px 40px;

        max-width: 700px;

        margin: auto;
    }

    .already-icon {

        width: 120px;
        height: 120px;

        background: #ffc107;

        color: white;

        border-radius: 50%;

        display: flex;

        justify-content: center;
        align-items: center;

        font-size: 60px;

        margin: auto auto 30px;

        box-shadow: 0 10px 25px rgba(255,193,7,0.3);
    }

    </style>

    <?php

    include("../includes/footer.php");
    exit();
}

//   FETCH APPROVED ACTIVE CANDIDATES
$candidates = $conn->query("
    SELECT * FROM candidates
    WHERE status='approved'
    AND election_over=0
");
?>

<div class="container py-5">

    <!--   TITLE -->
    <div class="text-center mb-5">

        <h1 class="fw-bold display-5">
            🗳️ Cast Your Vote
        </h1>

        <p class="text-muted fs-5">
            Choose your preferred candidate carefully
        </p>

    </div>

    <!--   FORM -->
    <form method="POST" id="voteForm">

        <div class="row g-4">

        <?php if ($candidates->num_rows > 0) { ?>

            <?php while($row = $candidates->fetch_assoc()) { ?>

                <div class="col-lg-4 col-md-6">

                    <label class="candidate-card shadow-lg">

                        <input 
                            type="radio"
                            name="candidate"
                            value="<?php echo $row['id']; ?>"
                            required
                            hidden
                        >

                        <div class="candidate-image-wrapper">

                            <img 
                                src="../uploads/<?php echo $row['photo']; ?>"
                                class="candidate-img"
                            >

                        </div>

                        <div class="p-3 text-center">

                            <h4 class="fw-bold mb-1">
                                <?php echo $row['name']; ?>
                            </h4>

                            <p class="text-muted mb-3">
                                <?php echo $row['party']; ?>
                            </p>

                            <div class="select-btn">
                                👉 Click to Select
                            </div>

                        </div>

                    </label>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info text-center shadow-lg p-4">

                    <h4>
                        No Active Candidates Available
                    </h4>

                </div>

            </div>

        <?php } ?>

        </div>

        <div class="text-center mt-5">

            <button 
                name="vote"
                id="voteBtn"
                class="btn btn-success btn-lg px-5 py-3 shadow"
                disabled
            >
                ✅ Submit Vote
            </button>

        </div>

    </form>

</div>

<style>

body {

    background: #f4f7fb;
}

.candidate-card {

    display: block;

    background: white;

    border-radius: 25px;

    overflow: hidden;

    cursor: pointer;

    transition: 0.3s;

    border: 3px solid transparent;
}

.candidate-card:hover {

    transform: translateY(-8px);
}

.candidate-card:has(input:checked) {

    border: 3px solid #198754;

    background: #f0fff4;

    box-shadow: 0 10px 30px rgba(25,135,84,0.3);
}

.candidate-image-wrapper {

    background: linear-gradient(
        135deg,
        #0d6efd,
        #6610f2
    );

    padding: 30px;

    text-align: center;
}

.candidate-img {

    width: 140px;

    height: 140px;

    object-fit: cover;

    border-radius: 50%;

    border: 5px solid white;

    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.select-btn {

    display: inline-block;

    background: #f8f9fa;

    padding: 10px 20px;

    border-radius: 50px;

    font-size: 14px;

    transition: 0.3s;
}

.candidate-card:has(input:checked) .select-btn {

    background: #198754;

    color: white;
}

#voteBtn {

    transition: 0.3s;
}

#voteBtn:hover {

    transform: scale(1.05);
}

</style>

<script>

const radios = document.querySelectorAll(
    'input[name="candidate"]'
);

const btn = document.getElementById('voteBtn');

radios.forEach(radio => {

    radio.addEventListener('change', () => {

        btn.disabled = false;

    });

});

</script>

<?php include("../includes/footer.php"); ?>

<?php ob_end_flush(); ?>