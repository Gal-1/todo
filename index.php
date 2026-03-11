<?php
require_once 'config.php';

// Přidání úkolu
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $priority = $_POST['priority'];
    
    if (!empty($title)) {
        $sql = "INSERT INTO tasks (title, priority) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $priority]);
    }
    header('Location: index.php');
    exit;
}

// Označení splněného úkolu
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    $sql = "UPDATE tasks SET completed = 1 WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Smazání úkolu
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM tasks WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Získání úkolů
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY 
    CASE priority 
        WHEN 'vysoka' THEN 1 
        WHEN 'stredni' THEN 2 
        WHEN 'nizka' THEN 3 
    END")->fetchAll(PDO::FETCH_ASSOC);

// Statistika
$total = count($tasks);
$completed = 0;
foreach ($tasks as $task) {
    if ($task['completed']) $completed++;
}
$percent = $total > 0 ? round(($completed / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jednoduchý TODO list</title>
</head>
<body>
    <h1>📋 TODO list</h1>
    
    <h2>Statistika</h2>
    <p>Celkem: <?= $total ?> | Splněno: <?= $completed ?> | Úspěšnost: <?= $percent ?>%</p>
    
    <h2>Přidat úkol</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Název úkolu" required>
        <select name="priority">
            <option value="vysoka">Vysoká</option>
            <option value="stredni">Střední</option>
            <option value="nizka">Nízká</option>
        </select>
        <button type="submit" name="add">Přidat</button>
    </form>
    
    <h2>Seznam úkolů</h2>
    
    <?php if (empty($tasks)): ?>
        <p>Žádné úkoly</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Název</th>
                <th>Priorita</th>
                <th>Stav</th>
                <th>Akce</th>
            </tr>
            <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td>
                    <?php 
                    if ($task['priority'] == 'vysoka') echo '🔴 Vysoká';
                    elseif ($task['priority'] == 'stredni') echo '🟡 Střední';
                    else echo '🔵 Nízká';
                    ?>
                </td>
                <td><?= $task['completed'] ? '✅ Hotovo' : '⏳ Čeká' ?></td>
                <td>
                    <?php if (!$task['completed']): ?>
                        <a href="?complete=<?= $task['id'] ?>">[Splněno]</a>
                    <?php endif; ?>
                    <a href="?delete=<?= $task['id'] ?>" onclick="return confirm('Smazat?')">[Smazat]</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>