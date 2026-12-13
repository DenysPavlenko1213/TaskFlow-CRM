<?php
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/TicketRepository.php';

$repo = new TicketRepository(Database::getConnection());

// Создание новой заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $repo->create(1, $_POST['title'], $_POST['description'], $_POST['priority']);
    header('Location: /');
    exit;
}

$filterStatus = $_GET['status'] ?? null;
$tickets = $repo->getAll($filterStatus);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — System Zgłoszeń</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>TaskFlow CRM</h1>
            <nav class="filters">
                <a href="/" class="<?= !$filterStatus ? 'active' : '' ?>">Wszystkie</a>
                <a href="/?status=new" class="<?= $filterStatus === 'new' ? 'active' : '' ?>">Nowe</a>
                <a href="/?status=in_progress" class="<?= $filterStatus === 'in_progress' ? 'active' : '' ?>">W trakcie</a>
                <a href="/?status=resolved" class="<?= $filterStatus === 'resolved' ? 'active' : '' ?>">Rozwiązane</a>
            </nav>
        </header>

        <section class="new-ticket">
            <h2>Nowe zgłoszenie</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Tytuł zgłoszenia" required>
                <textarea name="description" placeholder="Opis problemu..." required></textarea>
                <select name="priority">
                    <option value="low">Priorytet: Niski</option>
                    <option value="medium" selected>Priorytet: Średni</option>
                    <option value="high">Priorytet: Wysoki</option>
                </select>
                <button type="submit">Dodaj zgłoszenie</button>
            </form>
        </section>

        <section class="ticket-list">
            <?php foreach ($tickets as $ticket): ?>
                <div class="ticket-card priority-<?= htmlspecialchars($ticket['priority']) ?>">
                    <div class="ticket-header">
                        <h3>#<?= $ticket['id'] ?> <?= htmlspecialchars($ticket['title']) ?></h3>
                        <select class="status-select" data-id="<?= $ticket['id'] ?>">
                            <option value="new" <?= $ticket['status'] === 'new' ? 'selected' : '' ?>>Nowe</option>
                            <option value="in_progress" <?= $ticket['status'] === 'in_progress' ? 'selected' : '' ?>>W trakcie</option>
                            <option value="resolved" <?= $ticket['status'] === 'resolved' ? 'selected' : '' ?>>Rozwiązane</option>
                        </select>
                        <div style="display: flex; gap: 0.5rem; align-items: center;">
                            <select class="status-select" data-id="<?= $ticket['id'] ?>">
                                <option value="new" <?= $ticket['status'] === 'new' ? 'selected' : '' ?>>Nowe</option>
                                <option value="in_progress" <?= $ticket['status'] === 'in_progress' ? 'selected' : '' ?>>W trakcie</option>
                                <option value="resolved" <?= $ticket['status'] === 'resolved' ? 'selected' : '' ?>>Rozwiązane</option>
                            </select>
                            <button type="button" class="delete-btn" data-id="<?= $ticket['id'] ?>" style="background: #ef4444; padding: 0.5rem 0.8rem;">Usuń</button>
                        </div>
                    </div>
                    </div>
                    <p><?= htmlspecialchars($ticket['description']) ?></p>
                    <small>Autor: <?= htmlspecialchars($ticket['author_name']) ?> | <?= $ticket['created_at'] ?></small>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
    <div id="toast" class="toast"></div>
    <script src="/assets/app.js"></script>
</body>
</html>