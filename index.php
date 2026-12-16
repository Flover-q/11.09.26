<?php
$file = "visits.txt";
$message = "";

// Очистка всего журнала (режим w)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["clear"])) {
    file_put_contents($file, "");
    $message = "Журнал очищен";
}

// Удаление одной записи по номеру
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $idx = (int)$_POST["delete"];
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $lines = array_values(array_filter(
            explode("\n", trim($content)),
            fn($row) => trim($row) !== ""
        ));
        if (isset($lines[$idx])) {
            unset($lines[$idx]);
            // Перезапись файла (режим w)
            file_put_contents($file, implode("\n", $lines) . (count($lines) ? "\n" : ""));
            $message = "Запись удалена";
        }
    }
}

// Добавление записи (FILE_APPEND)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["name"])) {
    $name = trim($_POST["name"]);
    if ($name === "") {
        $message = "Введите имя!";
    } else {
        $line = date("d.m.Y H:i") . " — " . $name . "\n";
        file_put_contents($file, $line, FILE_APPEND);
        $message = "Запись добавлена";
    }
}

// Чтение
$lines = [];
if (file_exists($file)) {
    $content = file_get_contents($file);
    foreach (explode("\n", trim($content)) as $row) {
        if (trim($row) !== "") {
            $lines[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Журнал посещений</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Журнал посещений</h1>
        <p class="subtitle">Отметьтесь на занятии</p>

        <form method="POST" class="add">
            <input type="text" name="name" placeholder="Введите имя">
            <button type="submit">Отметиться</button>
        </form>

        <?php if ($message): ?>
            <p class="msg"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <h2>
            Отметились
            <span class="count"><?= count($lines) ?></span>
        </h2>

        <?php if (empty($lines)): ?>
            <p class="empty">Пока никто не отметился</p>
        <?php else: ?>
            <ol>
                <?php foreach ($lines as $i => $row): ?>
                    <li>
                        <span class="text"><?= htmlspecialchars($row) ?></span>
                        <form method="POST" class="del">
                            <input type="hidden" name="delete" value="<?= $i ?>">
                            <button type="submit" class="x" title="Удалить">×</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ol>

            <form method="POST">
                <button type="submit" name="clear" class="clear">Очистить журнал</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>