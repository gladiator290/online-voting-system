<?php
session_start();
include("../config/db.php");

$message = "";

//   STRICT CHECK
if (!isset($_SESSION['verify_email'])) {
    echo "<div class='container mt-5'>
            <div class='alert alert-danger text-center'>
                ❌ Invalid access! Please register again.
            </div>
          </div>";
    exit();
}

$email = $_SESSION['verify_email'];

if (isset($_POST['verify'])) {

    $otp = $_POST['otp'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND otp='$otp'");

    if ($result->num_rows > 0) {

        //     verify user
        $conn->query("UPDATE users SET is_verified=1, otp=NULL WHERE email='$email'");

        //   clear session
        unset($_SESSION['verify_email']);

        //   redirect
        header("Location: ../login.php?verified=1");
        exit();

    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Invalid OTP!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4" style="width: 380px; border-radius:15px;">

    <h4 class="text-center mb-3 fw-bold">🔐 Verify Your Email</h4>

    <p class="text-center text-muted small">
        OTP sent to <b><?php echo $email; ?></b>
    </p>

    <?php echo $message; ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text" name="otp" class="form-control text-center" placeholder="Enter OTP" required>
        </div>

        <button name="verify" class="btn btn-success w-100">
            Verify Account
        </button>

    </form>

</div>

</body>
</html>