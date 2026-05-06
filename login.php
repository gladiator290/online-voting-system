<?php
session_start();
include("config/db.php");

$message = "";

if (isset($_POST['login'])) {

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("
        SELECT * FROM users 
        WHERE email='$email'
    ");

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($user['is_verified'] == 0) {

                $message = "
                <div class='alert alert-warning text-center'>
                    ⚠️ Please verify your email first!
                </div>
                ";

            } else {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                //   ADMIN
                if ($user['role'] == 'admin') {

                    header("Location: admin/dashboard.php");

                }

                //   CANDIDATE
                elseif ($user['role'] == 'candidate') {

                    $cand = $conn->query("
                        SELECT id FROM candidates 
                        WHERE email='$email'
                    ");

                    if ($cand->num_rows > 0) {

                        $candData = $cand->fetch_assoc();

                        $_SESSION['candidate_id'] = $candData['id'];

                    } else {

                        $message = "
                        <div class='alert alert-danger text-center'>
                            Candidate record not found!
                        </div>
                        ";
                    }

                    header("Location: candidate/dashboard.php");

                }

                //   USER
                elseif ($user['role'] == 'user') {

                    header("Location: user/vote.php");

                }

                //   INVALID ROLE
                else {

                    $message = "
                    <div class='alert alert-danger text-center'>
                        Invalid role!
                    </div>
                    ";
                }

                exit();
            }

        } else {

            $message = "
            <div class='alert alert-danger text-center'>
                ❌ Wrong Password!
            </div>
            ";
        }

    } else {

        $message = "
        <div class='alert alert-danger text-center'>
            ❌ User not found!
        </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="login-page">

<?php include("includes/navbar.php"); ?>

<!--   LOGIN SECTION -->
<div class="login-container">

    <div class="overlay"></div>

    <div class="login-card shadow-lg">

        <!--   TITLE -->
        <div class="text-center mb-4">

            <h1 class="fw-bold text-white">
                🔐 Login Portal
            </h1>

            <p class="text-light">
                Secure access to voting system
            </p>

        </div>

        <!--   MESSAGE -->
        <?php echo $message; ?>

        <!--   FORM -->
        <form method="POST">

            <div class="mb-3">

                <input 
                    type="email"
                    name="email"
                    class="form-control custom-input"
                    placeholder="📧 Enter Email"
                    required
                >

            </div>

            <div class="mb-4">

                <input 
                    type="password"
                    name="password"
                    class="form-control custom-input"
                    placeholder="🔒 Enter Password"
                    required
                >

            </div>

            <button 
                name="login"
                class="btn btn-primary w-100 login-btn"
            >
                🚀 Login
            </button>

        </form>

        <!--   LINKS -->
        <div class="text-center mt-4">

            <small class="text-light">

                New User?

                <a href="user/register.php" class="custom-link">
                    Register
                </a>

            </small>

            <br>

            <small class="text-light">

                Candidate?

                <a href="candidate/register.php" class="custom-link">
                    Apply Here
                </a>

            </small>

        </div>

    </div>

</div>

<!--   BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!--   CSS -->
<style>

body.login-page {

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

/*   LOGIN SECTION */
.login-container {

    position: relative;

    min-height: calc(100vh - 76px);

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 20px;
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
.login-card {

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

    font-size: 16px;
}

/*   BUTTON */
.login-btn {

    height: 55px;

    border-radius: 12px;

    font-weight: bold;

    font-size: 18px;

    transition: 0.3s;
}

.login-btn:hover {

    transform: translateY(-2px);
}

/*   LINKS */
.custom-link {

    color: white;

    font-weight: bold;

    text-decoration: none;
}

.custom-link:hover {

    text-decoration: underline;
}

/*   MOBILE */
@media(max-width:576px) {

    .login-card {

        padding: 25px;
    }

    h1 {

        font-size: 28px;
    }
}

</style>

</body>
</html>