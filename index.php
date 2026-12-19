
<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

// Get real Resources data from database
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceType, ResourceURL, ResourceImage
     FROM Resources
     ORDER BY ResourceID DESC'
);

$stmt->execute();
$resources = $stmt->fetchAll();

// Existing course data from Week 2
$featuredCourses = [
    [
        "title" => "Computer Science",
        "description" => "Explore programming, software development and computer systems.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80",
        "alt" => "Computer and technology",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Business Studies",
        "description" => "Learn about management, marketing and business strategies.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80",
        "alt" => "Business documents and workspace",
        "category" => [
            "Name" => "Business",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Develop coding skills using programming concepts and practice.",
        "image" => "https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=700&q=80",
        "alt" => "Programming on a computer screen",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySpace | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <h1 class="logo">StudySpace<span>.</span></h1>

            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="add.php">Add Resource</a></li>
                    <li><a href="#about">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="container hero-content">
                <div class="hero-text">
                    <p class="tagline">YOUR LEARNING JOURNEY STARTS HERE</p>
                    <h2>Learn smarter.<br>Grow further.</h2>

                    <p>
                        Discover useful learning materials, explore courses,
                        and build skills for your future.
                    </p>

                    <a href="#courses" class="btn">Explore Resources</a>
                </div>

                <figure class="hero-image">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
                         alt="Students studying together">
                    <figcaption>Learning and growing together</figcaption>
                </figure>
            </div>
        </section>

        <!-- Courses Section -->
        <section class="courses section" id="courses">
            <div class="container">
                <p class="tagline">EXPLORE YOUR INTERESTS</p>
                <h2>Popular Learning Categories</h2>

                <p class="section-description">
                    Explore subjects and find resources to support your studies.
                </p>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card">
                            <figure>
                                <img src="<?= htmlspecialchars($course['image']) ?>"
                                     alt="<?= htmlspecialchars($course['alt']) ?>">

                                <figcaption>
                                    <?= htmlspecialchars($course['category']['Name']) ?>
                                </figcaption>
                            </figure>

                            <div class="card-content">
                                <h3><?= htmlspecialchars($course['title']) ?></h3>

                                <p><?= htmlspecialchars($course['description']) ?></p>

                                <a href="#resources">View Resources &rarr;</a>

                                <p>
                                    <?= htmlspecialchars(formatDuration((int)$course['category']['Length'])) ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>

                </div>

                <!-- Beginner Courses -->
                <div class="beginner-section">
                    <h2>Beginner Courses</h2>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="course-card">
                                <figure>
                                    <img src="<?= htmlspecialchars($course['image']) ?>"
                                         alt="<?= htmlspecialchars($course['alt']) ?>">

                                    <figcaption>
                                        <?= htmlspecialchars($course['category']['Name']) ?>
                                    </figcaption>
                                </figure>

                                <div class="card-content">
                                    <h3><?= htmlspecialchars($course['title']) ?></h3>

                                    <p><?= htmlspecialchars($course['description']) ?></p>

                                    <a href="#resources">View Resources &rarr;</a>
                                </div>
                            </article>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- Course Summary -->
                <div class="course-summary">
                    <h2>Course at a Glance</h2>

                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Study Time -->
                <div class="study-time">
                    <h2>Study Time</h2>
                    <p>Total study time: <?= $totalWeeks ?> weeks</p>
                </div>

            </div>
        </section>

        <!-- Resources Section -->
        <section class="resources section" id="resources">
            <div class="container">

                <p class="tagline">STUDY MATERIALS</p>
                <h2>Learning Resources</h2>

                <p class="section-description">
                    Explore learning resources stored in our database.
                </p>

                <div class="resource-grid">

                    <?php if (!$resources): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($resources as $resource): ?>

                        <article class="resource-card">

                            <?php if (!empty($resource['ResourceImage'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($resource['ResourceImage']) ?>"
                                    alt="<?= htmlspecialchars($resource['Title']) ?>"
                                >
                            <?php endif; ?>

                            <h3>
                                <?= htmlspecialchars($resource['Title']) ?>
                            </h3>

                            <p>
                                Type:
                                <?= htmlspecialchars($resource['ResourceType']) ?>
                            </p>

                            <?php if (!empty($resource['ResourceURL'])): ?>
                                <a href="<?= htmlspecialchars($resource['ResourceURL']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Open Resource &rarr;
                                </a>
                            <?php endif; ?>

                            <p>
                                <a href="edit.php?id=<?= (int)$resource['ResourceID'] ?>">Edit</a>
                                |
                                <a href="delete.php?id=<?= (int)$resource['ResourceID'] ?>">Delete</a>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

                <p>
                    <a href="add.php" class="btn">Add New Resource</a>
                </p>

                <!-- Video Learning -->
                <div class="media-section">
                    <h3>Video Learning</h3>
                    <p>Watch educational videos to improve your knowledge and skills.</p>

                    <video controls width="100%">
                        <source src="https://www.w3schools.com/html/mov_bbb.mp4"
                                type="video/mp4">
                        Your browser does not support the video element.
                    </video>
                </div>

                <!-- Audio Learning -->
                <div class="media-section">
                    <h3>Audio Learning</h3>
                    <p>Listen to audio while studying or revising your lessons.</p>

                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.mp3"
                                type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>

            </div>
        </section>

        <!-- About Section -->
        <section class="about section" id="about">
            <div class="container about-content">
                <div>
                    <p class="tagline">ABOUT STUDYSPACE</p>
                    <h2>A place for every learner</h2>

                    <p>
                        StudySpace is a student-focused learning platform designed
                        to make educational resources easier to discover and access.
                        Students can explore study notes, tutorials, courses and
                        useful websites in one place.
                    </p>
                </div>
            </div>
        </section>

    </main>

    <!-- Sidebar -->
    <aside class="sidebar container">
        <div class="sidebar-content">

            <div>
                <h3>Study Tip</h3>
                <p>Break your study sessions into smaller tasks and take regular breaks.</p>
            </div>

            <div>
                <h3>Learning Reminder</h3>
                <p>Stay curious, practise consistently and keep track of your progress.</p>
            </div>

        </div>
    </aside>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <h2>Shreya Ghising</h2>
            <p>Helping students learn, explore and succeed.</p>
            <p>&copy; 2026 StudySpace. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
