<?php include("../includes/header.php"); ?>

<?php
include("../config/db.php");

//   FETCH ONLY CURRENT ELECTION CANDIDATES
$result = $conn->query("
    SELECT * FROM candidates
    WHERE status='approved'
    AND election_over=0
");
?>

<div class="container py-5">

    <!--   TITLE -->
    <div class="text-center mb-5">

        <h1 class="fw-bold display-5">
            🧑‍💼 Election Candidates
        </h1>

        <p class="text-muted fs-5">
            Meet the approved candidates participating in the current election
        </p>

    </div>

    <div class="row g-4">

    <?php if ($result->num_rows > 0) { ?>

        <?php while($row = $result->fetch_assoc()) { ?>

            <div class="col-lg-4 col-md-6">

                <!--   CARD -->
                <div class="candidate-card shadow-lg">

                    <!--   TOP -->
                    <div class="candidate-header">

                        <img 
                            src="../uploads/<?php echo $row['photo']; ?>" 
                            class="candidate-img"
                        >

                    </div>

                    <!--   BODY -->
                    <div class="p-4 text-center">

                        <!--   NAME -->
                        <h3 class="fw-bold mb-2">

                            <?php echo $row['name']; ?>

                        </h3>

                        <!--   PARTY -->
                        <span class="badge bg-primary px-4 py-2 fs-6 mb-3">

                            <?php echo $row['party']; ?>

                        </span>

                        <!--   QUALIFICATION -->
                        <div class="qualification-box">

                            <strong>🎓 Qualification</strong>

                            <p class="mt-2 mb-0 text-muted">

                                <?php echo $row['qualification']; ?>

                            </p>

                        </div>

                        <!--   STATUS -->
                        <div class="mt-4">

                            <span class="badge bg-success px-4 py-2">

                                ✅ Approved Candidate

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="col-12">

            <div class="alert alert-warning text-center shadow-lg p-4">

                <h4 class="mb-2">
                    ⚠️ No Active Candidates Found
                </h4>

                <p class="mb-0">
                    No approved candidates are currently available for this election.
                </p>

            </div>

        </div>

    <?php } ?>

    </div>

</div>

<!--   CSS -->
<style>

body {
    background: #f4f7fb;
}

/*   CARD */
.candidate-card {

    background: white;
    border-radius: 25px;
    overflow: hidden;
    transition: 0.35s;
    height: 100%;
    border: none;
}

/*   HOVER */
.candidate-card:hover {

    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/*   HEADER */
.candidate-header {

    background: linear-gradient(135deg, #0d6efd, #6610f2);
    padding: 40px 20px;
    text-align: center;
}

/*   IMAGE */
.candidate-img {

    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 50%;
    border: 5px solid white;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

/*   QUALIFICATION */
.qualification-box {

    background: #f8f9fa;
    border-radius: 15px;
    padding: 15px;
    margin-top: 15px;
}

/*   BADGE */
.badge {

    border-radius: 50px;
}

/*   RESPONSIVE */
@media(max-width:768px) {

    .candidate-img {

        width: 120px;
        height: 120px;
    }
}

</style>

<?php include("../includes/footer.php"); ?>