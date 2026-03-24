<?php
require_once __DIR__ . '/../db.php';
$pdo = get_db_connection();

// zpracování formulářů (PRG pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name !== '') {
            $stmt = $pdo->prepare('INSERT INTO interests (name, description) VALUES (:name, :description)');
            $stmt->execute([':name' => $name, ':description' => $description]);
            header('Location: ?page=interests&msg=' . urlencode('Nový zájem byl přidán.'));
            exit;
        } else {
            header('Location: ?page=interests&msg=' . urlencode('Název zájmu nesmí být prázdný.'));
            exit;
        }
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id > 0 && $name !== '') {
            $stmt = $pdo->prepare('UPDATE interests SET name = :name, description = :description WHERE id = :id');
            $stmt->execute([':name' => $name, ':description' => $description, ':id' => $id]);
            header('Location: ?page=interests&msg=' . urlencode('Zájem byl aktualizován.'));
            exit;
        }

        header('Location: ?page=interests&msg=' . urlencode('Chyba při aktualizaci.'));
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM interests WHERE id = :id');
            $stmt->execute([':id' => $id]);
            header('Location: ?page=interests&msg=' . urlencode('Zájem byl smazán.'));
            exit;
        }

        header('Location: ?page=interests&msg=' . urlencode('Chyba při mazání.'));
        exit;
    }
}

$msg = trim((string)($_GET['msg'] ?? ''));
$editId = (int)($_GET['edit'] ?? 0);
$editItem = null;

if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM interests WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editItem = $stmt->fetch();
}

$items = $pdo->query('SELECT * FROM interests ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zájmy</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<nav>
  <a href="?page=home">Domů</a>
  <a href="?page=interests">Zájmy</a>
  <a href="?page=skills">Dovednosti</a>
</nav>

<main>
  <h1>Správa zájmů</h1>

  <?php if ($msg): ?>
    <div class="message"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></div>
  <?php endif; ?>

  <section class="form-section">
    <?php if ($editItem): ?>
      <h2>Upravit zájem</h2>
      <form method="post">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo (int)$editItem['id']; ?>">
        <label>Název:<input type="text" name="name" value="<?php echo htmlspecialchars($editItem['name'], ENT_QUOTES, 'UTF-8'); ?>" required></label>
        <label>Popis:<textarea name="description"><?php echo htmlspecialchars($editItem['description'], ENT_QUOTES, 'UTF-8'); ?></textarea></label>
        <button type="submit">Aktualizovat</button>
        <a class="button" href="?page=interests">Zrušit</a>
      </form>
    <?php else: ?>
      <h2>Přidat nový zájem</h2>
      <form method="post">
        <input type="hidden" name="action" value="add">
        <label>Název:<input type="text" name="name" required></label>
        <label>Popis:<textarea name="description"></textarea></label>
        <button type="submit">Přidat</button>
      </form>
    <?php endif; ?>
  </section>

  <section class="list-section">
    <h2>Seznam zájmů (<?php echo count($items); ?>)</h2>
    <?php if (count($items) === 0): ?>
      <p>Žádné záznamy.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Název</th>
            <th>Popis</th>
            <th>Akce</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td><?php echo (int)$item['id']; ?></td>
              <td><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo nl2br(htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')); ?></td>
              <td class="actions">
                <a href="?page=interests&edit=<?php echo (int)$item['id']; ?>">Editovat</a>
                <form method="post" onsubmit="return confirm('Opravdu smazat tento zájem?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                  <button type="submit" class="danger">Smazat</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
