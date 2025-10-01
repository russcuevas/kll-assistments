<?php
session_start();
include 'database/connection.php';

// FETCH COURSES
$get_course = "SELECT * FROM tbl_courses";
$stmt = $conn->query($get_course);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KLL - Homepage</title>

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/kll-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/homepage.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css" />
    <link href="assets/css/bot.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        header {
            background: url('assets/images/banner.jpg') no-repeat center center/cover;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px #000;
            margin-bottom: 20px;
        }

        .course-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 15px;
            overflow: hidden;
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .slick-container img {
            border-radius: 10px;
            transition: transform 0.5s ease;
            width: 100%;
            height: auto;
        }

        .slick-container img:hover {
            transform: scale(1.05) rotate(1deg);
        }

        .learn-btn {
            background-color: #7D0A0A;
            border: none;
        }

        .learn-btn:hover {
            background-color: #FEC653;
            color: #000;
        }

        .dark-mode {
            background-color: #121212 !important;
            color: white !important;
        }

        .dark-mode .course-card {
            background-color: #1e1e1e;
            color: #fff;
        }

        .dark-mode .learn-btn {
            background-color: #FEC653;
            color: #000;
        }

        .dark-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #7D0A0A;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 20px;
            z-index: 9999;
            transition: background-color 0.3s ease;
        }

        .dark-mode .text-muted {
            color: #ffffff !important;
        }

        .dark-toggle:hover {
            background-color: #FEC653;
            color: #000;
        }

        .dark-mode .form-check-label {
            color: white !important;
        }

        .dark-mode header h1 {
            color: #FEC653 !important;
        }

        .nav-link.active {
            color: #FEC653 !important;
        }

        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #7D0A0A;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .logo-preloader {
            border-radius: 50px !important;
            width: 100px;
            animation: tibok 1s infinite;
        }

        @keyframes tibok {

            0%,
            50%,
            100% {
                transform: scale(1);
            }

            25%,
            75% {
                transform: scale(1.2);
            }
        }

        .pagination .page-item.active .page-link {
            background-color: #7D0A0A !important;
            border-color: #7D0A0A !important;
            color: #fff !important;
        }

        .pagination .page-link {
            color: #7D0A0A;
        }

        .pagination .page-link:hover {
            background-color: #FEC653;
            color: #7D0A0A;
        }
    </style>
</head>

<body>

    <!-- Preloader -->
    <div id="preloader">
        <img class="logo-preloader" src="assets/images/kll-logo.jpg" alt="UB Logo">
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" id="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img style="height: 60px" src="assets/images/kll-logo.jpg" alt="UB Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="home.php">Overview</a></li>
                        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/admin_login.php">Admin Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Examiners Login</a></li>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">My Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/logout.php">Logout</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header>
        <h1>FUTURE</h1>
    </header>




    <!-- Course Section -->
    <div class="container">
        <h3 class="mt-5 text-center">📚 Offered Courses</h3>
        <div class="form-check form-switch ">
            <input class="form-check-input" type="checkbox" role="switch" id="darkToggle">
            <label class="form-check-label text-dark" for="darkToggle">Dark Mode</label>
        </div>
        <div class="row mt-4">
            <?php foreach ($courses as $course): ?>
                <div class="col-12 col-sm-6 col-md-4 mb-4 d-flex align-items-stretch">
                    <div class="course-card d-flex flex-column">
                        <div class="slick-container">
                            <?php $images = json_decode($course['course_picture'], true); ?>
                            <?php if (!empty($images) && is_array($images)): ?>
                                <?php foreach ($images as $image): ?>
                                    <img style="height: 250px; object-fit: cover;" src="public/courses/<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>">
                                <?php endforeach; ?>
                            <?php else: ?>
                                <img style="height: 250px; object-fit: cover;" src="assets/images/default-course.jpg" alt="Default Image">
                            <?php endif; ?>
                        </div>
                        <h4 class="mt-3"><?= htmlspecialchars($course['course_name']) ?></h4>
                        <p class="text-muted">
                            <?= htmlspecialchars(strlen($course['course_description']) > 80
                                ? substr($course['course_description'], 0, 80) . '...'
                                : $course['course_description']) ?>
                        </p>
                        <div class="mt-auto">
                            <a href="view_course.php?id=<?= $course['id'] ?>" class="btn learn-btn w-100 text-white">Learn More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Chatbot -->
    <?php include 'chatbot.php' ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.slick-container').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                dots: true,
                arrows: true,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 2000,
                adaptiveHeight: true
            });
        });

        // Hide preloader
        setTimeout(() => {
            document.getElementById('preloader').style.display = 'none';
        }, 1500);
    </script>

    <script>
        const toggleSwitch = document.getElementById('darkToggle');
        const themeLabel = document.querySelector('.form-check-label');

        // On switch toggle
        toggleSwitch.addEventListener('change', () => {
            document.body.classList.toggle('dark-mode', toggleSwitch.checked);
            localStorage.setItem('theme', toggleSwitch.checked ? 'dark' : 'light');
        });

        // Load saved theme on page load
        window.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                toggleSwitch.checked = true;
            }
        });
    </script>

</body>

</html>