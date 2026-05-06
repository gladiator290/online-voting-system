<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include("includes/navbar.php"); ?>

<!--   HERO -->
<div class="hero d-flex align-items-center justify-content-center text-center text-white">

    <!--   FLOATING SHAPES -->
    <div class="shape s1"></div>
    <div class="shape s2"></div>
    <div class="shape s3"></div>

    <div class="content">

        <h1 class="display-3 fw-bold mb-3 glow">
            Smart Voting System
        </h1>

        <p class="lead mb-4">
            Secure • Transparent • Future of Digital Elections
        </p>

        <?php if (!isset($_SESSION['role'])) { ?>

            <a href="login.php" class="btn btn-light btn-lg m-2 px-4">Login</a>
            <a href="user/register.php" class="btn btn-success btn-lg m-2 px-4">User Register</a>
            <a href="candidate/register.php" class="btn btn-warning btn-lg m-2 px-4">Candidate Register</a>

        <?php } else { ?>

            <div class="mb-3 fs-5">👋 Welcome <?php echo $_SESSION['name']; ?></div>

            <?php if ($_SESSION['role'] == 'user' || $_SESSION['role'] == 'candidate') { ?>
                <a href="user/vote.php" class="btn btn-primary btn-lg m-2">🗳️ Vote Now</a>
            <?php } ?>

            <a href="results.php" class="btn btn-success btn-lg m-2">📊 View Results</a>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="admin/dashboard.php" class="btn btn-dark btn-lg m-2">⚙️ Admin Panel</a>
            <?php } ?>

        <?php } ?>

    </div>

</div>

<!--   FEATURES -->
<div class="container mt-5">

    <div class="row text-center">

        <div class="col-md-4 mb-4">
            <div class="card glass p-4 h-100">
                <h4>🔐 End-to-End Security</h4>
                <p>Advanced encryption ensures safe voting</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card glass p-4 h-100">
                <h4>⚡ Real-Time System</h4>
                <p>Instant vote casting & result updates</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card glass p-4 h-100">
                <h4>📊 Transparent Results</h4>
                <p>Accurate and fair election outcome</p>
            </div>
        </div>

    </div>

</div>

<!--   FOOTER -->
<footer class="text-center p-3 bg-dark text-white mt-auto">
    © <?php echo date("Y"); ?> Online Voting System
</footer>

<!--   CSS -->
<style>

/* HERO */
.hero {
    height: 90vh;
    background: linear-gradient(135deg, #0f2027, #2c5364);
    position: relative;
    overflow: hidden;
}

/* CONTENT */
.content {
    z-index: 2;
}

/* GLOW TEXT */
.glow {
    text-shadow: 0 0 20px rgba(255,255,255,0.5);
}

/* FLOATING SHAPES */
.shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.5;
}

.s1 {
    width: 300px;
    height: 300px;
    background: #00c6ff;
    top: 10%;
    left: 10%;
    animation: float 6s infinite ease-in-out;
}

.s2 {
    width: 250px;
    height: 250px;
    background: #ff6a00;
    bottom: 10%;
    right: 10%;
    animation: float 8s infinite ease-in-out;
}

.s3 {
    width: 200px;
    height: 200px;
    background: #00ff9d;
    top: 50%;
    left: 50%;
    animation: float 10s infinite ease-in-out;
}

/* FLOAT ANIMATION */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-30px); }
    100% { transform: translateY(0px); }
}

/* GLASS CARDS */
.glass {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    transition: 0.3s;
    color: #000;
}

.glass:hover {
    transform: translateY(-8px);
    box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
}

/* BUTTON HOVER */
.btn {
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.08);
}

</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>