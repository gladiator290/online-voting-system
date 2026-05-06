<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!--   NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar">

    <div class="container">

        <!--   LOGO -->
        <a class="navbar-brand fw-bold" href="/online-voting-system/">
            🗳️ Voting System
        </a>

        <!--   MOBILE BUTTON -->
        <button 
            class="navbar-toggler border-0 shadow-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!--   MENU -->
        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!--   HOME -->
                <li class="nav-item">
                    <a class="nav-link custom-link" href="/online-voting-system/">
                        🏠 Home
                    </a>
                </li>

                <!--   CANDIDATES -->
                <li class="nav-item">
                    <a class="nav-link custom-link" href="/online-voting-system/candidate/list.php">
                        🧑‍💼 Candidates
                    </a>
                </li>

                <!--   RESULTS -->
                <li class="nav-item">

                    <?php if (
                        isset($_SESSION['role']) &&
                        $_SESSION['role'] == 'admin'
                    ) { ?>

                        <a class="nav-link custom-link" href="/online-voting-system/admin/results.php">
                            📊 Results
                        </a>

                    <?php } else { ?>

                        <a class="nav-link custom-link" href="/online-voting-system/results.php">
                            📊 Results
                        </a>

                    <?php } ?>

                </li>

                <?php if (isset($_SESSION['role'])) { ?>

                    <!--   PROFILE -->
                    <?php if ($_SESSION['role'] == 'candidate') { ?>

                        <li class="nav-item">

                            <a class="nav-link custom-link" href="/online-voting-system/candidate/dashboard.php">
                                👤 Profile
                            </a>

                        </li>

                    <?php } ?>

                    <!--   ADMIN -->
                    <?php if ($_SESSION['role'] == 'admin') { ?>

                        <li class="nav-item">

                            <a class="nav-link custom-link" href="/online-voting-system/admin/dashboard.php">
                                ⚙️ Admin
                            </a>

                        </li>

                    <?php } ?>

                    <!--   VOTE -->
                    <?php if (
                        $_SESSION['role'] == 'user' ||
                        $_SESSION['role'] == 'candidate'
                    ) { ?>

                        <li class="nav-item">

                            <a class="nav-link vote-btn" href="/online-voting-system/user/vote.php">
                                🗳️ Vote
                            </a>

                        </li>

                    <?php } ?>

                    <!--   USER NAME -->
                    <li class="nav-item">

                        <span class="user-badge">

                            👋 <?php echo $_SESSION['name']; ?>

                        </span>

                    </li>

                    <!--   LOGOUT -->
                    <li class="nav-item">

                        <a class="logout-btn" href="/online-voting-system/logout.php">

                            Logout

                        </a>

                    </li>

                <?php } else { ?>

                    <!--   LOGIN -->
                    <li class="nav-item">

                        <a class="login-btn" href="/online-voting-system/login.php">

                            🔐 Login

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>

<!--   CSS -->
<style>

/*   NAVBAR */
.custom-navbar {

    background: rgba(15, 23, 42, 0.9);

    backdrop-filter: blur(12px);

    padding: 14px 0;

    box-shadow: 0 4px 20px rgba(0,0,0,0.2);

    position: sticky;

    top: 0;

    z-index: 999;
}

/*   LOGO */
.navbar-brand {

    font-size: 28px;

    color: white !important;

    letter-spacing: 0.5px;
}

/*   NAV LINKS */
.custom-link {

    color: rgba(255,255,255,0.85) !important;

    margin-left: 10px;

    padding: 10px 16px !important;

    border-radius: 12px;

    transition: 0.3s;

    font-weight: 500;
}

.custom-link:hover {

    background: rgba(255,255,255,0.1);

    color: white !important;

    transform: translateY(-1px);
}

/*   VOTE BUTTON */
.vote-btn {

    background: linear-gradient(
        135deg,
        #0d6efd,
        #3b82f6
    );

    color: white !important;

    padding: 10px 18px !important;

    border-radius: 12px;

    margin-left: 12px;

    text-decoration: none;

    font-weight: bold;

    transition: 0.3s;

    display: inline-block;
}

.vote-btn:hover {

    transform: translateY(-2px);

    box-shadow: 0 6px 20px rgba(13,110,253,0.4);
}

/*   LOGIN BUTTON */
.login-btn {

    background: linear-gradient(
        135deg,
        #198754,
        #20c997
    );

    color: white !important;

    padding: 10px 18px;

    border-radius: 12px;

    text-decoration: none;

    margin-left: 12px;

    font-weight: bold;

    transition: 0.3s;

    display: inline-block;
}

.login-btn:hover {

    transform: translateY(-2px);

    box-shadow: 0 6px 20px rgba(25,135,84,0.4);
}

/*   LOGOUT */
.logout-btn {

    background: rgba(220,53,69,0.15);

    color: #ff6b81 !important;

    padding: 10px 18px;

    border-radius: 12px;

    text-decoration: none;

    margin-left: 12px;

    transition: 0.3s;

    display: inline-block;

    font-weight: bold;
}

.logout-btn:hover {

    background: rgba(220,53,69,0.25);

    color: white !important;
}

/*   USER BADGE */
.user-badge {

    background: rgba(255,255,255,0.1);

    color: white;

    padding: 10px 16px;

    border-radius: 12px;

    margin-left: 12px;

    display: inline-block;

    font-weight: 500;
}

/*   MOBILE */
@media(max-width:991px) {

    .navbar-nav {

        margin-top: 15px;
    }

    .custom-link,
    .vote-btn,
    .login-btn,
    .logout-btn,
    .user-badge {

        margin-top: 10px;

        margin-left: 0;

        width: 100%;

        text-align: center;
    }
}

</style>