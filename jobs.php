

<?php
require_once __DIR__ . '/db.php';

// Пайдаланушының жүйеге кіргенін тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 1. Іздеу параметрлері
$search = trim($_GET['search'] ?? '');
$city = trim($_GET['city'] ?? '');
$date = trim($_GET['date'] ?? '');
$sort = $_GET['sort'] ?? 'newest';

// 2. Бетті анықтау
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

$limit = 5;
$offset = ($page - 1) * $limit;

// 3. Сұрыптау нұсқаларын тексеру
$sortOptions = [
    'newest' => 'jobs.created_at DESC',
    'oldest' => 'jobs.created_at ASC',
    'title' => 'jobs.title ASC'
];

if (!isset($sortOptions[$sort])) {
    $sort = 'newest';
}

$orderBy = $sortOptions[$sort];

// 4. SQL шарттарын дайындау
$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = "(
        jobs.title LIKE ?
        OR jobs.company LIKE ?
        OR jobs.description LIKE ?
    )";

    $keyword = "%$search%";

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

if ($city !== '') {
    $conditions[] = "jobs.location = ?";
    $params[] = $city;
}

// Жарияланған күні бойынша сүзу
if ($date !== '') {
    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if ($dateObject && $dateObject->format('Y-m-d') === $date) {
        $conditions[] = "jobs.created_at >= ?
                         AND jobs.created_at < DATE_ADD(?, INTERVAL 1 DAY)";

        $params[] = $date;
        $params[] = $date;
    } else {
        $date = '';
    }
}

// 5. WHERE шартын құрастыру
$where = '';

if (!empty($conditions)) {
    $where = ' WHERE ' . implode(' AND ', $conditions);
}

// 6. Жалпы вакансия санын анықтау
$countSql = "SELECT COUNT(*) FROM jobs" . $where;

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalJobs = (int)$countStmt->fetchColumn();

// 7. Беттер санын есептеу
$totalPages = (int)ceil($totalJobs / $limit);

// Қолданыстағы бет шегінен шықпау
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// 8. Вакансияларды алу
$sql = "SELECT jobs.*, users.name AS author
        FROM jobs
        JOIN users ON jobs.user_id = users.id
        $where
        ORDER BY $orderBy
        LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 9. Пагинация сілтемелеріне арналған параметрлер
$queryParams = [
    'search' => $search,
    'city' => $city,
    'date' => $date,
    'sort' => $sort
];

include __DIR__ . '/header.php';
?>

<main class="section">
    <div class="container">

        <h2>Жұмыс орындары</h2>

        <p>Барлық вакансия саны: <?= $totalJobs ?></p>

        <a href="add_job.php" class="btn btn-primary">
            + Вакансия қосу
        </a>

        <!-- Іздеу және сүзгілеу -->
        <form method="GET" action="jobs.php"
              class="auth-form">

            <label>Вакансияны іздеу:</label>

            <input
                type="text"
                name="search"
                placeholder="Жұмыс атауы немесе компания..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <label>Қала бойынша сүзу:</label>

            <select name="city">
                <option value="">Барлық қалалар</option>

                <option value="Алматы"
                    <?= $city === 'Алматы' ? 'selected' : '' ?>>
                    Алматы
                </option>

                <option value="Астана"
                    <?= $city === 'Астана' ? 'selected' : '' ?>>
                    Астана
                </option>

                <option value="Шымкент"
                    <?= $city === 'Шымкент' ? 'selected' : '' ?>>
                    Шымкент
                </option>

                <option value="Қарағанды"
                    <?= $city === 'Қарағанды' ? 'selected' : '' ?>>
                    Қарағанды
                </option>

                <option value="Ақтөбе"
                    <?= $city === 'Ақтөбе' ? 'selected' : '' ?>>
                    Ақтөбе
                </option>
            </select>

            <label>Жарияланған күні:</label>

            <input
                type="date"
                name="date"
                value="<?= htmlspecialchars($date) ?>"
            >

            <label>Сұрыптау:</label>

            <select name="sort">

                <option value="newest"
                    <?= $sort === 'newest' ? 'selected' : '' ?>>
                    Алдымен жаңалары
                </option>

                <option value="oldest"
                    <?= $sort === 'oldest' ? 'selected' : '' ?>>
                    Алдымен ескілері
                </option>

                <option value="title"
                    <?= $sort === 'title' ? 'selected' : '' ?>>
                    Атауы бойынша
                </option>

            </select>

            <button type="submit" class="btn btn-primary">
                Іздеу
            </button>

            <a href="jobs.php" class="btn btn-outline">
                Сүзгілерді тазарту
            </a>

        </form>

        <hr>

        <!-- Вакансиялар тізімі -->
        <?php if (count($jobs) > 0): ?>

            <?php foreach ($jobs as $job): ?>

                <div class="job-card">

                    <h3>
                        <?= htmlspecialchars($job['title']) ?>
                    </h3>

                    <p>
                        Компания:
                        <?= htmlspecialchars($job['company']) ?>
                    </p>

                    <p>
                        Қала:
                        <?= htmlspecialchars($job['location']) ?>
                    </p>

                    <p>
                        Жалақы:
                        <?= htmlspecialchars($job['salary'] ?? '') ?>
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars($job['description'])) ?>
                    </p>

                    <small>
                        Автор:
                        <?= htmlspecialchars($job['author']) ?>
                    </small>

                    <br>

                    <small>
                        Жарияланған күні:
                        <?= htmlspecialchars($job['created_at']) ?>
                    </small>

                    <?php if ((int)$job['user_id'] === (int)$_SESSION['user_id']): ?>

                        <div class="job-bottom">

                            <a
                                href="edit_job.php?id=<?= (int)$job['id'] ?>"
                                class="btn btn-primary">
                                Өңдеу
                            </a>

                            <a
                                href="delete_job.php?id=<?= (int)$job['id'] ?>"
                                class="btn btn-outline">
                                Жою
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Іздеу бойынша вакансия табылмады.</p>

        <?php endif; ?>


        <!-- Пагинация -->
        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="?<?= http_build_query(
                        array_merge($queryParams, ['page' => $page - 1])
                    ) ?>">
                        « Алдыңғы
                    </a>

                <?php endif; ?>


                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <a
                        href="?<?= http_build_query(
                            array_merge($queryParams, ['page' => $i])
                        ) ?>"
                        class="<?= $page === $i ? 'active' : '' ?>">

                        <?= $i ?>

                    </a>

                <?php endfor; ?>


                <?php if ($page < $totalPages): ?>

                    <a href="?<?= http_build_query(
                        array_merge($queryParams, ['page' => $page + 1])
                    ) ?>">
                        Келесі »
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
