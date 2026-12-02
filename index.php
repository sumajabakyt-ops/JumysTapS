<?php
require_once __DIR__ . '/db.php';

// Вакансияларды іздеу және сүзу
$search = trim($_GET['search'] ?? '');
$city = trim($_GET['city'] ?? '');

$sql = "SELECT * FROM jobs WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR company LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($city !== '') {
    $sql .= " AND location = ?";
    $params[] = $city;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JumysTapS — Жұмысыңды тап!</title>
    <meta name="description" content="Қазақстандағы жұмыс іздеу платформасы">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php require_once __DIR__ . '/header.php'; ?>

<main>

    <section class="hero" id="home">
        <div class="container hero-content">

            <p class="eyebrow">Сенің жаңа мүмкіндігің осы жерден басталады</p>

            <h1>Өзіңе лайықты <span>жұмысты тап!</span></h1>

            <p class="hero-description">
                Қазақстандағы жұмыс орындарын зертте,
                жаңа мүмкіндіктерді аш және мансабыңа алғашқы қадам жаса.
            </p>

            <form class="search-form" method="GET" action="index.php">

                <div class="search-field">
                    <label>Қандай жұмыс іздейсің?</label>
                    <input type="text" name="search"
                        placeholder="Мысалы: дизайнер, бағдарламашы"
                        value="<?= htmlspecialchars($search) ?>">
                </div>

                <div class="search-field">
                    <label>Қала</label>
                    <select name="city">
                        <option value="">Барлық қалалар</option>
                        <?php foreach (['Алматы','Астана','Шымкент','Қарағанды','Ақтөбе'] as $c): ?>
                            <option value="<?= htmlspecialchars($c) ?>"
                                <?= $city === $c ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-primary search-button" type="submit">
                    Іздеу
                </button>

            </form>

            <p class="search-note">
                Өзіңе ұнайтын бағытты таңда да, іздеуді баста!
            </p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="hero-buttons">
                    <a href="add_job.php" class="btn btn-primary">
                        + Вакансия қосу
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <section class="jobs-section section" id="jobs">
        <div class="container">

            <div class="section-heading">
                <div>
                    <p class="eyebrow">Мүмкіндіктер әлемі</p>
                    <h2>Таңдаулы вакансиялар</h2>
                    <p class="section-description">
                        Саған сәйкес келетін жұмыс орындарын қарастыр.
                    </p>
                </div>

                <a href="index.php" class="btn btn-outline">
                    Сүзгілерді тазарту
                </a>
            </div>

            <p class="results-count">
                Вакансиялар саны: <?= count($jobs) ?>
            </p>

            <div class="jobs-grid">

                <?php foreach ($jobs as $job): ?>

                    <article class="job-card">

                        <div class="job-top">
                            <div class="company-icon blue">JT</div>
                        </div>

                        <h3>
                            <?= htmlspecialchars($job['title']) ?>
                        </h3>

                        <p class="company-name">
                            <?= htmlspecialchars($job['company']) ?>
                        </p>

                        <p class="job-location">
                            📍 <?= htmlspecialchars($job['location']) ?>
                        </p>

                        <p class="job-description">
                            <?= htmlspecialchars($job['description']) ?>
                        </p>

                        <div class="job-bottom">
                            <strong>
                                <?= htmlspecialchars($job['salary'] ?? 'Келісім бойынша') ?>
                            </strong>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if (empty($jobs)): ?>
                <p class="empty-message">
                    Әзірге вакансия табылмады.
                    Басқа сөзбен іздеп көр.
                </p>
            <?php endif; ?>

        </div>
    </section>

    <section class="advantages-section section" id="advantages">
        <div class="container">

            <div class="section-heading centered">
                <div>
                    <p class="eyebrow">Неліктен JumysTapS?</p>
                    <h2>Жұмыс іздеу оңайырақ</h2>
                    <p class="section-description">
                        Қажетті мүмкіндіктерді бір жерден табуға көмектесеміз.
                    </p>
                </div>
            </div>

            <div class="advantages-grid">

                <article class="advantage-card">
                    <div class="advantage-icon">🔎</div>
                    <h3>Ыңғайлы іздеу</h3>
                    <p>Вакансияларды мамандық пен қала бойынша ізде.</p>
                </article>

                <article class="advantage-card">
                    <div class="advantage-icon">💼</div>
                    <h3>Әртүрлі мүмкіндіктер</h3>
                    <p>Әртүрлі мамандықтар мен жұмыс орындарын зертте.</p>
                </article>

                <article class="advantage-card">
                    <div class="advantage-icon">🚀</div>
                    <h3>Жаңа бастама</h3>
                    <p>Мансап жолындағы келесі қадамыңды жоспарла.</p>
                </article>

            </div>
        </div>
    </section>

    <section class="employer-section section" id="employers">
        <div class="container employer-content">

            <div>
                <p class="eyebrow">Жұмыс берушілерге</p>
                <h2>Командаңа лайықты маман іздеп жүрсің бе?</h2>
                <p>
                    JumysTapS арқылы бос жұмыс орындарын жарияла.
                </p>
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add_job.php" class="btn btn-primary">
                    + Вакансия жариялау
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">
                    Жүйеге кіру
                </a>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php require_once __DIR__ . '/footer.php'; ?>

<script src="script.js"></script>

</body>
</html>