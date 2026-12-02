
<?php
require_once __DIR__ . '/db.php';

// Авторизацияны тексеру
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Вакансия ID тексеру
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die('Вакансия ID дұрыс емес!');
}

// Вакансияны табу
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->execute([$id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    die('Вакансия табылмады!');
}

// Жою
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $delete = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
    $delete->execute([$id]);

    header('Location: jobs.php');
    exit;
}

include __DIR__ . '/header.php';
?>

<div class="container" style="max-width:600px; margin:60px auto;">

    <h2>Вакансияны жою</h2>

    <p>
        <?= htmlspecialchars($job['title']) ?>
        вакансиясын шынымен жойғыңыз келе ме?
    </p>

    <form method="POST">
        <button type="submit" class="btn btn-primary">
            Иә, жою
        </button>

        <a href="jobs.php" class="btn btn-outline">
            Болдырмау
        </a>
    </form>

</div>

<?php include __DIR__ . '/footer.php'; ?>
