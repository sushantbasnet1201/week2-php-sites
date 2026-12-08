
<?php
require_once __DIR__ . '/functions.php';


$featuredCourses = [

    [
        "number" => "01",
        "title" => "Web development",
        "description" => "Understand how websites are structured and styled using HTML and CSS.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80",
        "alt" => "Laptop showing a programming workspace",

        "category" => [
            "Name" => "TECHNOLOGY",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "number" => "02",
        "title" => "Mathematics",
        "description" => "Review important ideas, work through examples and practise problem-solving.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=800&q=80",
        "alt" => "Mathematical equations on a chalkboard",

        "category" => [
            "Name" => "SCIENCE",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],

    [
        "number" => "03",
        "title" => "English skills",
        "description" => "Build confidence in grammar, vocabulary, reading and communication.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80",
        "alt" => "Open notebook and pen on a desk",

        "category" => [
            "Name" => "LANGUAGE",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];



$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

// Create course summaries
$courseSummaries = getCourseSummaries(
    $featuredCourses
);

// Calculate total study weeks
$totalWeeks = getTotalWeeks(
    $featuredCourses
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="LearnHub brings useful study materials and learning resources together for students.">

    <title>LearnHub — Student Learning Resources</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>


    <header class="site-header" id="home">

        <div class="container header-inner">

            <a class="brand" href="#home" aria-label="LearnHub home">

                <span class="brand-mark">L</span>

                <span class="brand-name">learnhub</span>

            </a>

            <nav class="main-nav" aria-label="Main navigation">

                <a href="#home">Home</a>

                <a href="#courses">Subjects</a>

                <a href="#resources">Resources</a>

                <a href="#media">Classroom</a>

                <a href="#about">About</a>

            </nav>

            <a class="nav-cta" href="#resources">
                Start learning <span aria-hidden="true">↗</span>
            </a>

        </div>

    </header>


    <main>


        <section class="hero">

            <div class="container hero-inner">

                <div class="hero-copy">

                    <p class="eyebrow">A PLACE TO LEARN AND GROW</p>

                    <h1>
                        Good learning<br>
                        starts <span>with curiosity.</span>
                    </h1>

                    <p class="hero-lead">
                        Find study notes, helpful links and learning materials
                        in one simple place. Learn at your own pace and come
                        back whenever you need.
                    </p>

                    <div class="hero-buttons">

                        <a class="button button-primary" href="#courses">
                            Explore subjects <span aria-hidden="true">→</span>
                        </a>

                        <a class="button button-quiet" href="#media">
                            View classroom
                        </a>

                    </div>

                    <p class="hero-footnote">
                        <span class="small-check">✓</span>
                        Made for students, by learning.
                    </p>

                </div>

                <figure class="hero-figure">

                    <img
                        src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1100&q=85"
                        alt="Students working together around a table"
                    >

                    <figcaption>
                        Learning is better when ideas are shared.
                    </figcaption>

                </figure>

            </div>

        </section>



        <section class="quick-facts" aria-label="Platform overview">

            <div class="container facts-inner">

                <p>
                    <strong>Study</strong>
                    <span>at your own pace</span>
                </p>

                <p>
                    <strong>Explore</strong>
                    <span>different subjects</span>
                </p>

                <p>
                    <strong>Discover</strong>
                    <span>useful resources</span>
                </p>

            </div>

        </section>


        <!-- COURSES SECTION -->

        <section class="section" id="courses">

            <div class="container">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">SUBJECTS</p>
                        <h2>Choose what to learn</h2>
                    </div>

                    <p class="section-intro">
                        A few starting points for your learning journey.
                    </p>

                </div>


                <div class="subject-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="subject-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <div class="subject-body">

                                <p class="subject-label">

                                    <?= $course["number"] . " / " . $course["category"]["Name"] ?>

                                </p>

                                <h3>
                                    <?= $course["title"] ?>
                                </h3>

                                <p>
                                    <?= $course["description"] ?>
                                </p>

                                <p>
                                    <small>
                                        <?= $course["category"]["Level"] ?>
                                        ·
                                        <?= formatDuration((int) $course["category"]["Length"]) ?>
                                    </small>
                                </p>

                                <a href="#resources">
                                    Explore resources <span>→</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>


                <div class="section-heading">

                    <div>
                        <p class="eyebrow">BEGINNER LEVEL</p>
                        <h2>Beginner Courses</h2>
                    </div>

                    <p class="section-intro">
                        Courses selected for beginner learners.
                    </p>

                </div>


                <div class="subject-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="subject-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <div class="subject-body">

                                <p class="subject-label">

                                    <?= $course["number"] . " / " . $course["category"]["Name"] ?>

                                </p>

                                <h3>
                                    <?= $course["title"] ?>
                                </h3>

                                <p>
                                    <?= $course["description"] ?>
                                </p>

                                <p>
                                    <small>
                                        <?= $course["category"]["Level"] ?>
                                        ·
                                        <?= formatDuration((int) $course["category"]["Length"]) ?>
                                    </small>
                                </p>

                                <a href="#resources">
                                    Explore resources <span>→</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>


                <div class="course-overview">

                    <div class="section-heading">

                        <div>
                            <p class="eyebrow">QUICK OVERVIEW</p>
                            <h2>Course at a glance</h2>
                        </div>

                    </div>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li>
                                <?= $summary ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>


                    <p>
                        <strong>
                            Total study time:
                            <?= formatDuration($totalWeeks) ?>
                        </strong>
                    </p>

                </div>

            </div>

        </section>


        <section class="section resource-section" id="resources">

            <div class="container resource-layout">

                <div class="resource-main">

                    <div class="section-heading resource-heading">

                        <div>
                            <p class="eyebrow">STUDY LIBRARY</p>
                            <h2>Useful resources</h2>
                        </div>

                    </div>


                    <article class="resource-row">

                        <span class="resource-type type-html">HTML</span>

                        <div class="resource-copy">

                            <h3>HTML: the basics</h3>

                            <p>
                                Learn about elements, attributes, headings,
                                links and page structure.
                            </p>

                            <small>Beginner guide · MDN Web Docs</small>

                        </div>

                        <a
                            class="resource-link"
                            href="https://developer.mozilla.org/en-US/docs/Learn/HTML"
                            target="_blank"
                            rel="noopener"
                            aria-label="Open HTML basics guide"
                        >↗</a>

                    </article>


                    <article class="resource-row">

                        <span class="resource-type type-css">CSS</span>

                        <div class="resource-copy">

                            <h3>CSS layout: Flexbox and Grid</h3>

                            <p>
                                Explore ways to arrange content and make pages
                                fit different screens.
                            </p>

                            <small>Beginner guide · MDN Web Docs</small>

                        </div>

                        <a
                            class="resource-link"
                            href="https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout"
                            target="_blank"
                            rel="noopener"
                            aria-label="Open CSS layout guide"
                        >↗</a>

                    </article>


                    <article class="resource-row">

                        <span class="resource-type type-study">TIP</span>

                        <div class="resource-copy">

                            <h3>Study skills and planning</h3>

                            <p>
                                Find ideas for organising your time, notes
                                and independent study.
                            </p>

                            <small>Study support · OpenLearn</small>

                        </div>

                        <a
                            class="resource-link"
                            href="https://www.open.edu/openlearn/education-development"
                            target="_blank"
                            rel="noopener"
                            aria-label="Open study skills resources"
                        >↗</a>

                    </article>


                    <article class="resource-row">

                        <span class="resource-type type-learn">WEB</span>

                        <div class="resource-copy">

                            <h3>Free lessons and practice</h3>

                            <p>
                                Explore lessons and exercises across a range
                                of school subjects.
                            </p>

                            <small>Online learning · Khan Academy</small>

                        </div>

                        <a
                            class="resource-link"
                            href="https://www.khanacademy.org/"
                            target="_blank"
                            rel="noopener"
                            aria-label="Open Khan Academy"
                        >↗</a>

                    </article>

                </div>


                <!-- SIDEBAR -->

                <aside class="sidebar">

                    <section class="side-panel">

                        <p class="eyebrow">STUDENT NOTICEBOARD</p>

                        <h3>Latest updates</h3>

                        <div class="notice">

                            <time datetime="2026-12-01">01 DEC 2026</time>

                            <p>
                                Welcome to LearnHub. Take a look around
                                and explore the available study sections.
                            </p>

                        </div>

                        <div class="notice">

                            <span class="notice-date">STUDY REMINDER</span>

                            <p>
                                Try setting one small learning goal before
                                you begin each study session.
                            </p>

                        </div>

                    </section>


                    <section class="side-panel">

                        <p class="eyebrow">QUICK LINKS</p>

                        <h3>Keep these handy</h3>

                        <ul class="quick-links">

                            <li>
                                <a href="https://www.w3schools.com/" target="_blank" rel="noopener">
                                    W3Schools <span>↗</span>
                                </a>
                            </li>

                            <li>
                                <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">
                                    MDN Web Docs <span>↗</span>
                                </a>
                            </li>

                            <li>
                                <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                                    Khan Academy <span>↗</span>
                                </a>
                            </li>

                        </ul>

                    </section>

                </aside>

            </div>

        </section>


        <section class="section media-section" id="media">

            <div class="container">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">CLASSROOM</p>
                        <h2>Watch and listen</h2>
                    </div>

                    <p class="section-intro">
                        Learning materials can include more than written notes.
                    </p>

                </div>


                <div class="media-layout">

                    <article class="video-panel">

                        <div class="media-heading">

                            <div>
                                <p class="eyebrow">VIDEO LESSON</p>
                                <h3>Inside the classroom</h3>
                            </div>

                            <span class="media-number">01</span>

                        </div>

                        <video controls preload="metadata" playsinline>

                            <source src="assets/classroom-teaching.mp4" type="video/mp4">

                            Your browser does not support the video element.

                        </video>

                        <p class="media-description">
                            A classroom teaching video provided for this assignment.
                        </p>

                    </article>


                    <article class="audio-panel">

                        <div class="audio-art" aria-hidden="true">
                            <span>♫</span>
                        </div>

                        <p class="eyebrow">AUDIO SAMPLE</p>

                        <h3>Listen and learn</h3>

                        <p class="audio-description">
                            Use the audio player below to listen to the sample sound.
                        </p>

                        <audio controls preload="metadata">

    <source src="assets/pani muni macha.mp3" type="audio/mpeg">

    Your browser does not support the audio element.

</audio>

                        <small>Audio sample · HTML5 audio</small>

                    </article>

                </div>

            </div>

        </section>


        <section class="about-section" id="about">

            <div class="container about-content">

                <div>

                    <p class="eyebrow">ABOUT THIS PLATFORM</p>

                    <h2>
                        Learning resources,<br>
                        all in one place.
                    </h2>

                </div>

                <p>
                    LearnHub is a student learning resource platform created
                    to make study materials easier to find. It brings together
                    subject information, useful learning links and multimedia
                    content in a clear and simple layout.
                </p>

            </div>

        </section>

    </main>


    <footer class="site-footer">

        <div class="container footer-content">

            <a class="brand footer-brand" href="#home">

                <span class="brand-mark">L</span>

                <span class="brand-name">learnhub</span>

            </a>

            <p>A simple space for everyday learning.</p>

            <small>© 2026 LearnHub · Student project</small>

        </div>

    </footer>

</body>

</html>
