
<?php

require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn the foundations of HTML, CSS and building websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80",
        "alt" => "Laptop displaying a digital learning workspace",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn"
    ],

    [
        "title" => "Python Basics",
        "description" => "Understand variables, conditions, loops and functions.",
        "image" => "https://images.unsplash.com/photo-1555940994-7e1b5f7f7f0e?auto=format&fit=crop&w=700&q=80",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "7 weeks"
        ],
        "link" => "https://docs.python.org/3/tutorial/"
    ],

    [
        "title" => "Academic Skills",
        "description" => "Improve research, note-taking and time management.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80",
        "alt" => "Notebook and laptop on a study desk",
        "category" => [
            "Name" => "Study skills",
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.open.edu/openlearn/"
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
    <title>LearningZone | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="site-header" id="home">
        <section class="brand">
            <section>
                <h1>LearningZone</h1>
                <p>Learn something new every day</p>
            </section>
        </section>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main class="page-layout">

        <section class="main-content">

            <section class="welcome">
                <div>
                    <p class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</p>
                    <h2>Learn better.<br><span>Achieve more.</span></h2>
                    <p>Explore useful courses, study materials and resources to help you reach your academic goals.</p>
                    <a class="primary-button" href="#courses">Explore courses</a>
                </div>

                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=900&q=80" alt="Books arranged on a library shelf">
            </section>

            <!-- POPULAR COURSES -->

            <section id="courses" class="section">

                <header class="section-heading">
                    <div>
                        <p class="eyebrow">KEEP GROWING</p>
                        <h2>Popular courses</h2>
                    </div>
                </header>

                <section class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <div class="card-body">

                                <span class="tag">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">
                                    Start learning
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </section>

            </section>

            <!-- BEGINNER COURSES -->

            <section class="section">

                <header class="section-heading">
                    <div>
                        <p class="eyebrow">START HERE</p>
                        <h2>Beginner Courses</h2>
                    </div>
                </header>

                <section class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <div class="card-body">

                                <span class="tag">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">
                                    Start learning
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </section>

            </section>

            <!-- COURSE AT A GLANCE -->

            <section class="section">

                <header class="section-heading">
                    <div>
                        <p class="eyebrow">QUICK OVERVIEW</p>
                        <h2>Course at a glance</h2>
                    </div>
                </header>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

                <p>Total study time: <?= $totalWeeks ?> weeks</p>

            </section>

            <!-- LEARNING RESOURCES -->

            <section id="resources" class="section resources-section">

                <header class="section-heading">
                    <div>
                        <p class="eyebrow">STUDY SMARTER</p>
                        <h2>Learning resources</h2>
                    </div>
                </header>

                <section class="resource-list">

                    <article class="resource-item">
                        <span class="resource-symbol">01</span>
                        <div>
                            <h3>Lecture notes</h3>
                            <p>Organized notes and key concepts for your modules.</p>
                        </div>
                        <a href="https://www.khanacademy.org/" target="_blank">Open</a>
                    </article>

                    <article class="resource-item">
                        <span class="resource-symbol">02</span>
                        <div>
                            <h3>Practice exercises</h3>
                            <p>Test your understanding with practical activities.</p>
                        </div>
                        <a href="https://www.w3schools.com/" target="_blank">Open</a>
                    </article>

                    <article class="resource-item">
                        <span class="resource-symbol">03</span>
                        <div>
                            <h3>Research library</h3>
                            <p>Discover articles and information for assignments.</p>
                        </div>
                        <a href="https://scholar.google.com/" target="_blank">Open</a>
                    </article>

                </section>

            </section>

            <!-- MULTIMEDIA -->

            <section id="media" class="section media-section">

                <header class="section-heading">
                    <div>
                        <p class="eyebrow">LEARN THROUGH MEDIA</p>
                        <h2>Multimedia classroom</h2>
                    </div>
                </header>

                <figure class="feature-figure">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=85" alt="Students learning together in a classroom">
                    <figcaption>Learning is more effective when ideas are shared and explored together.</figcaption>
                </figure>

                <section class="media-grid">

                    <article class="media-card">
                        <h3>Video lesson</h3>
                        <video controls poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80">
                            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                            Your browser does not support video.
                        </video>
                        <p>Watch a short sample video lesson.</p>
                    </article>

                    <article class="media-card">
                        <h3>Audio lesson</h3>
                        <img src="https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=900&q=80" alt="Headphones used for listening to an audio lesson">
                        <audio controls>
                            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>
                        <p>Listen to an audio sample while you study.</p>
                    </article>

                </section>

            </section>

            <!-- ABOUT -->

            <section id="about" class="section about-section">
                <p class="eyebrow">ABOUT LEARNINGZONE</p>
                <h2>A space built for curious minds</h2>
                <p>LearningZone brings learning materials, useful links and multimedia resources together in one simple place. It is designed to help students stay curious, organized and motivated.</p>
            </section>

        </section>

        <!-- SIDEBAR -->

        <aside class="sidebar">

            <section class="side-card profile-card">
                <span class="profile-circle">S</span>
                <h2>Welcome, Learner!</h2>
                <p>Your next learning goal is waiting for you.</p>
                <a href="#courses">Browse courses</a>
            </section>

            <section class="side-card">
                <h2>Study checklist</h2>
                <ul class="check-list">
                    <li>Review lecture notes</li>
                    <li>Complete one practice task</li>
                    <li>Read for 30 minutes</li>
                    <li>Revise key concepts</li>
                </ul>
            </section>

            <section class="side-card announcement">
                <p class="eyebrow">ANNOUNCEMENT</p>
                <h2>Keep your learning consistent</h2>
                <p>Set a small daily goal and make steady progress throughout the week.</p>
            </section>

            <section class="side-card">
                <h2>Useful links</h2>
                <ul class="link-list">
                    <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                    <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
                </ul>
            </section>

        </aside>

    </main>

    <footer class="site-footer">
        <section>
            <h2>LearningZone</h2>
            <p>Learn something new every day.</p>
        </section>
        <p>© 2026 LearningZone. Created for student learning.</p>
    </footer>

</body>
</html>
