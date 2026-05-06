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
$verified = false;

//   SESSION CHECK
if (!isset($_SESSION['candidate_temp'])) {

    echo "
    <div class='container mt-5'>
        <div class='alert alert-danger text-center'>
            Session expired! Please register again.
        </div>
    </div>
    ";

    exit();
}

$data = $_SESSION['candidate_temp'];

//   VERIFY OTP
if (isset($_POST['verify'])) {

    $entered_otp = $_POST['otp'];

    if ($entered_otp == $data['otp']) {

        //   GENERATE PASSWORD
        $plain_password = rand(100000,999999);

        $hashed_password = password_hash(
            $plain_password,
            PASSWORD_DEFAULT
        );

        //   INSERT CANDIDATE
        $sql = "
            INSERT INTO candidates
            (
                name,
                age,
                phone,
                email,
                party,
                qualification,
                photo,
                password,
                status
            )
            VALUES
            (
                '{$data['name']}',
                '{$data['age']}',
                '{$data['phone']}',
                '{$data['email']}',
                '{$data['party']}',
                '{$data['qualification']}',
                '{$data['photo']}',
                '$hashed_password',
                'pending'
            )
        ";

        if ($conn->query($sql)) {

            //   INSERT USER
            $conn->query("
                INSERT INTO users
                (
                    name,
                    email,
                    password,
                    role,
                    is_verified,
                    has_voted
                )
                VALUES
                (
                    '{$data['name']}',
                    '{$data['email']}',
                    '$hashed_password',
                    'candidate',
                    1,
                    0
                )
            ");

            //   SEND LOGIN DETAILS
            $mail = new PHPMailer(true);

            try {

                $mail->isSMTP();

                $mail->Host = 'smtp.gmail.com';

                $mail->SMTPAuth = true;

                $mail->Username = 'your-email@gmail.com';

                $mail->Password = 'YOUR_APP_PASSWORD';

                $mail->SMTPSecure = 'tls';

                $mail->Port = 587;

                $mail->setFrom(
                    'your-email@gmail.com',
                    'Voting System'
                );

                $mail->addAddress($data['email']);

                $mail->Subject = 'Candidate Login Details';

                $mail->Body = "
Hello {$data['name']},

Your candidate account has been created successfully.

Login Details:

Email: {$data['email']}
Password: $plain_password

Please login and wait for admin approval.
";

                $mail->send();

            } catch (Exception $e) {}

            //   REMOVE SESSION
            unset($_SESSION['candidate_temp']);

            $verified = true;

            $message = "
            <div class='success-box text-center'>

                <h2 class='mb-3'>
                    ✅ Verification Successful
                </h2>

                <p class='mb-2'>
                    Candidate registered successfully.
                </p>

                <p>
                    Login credentials have been sent to your email.
                </p>

                <div class='mt-4'>

                    <a href='../login.php' class='btn btn-light px-4 py-2'>

                        🔑 Go to Login

                    </a>

                </div>

            </div>
            ";

        } else {

            $message = "
            <div class='alert alert-danger text-center'>
                DB Error: ".$conn->error."
            </div>
            ";
        }

    } else {

        $message = "
        <div class='alert alert-danger text-center'>
            ❌ Invalid OTP!
        </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>OTP Verification</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="verify-page">

<div class="overlay"></div>

<div class="verify-card shadow-lg">

    <!--   TITLE -->
    <div class="text-center mb-4">

        <h1 class="fw-bold text-white">
            🔐 OTP Verification
        </h1>

        <p class="text-light">
            Verify your candidate registration
        </p>

    </div>

    <!--   MESSAGE -->
    <?php echo $message; ?>

    <!--   OTP FORM -->
    <?php if (!$verified) { ?>

    <form method="POST">

        <div class="mb-4">

            <input 
                type="text"
                name="otp"
                class="form-control custom-input"
                placeholder="Enter OTP"
                required
            >

        </div>

        <button 
            name="verify"
            class="btn btn-success w-100 verify-btn"
        >
            ✅ Verify OTP
        </button>

    </form>

    <?php } ?>

</div>

<!--   CSS -->
<style>

body.verify-page {

    margin: 0;
    padding: 20px;

    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background: linear-gradient(
        135deg,
        #0f2027,
        #203a43,
        #2c5364
    );

    overflow-y: auto;

    position: relative;
}

/*   OVERLAY */
.overlay {

    position: fixed;

    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    background: rgba(0,0,0,0.2);

    backdrop-filter: blur(4px);

    z-index: 1;
}

/*   CARD */
.verify-card {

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

    height: 55px;

    border-radius: 12px;

    border: none;

    padding-left: 15px;
}

/*   BUTTON */
.verify-btn {

    height: 55px;

    border-radius: 12px;

    font-weight: bold;

    transition: 0.3s;
}

.verify-btn:hover {

    transform: translateY(-2px);
}

/*   SUCCESS BOX */
.success-box {

    background: rgba(25,135,84,0.2);

    border: 1px solid rgba(255,255,255,0.2);

    padding: 30px;

    border-radius: 20px;

    color: white;
}

/*   MOBILE */
@media(max-width:576px) {

    .verify-card {

        padding: 25px;
    }

    h1 {

        font-size: 28px;
    }
}

</style>

</body>
</html>