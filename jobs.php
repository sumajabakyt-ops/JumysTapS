
<?php
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query(
    "SELECT jobs.*, users.name AS author
     FROM jobs
     JOIN users ON jobs.user_id = users.id
     ORDER BY jobs.created_at DESC"
);

$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/header.php'; ?>

<main class="section">
    <div class="container">

        <h2>Жұмыс орындары</h2>

        <a href="add_job.php" class="btn btn-primary">
            + Вакансия қосу
        </a>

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
                        Автор: <?= htmlspecialchars($job['author']) ?>
                    </small>

                   <?php if (isset($_SESSION['user_id'])): ?>
    <div class="job-bottom">
        <a href="edit_job.php?id=<?= (int)$job['id'] ?>"
           class="btn btn-primary">
            Өңдеу
        </a>

                            <a href="delete_job.php?id=<?= (int)$job['id'] ?>">
                                Жою
                            </a>
                        </p>
                    <?php endif; ?>

                </div>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Әзірге вакансиялар жоқ.</p>

        <?php endif; ?>

    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
