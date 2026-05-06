<?php include("../includes/header.php"); ?>
<?php include("auth.php"); ?>

<div class="admin-bg">

<div class="container py-5">

    <!--   HEADER -->
    <div class="text-center mb-5">

        <h1 class="display-4 fw-bold text-white glow-text">
            ⚙️ Admin Dashboard
        </h1>

        <p class="text-light fs-5">
            Manage elections, candidates & voting system
        </p>

    </div>

    <!--   STATS -->
    <div class="row mb-5">

        <div class="col-md-4 mb-4">

            <div class="stats-card shadow-lg">

                <h2>📊</h2>

                <h4>Election Control</h4>

                <p>
                    Publish & reset election results
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="stats-card shadow-lg">

                <h2>🧑‍💼</h2>

                <h4>Candidate Approval</h4>

                <p>
                    Approve, reject & manage candidates
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="stats-card shadow-lg">

                <h2>🛡️</h2>

                <h4>Secure Voting</h4>

                <p>
                    Maintain transparency & security
                </p>

            </div>

        </div>

    </div>

    <!--   MAIN DASHBOARD CARDS -->
    <div class="row justify-content-center">

        <!--   RESULTS -->
        <div class="col-lg-5 col-md-6 mb-4">

            <div class="dashboard-card shadow-lg">

                <div class="icon-circle bg-success">

                    📊

                </div>

                <h3 class="mt-4 fw-bold">

                    View Results

                </h3>

                <p class="text-muted">

                    Check live election analytics,
                    winner details & vote charts.

                </p>

                <a href="results.php" class="btn btn-success btn-lg w-100">

                    Open Result Panel

                </a>

            </div>

        </div>

        <!--   CANDIDATES -->
        <div class="col-lg-5 col-md-6 mb-4">

            <div class="dashboard-card shadow-lg">

                <div class="icon-circle bg-warning">

                    🧑‍💼

                </div>

                <h3 class="mt-4 fw-bold">

                    Manage Candidates

                </h3>

                <p class="text-muted">

                    Approve, reject or terminate
                    candidate registrations.

                </p>

                <a href="candidate_requests.php" class="btn btn-warning btn-lg w-100">

                    Manage Candidates

                </a>

            </div>

        </div>

    </div>

</div>

</div>

<!--   CSS -->
<style>

/*   BACKGROUND */
.admin-bg {

    min-height: 100vh;

    background: linear-gradient(
        135deg,
        #0f2027,
        #203a43,
        #2c5364
    );

    padding-bottom: 50px;
}

/*   GLOW */
.glow-text {

    text-shadow: 0 0 20px rgba(255,255,255,0.3);
}

/*   STATS CARDS */
.stats-card {

    background: rgba(255,255,255,0.1);

    backdrop-filter: blur(12px);

    border-radius: 20px;

    padding: 30px;

    text-align: center;

    color: white;

    transition: 0.3s;

    border: 1px solid rgba(255,255,255,0.15);
}

.stats-card:hover {

    transform: translateY(-6px);

    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

/*   DASHBOARD CARD */
.dashboard-card {

    background: white;

    border-radius: 25px;

    padding: 40px;

    text-align: center;

    transition: 0.3s;

    height: 100%;

    border: none;
}

.dashboard-card:hover {

    transform: translateY(-8px);

    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}

/*   ICON CIRCLE */
.icon-circle {

    width: 90px;

    height: 90px;

    border-radius: 50%;

    display: flex;

    justify-content: center;

    align-items: center;

    margin: auto;

    font-size: 40px;

    color: white;

    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/*   BUTTONS */
.btn {

    border-radius: 12px;

    font-weight: bold;

    transition: 0.3s;
}

.btn:hover {

    transform: scale(1.03);
}

/*   MOBILE */
@media(max-width:768px) {

    .dashboard-card {

        padding: 30px;
    }

    .stats-card {

        padding: 25px;
    }

    h1 {

        font-size: 35px;
    }
}

</style>

<?php include("../includes/footer.php"); ?>