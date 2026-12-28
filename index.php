<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM courses' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);

$stmt = $pdo->prepare(
    'SELECT id, title, description, image, alt, level, length_weeks FROM courses'
    . $whereSql . ' ORDER BY id DESC LIMIT :limit OFFSET :offset'
);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$allCourses = $pdo->query('SELECT title, length_weeks FROM courses ORDER BY id')->fetchAll();
$totalWeeks = (int) array_sum(array_column($allCourses, 'length_weeks'));
$tips = $pdo->query('SELECT tip FROM study_tips ORDER BY id')->fetchAll();
$roadmap = $pdo->query('SELECT week_number, topics FROM roadmap ORDER BY week_number')->fetchAll();
$links = $pdo->query('SELECT name, url FROM useful_links ORDER BY id')->fetchAll();
$media = $pdo->query('SELECT type, file_name, caption, alt FROM media ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css">
  <title>Student Learning Resource Platform</title>
</head>
<body>
  <header id="home">
    <h1 class="logo">Student Resource Platform</h1>
    <nav>
      <ul id="nav-list">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="add.php">Add course</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>  </header>
 
  <div class="layout">
    <main class="hero">
      <section>
        <p class="tagline">Free resources for Herald students</p>
        <h2 class="title">Full Stack Development</h2>
        <p class="description">Full stack development is building both the front end (what users see and interact with: HTML, CSS, JavaScript) and the back end (servers, databases, and application logic) of a website or app.</p>
        <a class="btn" href="#courses">Browse courses</a>
      </section>
      <img class="img" src="Img%20and%20vid/coding_avif.webp" alt="Developer at a desk">
    </main>
 
    <aside class="sidebar">
      <h2>Study Corner</h2>
 
      <h3>Study tips</h3>
      <ol>
        <?php foreach ($tips as $tip): ?>
          <li><?= e($tip['tip']) ?></li>
        <?php endforeach; ?>
      </ol>

      <h3>Learning roadmap</h3>
      <ul>
        <?php foreach ($roadmap as $step): ?>
          <li><strong>Week <?= (int) $step['week_number'] ?>:</strong> <?= e($step['topics']) ?></li>
        <?php endforeach; ?>
      </ul>

      <h3>Useful links</h3>
      <ul>
        <?php foreach ($links as $link): ?>
          <li><a href="<?= e($link['url']) ?>"><?= e($link['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>
 
  <section id="courses" class="lay2">
    <h2 class="tit2">Featured Courses</h2>
    <p class="des2">Pick a course to start. Each one has notes, exercises and a short quiz.</p>

    <form method="get" action="index.php" class="filters">
      <input type="search" name="q" placeholder="Search" value="<?= e($search) ?>">
      <select name="filter">
        <option value="">All levels</option>
        <?php foreach (LEVELS as $level): ?>
          <option <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Search</button>
      <a href="index.php">Reset</a>
    </form>

    <?php if (!$courses): ?>
      <p class="des2">No records found.</p>
    <?php endif; ?>

    <div class="course-grid">
      <?php foreach ($courses as $course): ?>
        <article class="course">
          <?php if ($course['image'] !== ''): ?>
            <img src="<?= e(imageUrl($course['image'])) ?>" alt="<?= e($course['alt']) ?>">
          <?php endif; ?>
          <h3><?= e($course['title']) ?></h3>
          <p><?= e($course['description']) ?></p>
          <ul class="meta">
            <li>Level: <?= e($course['level']) ?></li>
            <li>Length: <?= formatDuration((int) $course['length_weeks']) ?></li>
          </ul>
          <a href="#resources">See resources</a>
          <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a>
          <a href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="pages">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php $query = http_build_query(array_filter(['q' => $search, 'filter' => $filter], 'strlen') + ['page' => $i]); ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="index.php?<?= e($query) ?>#courses"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </section>

  <section class="lay2">
    <h2 class="tit2">Course at a glance</h2>
    <ul>
      <?php foreach ($allCourses as $item): ?>
        <li><?= e($item['title']) ?> (<?= formatDuration((int) $item['length_weeks']) ?>)</li>
      <?php endforeach; ?>
    </ul>
    <p class="des2">Total study time: <?= formatDuration($totalWeeks) ?></p>
  </section>

  <section id="resources" class="lay2">
    <h2 class="tit2">Learning Resources</h2>
    <p class="des2">Useful references and practice tools. Links open in a new tab.</p>
 
    <div class="resource-grid">
      <article class="resource big">
        <h3>HTML Reference</h3>
        <p>Look up any HTML element with clear examples.</p>
        <a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener">Open MDN HTML docs</a>
      </article>
 
      <article class="resource">
        <h3>CSS Layout Guide</h3>
        <p>Learn Flexbox and Grid step by step.</p>
        <a href="https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout" target="_blank" rel="noopener">Open the layout guide</a>
      </article>
 
      <article class="resource">
        <h3>Flexbox Froggy</h3>
        <p>Practise Flexbox by solving puzzles.</p>
        <a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Play Flexbox Froggy</a>
      </article>
 
      <article class="resource">
        <h3>Grid Garden</h3>
        <p>Practise CSS Grid in a small game.</p>
        <a href="https://cssgridgarden.com/" target="_blank" rel="noopener">Play Grid Garden</a>
      </article>
 
      <article class="resource">
        <h3>MDN Web Docs</h3>
        <p>The main reference for HTML, CSS and JavaScript.</p>
        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">Open MDN</a>
      </article>
    </div>
  </section>
 
  <section id="media" class="lay2">
    <h2 class="tit2">Media Library</h2>
    <p class="des2">Watch a lesson, listen to a podcast, or look at the diagram.</p>
 
    <div class="media-layout">
      <?php foreach ($media as $item): ?>
        <figure class="media-box <?= $item['type'] === 'video' ? 'video-box' : '' ?>">
          <?php if ($item['type'] === 'video'): ?>
            <video controls src="Img%20and%20vid/<?= rawurlencode($item['file_name']) ?>"></video>
          <?php elseif ($item['type'] === 'audio'): ?>
            <audio controls src="Img%20and%20vid/<?= rawurlencode($item['file_name']) ?>"></audio>
          <?php else: ?>
            <img src="Img%20and%20vid/<?= rawurlencode($item['file_name']) ?>" alt="<?= e($item['alt']) ?>">
          <?php endif; ?>
          <figcaption><?= e($item['caption']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </section>
 
  <footer id="contact">
    <h3>Student Resource Platform</h3>
    <p>Free study resources for Herald College students.</p>
 
    <ul class="footer-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
    </ul>
 
    <p>Herald College Kathmandu | Nehalkc.com</p>
    <small>&copy; 2026 Student Resource Platform. Week 5 workshop.</small>
  </footer>
</body>
</html>
 