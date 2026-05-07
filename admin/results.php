<?php ob_start(); ?>

<?php include("../includes/header.php"); ?>
<?php include("auth.php"); ?>

<?php
include("../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔥 PUBLISH RESULTS
if (isset($_POST['publish'])) {

    $conn->query("
        UPDATE settings 
        SET result_published=1 
        WHERE id=1
    ");
}

// 🔥 RESET ELECTION
if (isset($_POST['reset'])) {

    // 🔥 SAVE CURRENT RESULTS
    $historyQuery = "
        SELECT c.name, c.party, COUNT(v.id) as votes
        FROM candidates c
        LEFT JOIN votes v ON c.id = v.candidate_id
        WHERE c.status='approved'
        AND c.election_over=0
        GROUP BY c.id
        ORDER BY votes DESC
    ";

    $historyResult = $conn->query($historyQuery);

    if (!$historyResult) {
        die($conn->error);
    }

    $topVotes = 0;
    $temp = [];

    while($row = $historyResult->fetch_assoc()) {

        if ($row['votes'] > $topVotes) {
            $topVotes = $row['votes'];
        }

        $temp[] = $row;
    }

    // 🔥 INSERT HISTORY
    foreach($temp as $row) {

        $isWinner = (
            $row['votes'] == $topVotes
            && $topVotes > 0
        ) ? 1 : 0;

        $name = $conn->real_escape_string($row['name']);
        $party = $conn->real_escape_string($row['party']);
        $votes = $row['votes'];

        $insert = "
            INSERT INTO election_history
            (candidate_name, party, votes, winner)
            VALUES
            ('$name', '$party', '$votes', '$isWinner')
        ";

        if (!$conn->query($insert)) {
            die($conn->error);
        }
    }

    // 🔥 HIDE RESULTS
    $conn->query("
        UPDATE settings
        SET result_published=0
        WHERE id=1
    ");

    // 🔥 DELETE VOTES
    $conn->query("DELETE FROM votes");

    // 🔥 RESET USERS VOTING STATUS
    $conn->query("
        UPDATE users
        SET has_voted = 0
        WHERE role != 'admin'
    ");

    // 🔥 MOVE CURRENT CANDIDATES TO PAST ELECTION
    $conn->query("
        UPDATE candidates
        SET election_over=1
        WHERE status='approved'
    ");

    header("Location: results.php?reset=1");
    exit();
}

// 🔥 SETTINGS
$setting = $conn->query("
    SELECT * FROM settings WHERE id=1
")->fetch_assoc();

// 🔥 RESULT QUERY
$sql = "
    SELECT 
        c.id,
        c.name,
        c.party,
        COUNT(v.id) as votes

    FROM candidates c

    LEFT JOIN votes v 
    ON c.id = v.candidate_id

    WHERE 
        c.election_over = 0
        AND c.status = 'approved'

    GROUP BY c.id

    ORDER BY votes DESC
";

$result = $conn->query($sql);

// 🔥 TOTAL VOTES
$totalVotesResult = $conn->query("
    SELECT COUNT(*) as total FROM votes
");

$totalVotes = $totalVotesResult->fetch_assoc()['total'];

// 🔥 WINNER
$winner = null;

if ($totalVotes > 0) {

    $winner = $conn->query($sql . " LIMIT 1")->fetch_assoc();
}

// 🔥 CHART DATA
$names = [];
$votes = [];

$result2 = $conn->query($sql);

while($row = $result2->fetch_assoc()) {

    $names[] = $row['name'];
    $votes[] = $row['votes'];
}
?>

<div class="container py-5">

    <!-- 🔥 TITLE -->
    <div class="text-center mb-5">

        <h1 class="fw-bold display-5">
            📊 Admin Result Dashboard
        </h1>

        <p class="text-muted">
            Manage election results and analytics
        </p>

    </div>

    <!-- 🔥 ALERT -->
    <?php if (isset($_GET['reset'])) { ?>

        <div class="alert alert-success text-center shadow">

            ✅ Election Reset Successfully

        </div>

    <?php } ?>

    <!-- 🔥 BUTTONS -->
    <div class="text-center mb-4">

        <?php if ($setting['result_published'] == 0) { ?>

            <form method="POST" style="display:inline;">

                <button 
                    name="publish"
                    class="btn btn-success btn-lg shadow px-4"
                >
                    🚀 Publish Results
                </button>

            </form>

        <?php } else { ?>

            <div class="alert alert-success shadow">

                ✅ Results Published Successfully

            </div>

        <?php } ?>

        <!-- 🔥 RESET -->
        <form method="POST" style="display:inline;">

            <button 
                name="reset"
                class="btn btn-danger btn-lg shadow px-4"
            >
                🔄 Reset Election
            </button>

        </form>

    </div>

    <!-- 🔥 WINNER -->
    <?php if ($totalVotes > 0 && $winner) { ?>

        <div class="winner-card shadow-lg mb-5 text-center">

            <h3 class="winner-title">
                🏆 Election Winner
            </h3>

            <h1 class="display-4 fw-bold winner-name">

                👑 <?php echo $winner['name']; ?>

            </h1>

            <p class="fs-5 text-muted">

                <?php echo $winner['party']; ?>

            </p>

            <span class="badge bg-success fs-5 px-4 py-3">

                <?php echo $winner['votes']; ?> Votes

            </span>

        </div>

    <?php } else { ?>

        <div class="alert alert-warning text-center shadow-lg p-4">

            ⏳ No Approved Candidate Results Yet

        </div>

    <?php } ?>

    <!-- 🔥 RESULT TABLE -->
    <div class="card shadow-lg border-0 p-4 mb-5">

        <div class="table-responsive">

            <table class="table table-hover align-middle text-center">

                <thead class="table-dark">

                    <tr>

                        <th>#</th>
                        <th>Candidate</th>
                        <th>Party</th>
                        <th>Total Votes</th>

                    </tr>

                </thead>

                <tbody>

                <?php 
                $i = 1;

                while($row = $result->fetch_assoc()) { 
                ?>

                    <tr>

                        <td><?php echo $i++; ?></td>

                        <td class="fw-bold">

                            <?php echo $row['name']; ?>

                            <?php 
                            if (
                                $winner &&
                                $winner['name'] == $row['name'] &&
                                $row['votes'] > 0
                            ) { 
                            ?>

                                👑

                            <?php } ?>

                        </td>

                        <td>

                            <?php echo $row['party']; ?>

                        </td>

                        <td>

                            <span class="badge bg-primary fs-6 px-3 py-2">

                                <?php echo $row['votes']; ?>

                            </span>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>

<?php ob_end_flush(); ?>