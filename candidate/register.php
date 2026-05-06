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
    $age = $conn->real_escape_string($_POST['age']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $party = $conn->real_escape_string($_POST['party']);
    $qualification = $conn->real_escape_string($_POST['qualification']);

    //   ALLOWED DOMAIN
    $allowed_domain = "satiengg.in";

    //   EMAIL DOMAIN CHECK
    $email_parts = explode("@", $email);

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

        //   CHECK EXISTING EMAIL
        $check = $conn->query("
            SELECT * FROM candidates 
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
            $otp = rand(100000,999999);

            //   PHOTO UPLOAD
            $photo = $_FILES['photo']['name'];
            $tmp = $_FILES['photo']['tmp_name'];

            $photoName = time() . "_" . $photo;

            $path = "../uploads/" . $photoName;

            move_uploaded_file($tmp, $path);

            //   TEMP SESSION DATA
            $_SESSION['candidate_temp'] = [

                'name' => $name,
                'age' => $age,
                'phone' => $phone,
                'email' => $email,
                'party' => $party,
                'qualification' => $qualification,
                'photo' => $photoName,
                'otp' => $otp
            ];

            //   SEND OTP MAIL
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

                $mail->Subject = 'Candidate OTP Verification';

                $mail->Body = "
Hello $name,

Your OTP is: $otp

Please verify your candidate registration.
";

                $mail->send();

                header("Location: verify.php");
                exit();

            } catch (Exception $e) {

                $message = "
                <div class='alert alert-danger text-center'>
                    ❌ Mail Error: ".$mail->ErrorInfo."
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

    <title>Candidate Registration</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="register-page">

<!--   NAVBAR -->
<?php include("../includes/navbar.php"); ?>

<!--   MAIN SECTION -->
<div class="main-wrapper">

    <div class="overlay"></div>

    <div class="register-card shadow-lg">

        <!--   TITLE -->
        <div class="text-center mb-4">

            <h1 class="fw-bold text-white">
                🗳️ Candidate Registration
            </h1>

            <p class="text-light">
                Register for the election system
            </p>

        </div>

        <!--   MESSAGE -->
        <?php echo $message; ?>

        <!--   FORM -->
        <form method="POST" enctype="multipart/form-data">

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
                    type="number"
                    name="age"
                    class="form-control custom-input"
                    placeholder="🎂 Age"
                    required
                >

            </div>

            <div class="mb-3">

                <input 
                    type="text"
                    name="phone"
                    class="form-control custom-input"
                    placeholder="📱 Phone Number"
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

            <div class="mb-3">

                <input 
                    type="text"
                    name="party"
                    class="form-control custom-input"
                    placeholder="🏛️ Party Name"
                    required
                >

            </div>

            <div class="mb-3">

                <input 
                    type="text"
                    name="qualification"
                    class="form-control custom-input"
                    placeholder="🎓 Qualification"
                    required
                >

            </div>

            <div class="mb-4">

                <input 
                    type="file"
                    name="photo"
                    class="form-control custom-input"
                    required
                >

            </div>

            <button 
                name="register"
                class="btn btn-primary w-100 register-btn"
            >
                🚀 Send OTP
            </button>

        </form>

        <!--   LOGIN -->
        <div class="text-center mt-4">

            <small class="text-light">

                Already registered?

                <a href="../login.php" class="login-link">
                    Login
                </a>

            </small>

        </div>

    </div>

</div>

<!--   CSS -->
<style>

/*   BODY */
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
    align-items: flex-start;

    padding: 40px 15px;
}

/*   OVERLAY */
.overlay {

    position: absolute;

    top: 0;
    left: 0;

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
    max-width: 450px;

    padding: 40px;

    border-radius: 25px;

    background: rgba(255,255,255,0.1);

    backdrop-filter: blur(15px);

    border: 1px solid rgba(255,255,255,0.2);

    margin-bottom: 30px;
}

/*   INPUT */
.custom-input {

    height: 50px;

    border-radius: 12px;

    border: none;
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

    color: white;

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