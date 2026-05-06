<?php include("includes/header.php"); ?>
<?php
include("config/db.php");

//   CHECK RESULT STATUS
$setting = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();

if ($setting['result_published'] == 0) {
?>

<div class="container mt-5 text-center">
    <div class="alert alert-warning p-5 shadow">
        <h2>⏳ Results Coming Soon</h2>
        <p>Please wait for admin to publish results.</p>
    </div>
</div>

<?php
} else {

    //   FETCH RESULTS
    $sql = "SELECT c.name, c.party, COUNT(v.id) as votes
            FROM candidates c
            LEFT JOIN votes v ON c.id = v.candidate_id
            GROUP BY c.id
            ORDER BY votes DESC";

    $result = $conn->query($sql);

    //   WINNER LOGIC
    $totalVotesResult = $conn->query("SELECT COUNT(*) as total FROM votes");
    $totalVotes = $totalVotesResult->fetch_assoc()['total'];

    $winner = null;
    if ($totalVotes > 0) {
        $winner = $conn->query($sql . " LIMIT 1")->fetch_assoc();
    }
?>

<div class="container mt-5">

    <h2 class="text-center mb-4 fw-bold">📊 Election Results</h2>

    <!--   WINNER BLOCK -->
    <?php if ($totalVotes == 0) { ?>
        <div class="alert alert-info text-center p-4 shadow mb-4">
            <h4>⏳ Voting Not Started</h4>
        </div>
    <?php } else { ?>
        <div class="card shadow-lg text-center p-4 mb-5 border-0 winner-card">
            <h3 class="text-warning">🏆 Winner</h3>
            <h2 class="fw-bold"><?php echo $winner['name']; ?></h2>
            <p class="text-muted"><?php echo $winner['party']; ?></p>
        </div>
    <?php } ?>

    <!--   RESULT CARDS -->
    <div class="row">

    <?php 
    $result = $conn->query($sql); // re-run query
    while($row = $result->fetch_assoc()) { 
    ?>

        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 text-center p-4 result-card">

                <h5 class="fw-bold"><?php echo $row['name']; ?></h5>
                <p class="text-muted"><?php echo $row['party']; ?></p>

                <div class="vote-box">
                    <?php echo $row['votes']; ?> Votes
                </div>

            </div>
        </div>

    <?php } ?>

    </div>

</div>

<?php } ?>

<!--   CUSTOM CSS -->
<style>
.result-card {
    transition: 0.3s;
    border-radius: 15px;
}
.result-card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
}

.vote-box {
    margin-top: 10px;
    font-size: 20px;
    font-weight: bold;
    color: green;
}

.winner-card {
    background: linear-gradient(135deg, #fff8dc, #ffeaa7);
    border-radius: 20px;
}
</style>

<?php include("includes/footer.php"); ?>