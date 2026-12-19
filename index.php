<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML tags, CSS Flexbox, Grid, and responsive pages.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400",
        "alt" => "Laptop showing code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "PHP & Backend Logic",
        "description" => "Build dynamic pages with arrays, loops, and functions.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400",
        "alt" => "Code editor on a screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Learn relational tables and SQL queries for web apps.",
        "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400",
        "alt" => "Laptop on a desk",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
	<title>This is a website</title>
	<link rel="stylesheet" href="Workshop1.css">
</head>
<body>

	<header>
		<h1>This is a website</h1>
		<p>Simple student learning resource page for Workshop 2</p>
	</header>

	<nav>
		<a href="#intro">Intro</a> |
		<a href="#courses">Courses</a> |
		<a href="#resources">Resources</a> |
		<a href="#media">Media</a>
	</nav>

	<div class="main-layout">
		<main>
			<section id="intro">
				<h2>Introduction</h2>
				<p>welcome to my website this is a simple website made for workshop1 this is very simple this website contains image and videos with basic css</p>
				<ul>
					<li>HTML and CSS study notes</li>
					<li>Beginner coding guides</li>
					<li>Lecture videos and audio tips</li>
				</ul>
			</section>

			<section id="courses">
				<h2>Full Stack</h2>
				<div class="card-row">
					<?php foreach ($featuredCourses as $course): ?>
						<div class="card">
							<h3><?= $course["title"] ?></h3>
							<p><?= $course["description"] ?></p>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						</div>
					<?php endforeach; ?>
				</div>

				<h3>Beginner Courses</h3>
				<div class="card-row">
					<?php foreach ($beginnerCourses as $course): ?>
						<div class="card">
							<h3><?= $course["title"] ?></h3>
							<p><?= $course["description"] ?></p>
							<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						</div>
					<?php endforeach; ?>
				</div>

				<h3>Course at a glance</h3>
				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
						<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>

				<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
			</section>

			<section id="resources">
				<h2>Study Materials</h2>
				<div class="resource">
					<div>
						<h3>HTML Sheet</h3>
						<p>Quick list of semantic tags like header, nav, main, section, and footer.</p>
					</div>

					<div>
						<h3>CSS Layout Notes</h3>
						<p>How to use CSS Flexbox, Grid, and media queries.</p>
					</div>
				</div>
			</section>

			<section id="media">
				<h2>Images, Video and Audio</h2>

				<div class="media-box">
					<img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600" alt="Students studying together with laptops">
					<p>Students working together on Workshop 1.</p>
				</div>

				<h3>Sample Video</h3>
				<video controls width="400" src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4">
					Your browser does not support the video tag.
				</video>

				<h3>Sample Audio</h3>
				<audio controls src="https://www.w3schools.com/html/horse.mp3">
					Your browser does not support the audio tag.
				</audio>
			</section>
		</main>

		<aside>
			<h3>Sidebar Notices</h3>
			<p>Reminders for Week 1 Workshop:</p>
			<ul>
				<li>Check links and closing tags</li>
				<li>Push to GitHub <b>week1</b> branch</li>
				<li>Upload with SCP to student server</li>
			</ul>
			<p><a href="https://developer.mozilla.org">MDN Web Docs</a></p>
		</aside>
	</div>

	<footer>
		<p>Week 1 Workshop - Simple Student Learning Website</p>
	</footer>

</body>
</html>