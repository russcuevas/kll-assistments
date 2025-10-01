<?php
session_start();
include 'database/connection.php';

// Get course ID from URL
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch course details
$stmt = $conn->prepare("SELECT * FROM tbl_courses WHERE id = :id");
$stmt->bindParam(':id', $course_id, PDO::PARAM_INT);
$stmt->execute();
$course = $stmt->fetch(PDO::FETCH_ASSOC);

// Redirect if course not found
if (!$course) {
    header("Location: index.php");
    exit;
}

// Decode course pictures
$images = json_decode($course['course_picture'], true);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($course['course_name']) ?> - Course Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Slick Carousel CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css" />
    <link href="assets/css/bot.css" rel="stylesheet" />

    <style>
        body {
            background-color: #fafafa;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding-bottom: 40px;
        }

        .container {
            max-width: 900px;
        }

        .back-btn {
            font-weight: 600;
        }

        h1.course-title {
            font-weight: 700;
            font-size: 2.8rem;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .carousel-container {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .slick-slide img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 12px;
            user-select: none;
        }

        .course-description {
            font-size: 1.125rem;
            line-height: 1.7;
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.07);
        }

        .btn-secondary {
            background-color: #7d0a0a;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #fec653;
            color: #000;
        }

        /* Dark Mode (optional) */
        body.dark-mode {
            background-color: #121212;
            color: #eee;
        }

        body.dark-mode .course-description {
            background: #1e1e1e;
            box-shadow: 0 4px 18px rgba(255, 255, 255, 0.1);
        }

        body.dark-mode .btn-secondary {
            background-color: #fec653;
            color: #000;
        }

        body.dark-mode .btn-secondary:hover {
            background-color: #7d0a0a;
            color: #fff;
        }

        /* Dark mode toggle */
        .dark-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #7d0a0a;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        .dark-toggle:hover {
            background-color: #fec653;
            color: #000;
        }
    </style>
</head>

<body>

    <div class="container my-5">

        <a href="index.php" class="btn btn-secondary back-btn mb-4">← Back to Homepage</a>

        <h1 class="course-title"><?= htmlspecialchars($course['course_name']) ?></h1>

        <div class="carousel-container mb-4">
            <?php if (!empty($images) && is_array($images)): ?>
                <div class="slick-slider">
                    <?php foreach ($images as $img): ?>
                        <div>
                            <img src="public/courses/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>" />
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <img src="assets/images/default-course.jpg" alt="Default Course Image" class="img-fluid rounded" />
            <?php endif; ?>
        </div>

        <div class="course-description">
            <p><?= nl2br(htmlspecialchars($course['course_description'] ?? 'No description available.')) ?></p>
        </div>
    </div>


    <?php include 'chatbot.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.slick-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 3000,
                adaptiveHeight: true,
                fade: false,
                cssEase: 'ease-in-out'
            });

            // Dark Mode Toggle Logic
            const toggleBtn = document.getElementById('darkToggle');
            const body = document.body;

            // Load saved theme from localStorage
            if (localStorage.getItem('theme') === 'dark') {
                body.classList.add('dark-mode');
            }

            toggleBtn.addEventListener('click', () => {
                body.classList.toggle('dark-mode');
                if (body.classList.contains('dark-mode')) {
                    localStorage.setItem('theme', 'dark');
                } else {
                    localStorage.setItem('theme', 'light');
                }
            });
        });
    </script>

</body>

</html>
