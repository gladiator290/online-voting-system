<?php
session_start();
include("../config/db.php");

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

$message = "";

if (isset($_POST['register'])) {

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    //   ALLOWED DOMAIN
    $allowed_domain = "satiengg.in";

    //   GET DOMAIN
    $email_parts = explode("@", $email);

    //   DOMAIN CHECK
    if (
        count($email_parts) != 2 ||
        strtolower($email_parts[1]) != $allowed_domain
    ) {

        $message = "
        <div class='alert alert-danger text-center'>
            ❌ Only @$allowed_domain email addresses are allowed.
        </div>
        ";

    } else {

        //   CHECK EMAIL EXISTS
        $check = $conn->query("
            SELECT * FROM users 
            WHERE email='$email'
        ");
        
        if ($check->num_rows > 0) {

            $message = "
            <div class='alert alert-danger text-center'>
                ❌ Email already registered!
            </div>
            ";

        } else {

            //   GENERATE OTP
            $otp = rand(100000, 999999);

            //   INSERT USER
            $sql = "
                INSERT INTO users 
                (
                    name,
                    email,
                    password,
                    role,
                    otp,
                    is_verified
                )
                VALUES
                (
                    '$name',
                    '$email',
                    '$password',
                    'user',
                    '$otp',
                    0
                )
            ";

            if ($conn->query($sql)) {

                $mail = new PHPMailer(true);

                try {

                    $mail->isSMTP();

                    $mail->Host = 'smtp.gmail.com';

                    $mail->SMTPAuth = true;

                    $mail->Username = 'your-email@gmail.com';

                    $mail->Password = 'YOUR_APP_PASSWORD';

                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                    $mail->Port = 587;

                    $mail->setFrom(
                        'your-email@gmail.com',
                        'Voting System'
                    );

                    $mail->addAddress($email);

                    $mail->Subject = 'OTP Verification';

                    $mail->Body = "
Hello $name,

Your OTP is: $otp

Please verify your account.
";

                    $mail->send();

                    $_SESSION['verify_email'] = $email;

                    header("Location: verify.php");
                    exit();

                } catch (Exception $e) {

                    $message = "
                    <div class='alert alert-warning text-center'>
                        ❌ Mail failed: ".$mail->ErrorInfo."
                    </div>
                    ";
                }

            } else {

                $message = "
                <div class='alert alert-danger text-center'>
                    ❌ Error: ".$conn->error."
                </div>
                ";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>User Register</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="register-page">

<!--   NAVBAR -->
<?php include("../includes/navbar.php"); ?>

<!--   MAIN -->
<div class="main-wrapper">

    <div class="overlay"></div>

    <div class="register-card shadow-lg">

        <!--   TITLE -->
        <div class="text-center mb-4">

            <h1 class="fw-bold text-white">
                🗳️ Voting System
            </h1>

            <p class="text-light">
                Create your secure account
            </p>

        </div>

        <!--   MESSAGE -->
        <?php echo $message; ?>

        <!--   FORM -->
        <form method="POST">

            <div class="mb-3">

                <input 
                    type="text"
                    name="name"
                    class="form-control custom-input"
                    placeholder="👤 Full Name"
                    required
                >

            </div>

            <div class="mb-3">

                <input 
                    type="email"
                    name="email"
                    class="form-control custom-input"
                    placeholder="📧 Your @satiengg.in Email"
                    required
                >

            </div>

            <div class="mb-4">

                <input 
                    type="password"
                    name="password"
                    class="form-control custom-input"
                    placeholder="🔒 Password"
                    required
                >

            </div>

            <button 
                name="register"
                class="btn btn-primary w-100 register-btn"
            >
                🚀 Register Now
            </button>

        </form>

        <!--   LOGIN -->
        <div class="text-center mt-4">

            <small class="text-light">

                Already have an account?

                <a href="../login.php" class="login-link">
                    Login
                </a>

            </small>

        </div>

    </div>

</div>

<!--   CSS -->
<style>

body.register-page {

    margin: 0;

    min-height: 100vh;

    background: linear-gradient(
        135deg,
        #0f2027,
        #203a43,
        #2c5364
    );

    overflow-x: hidden;
}

/*   MAIN WRAPPER */
.main-wrapper {

    position: relative;

    min-height: calc(100vh - 76px);

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 30px 15px;
}

/*   OVERLAY */
.overlay {

    position: absolute;

    width: 100%;
    height: 100%;

    background: rgba(0,0,0,0.2);

    backdrop-filter: blur(4px);

    z-index: 1;
}

/*   CARD */
.register-card {

    position: relative;

    z-index: 10;

    width: 100%;
    max-width: 420px;

    padding: 40px;

    border-radius: 25px;

    background: rgba(255,255,255,0.1);

    backdrop-filter: blur(15px);

    border: 1px solid rgba(255,255,255,0.2);
}

/*   INPUT */
.custom-input {

    height: 50px;

    border-radius: 12px;

    border: none;

    padding-left: 15px;
}

/*   BUTTON */
.register-btn {

    height: 50px;

    border-radius: 12px;

    font-weight: bold;

    transition: 0.3s;
}

.register-btn:hover {

    transform: translateY(-2px);
}

/*   LINK */
.login-link {

    color: #fff;

    font-weight: bold;

    text-decoration: none;
}

.login-link:hover {

    text-decoration: underline;
}

/*   MOBILE */
@media(max-width:576px) {

    .register-card {

        padding: 25px;
    }

    h1 {

        font-size: 28px;
    }
}

</style>

</body>
</html>