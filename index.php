<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = $_POST['action'];

    $festival_id = $_POST['festival'];
    $festival_name = $_POST['name'];
    $days = $_POST['days'];
    $city_id = $_POST['city'];

    if ($action == 'add') {

        $sql = "INSERT INTO exam_festivals
                (festival_id, festival_name, days, city_id)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $festival,
            $name,
            $days,
            $city
        ]);

    }

    if ($action == 'update') {

        $id = $_POST['id'];

        $sql = "UPDATE exam_festivals
                SET festival_id=?, festival_name=?, days=?, city_id=?
                WHERE resource_id=?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $festival,
            $name,
            $days,
            $city
        ]);

    }

    header("Location: index.php");
    exit;

}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare(
        "DELETE FROM exam_festivals WHERE resource_id=?"
    );
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;

}


$sql = "SELECT exam_festivals.city_id,
        FROM exam_festivals
        INNER JOIN exam_cities
        ON rexam_festivals.city_id = cities.city_id";

$stmt = $pdo->query($sql);

$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->query("SELECT * FROM exam_festivals");
$exam_festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);


$editResource = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare(
        "SELECT * FROM exam_festivals WHERE city_id=?"
    );
    $stmt->execute([$id]);
    $editResource = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Festivals</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Festival</h1>
    <h2>
        <?= $editResource ? 'Edit Resource' : 'Add Resource' ?>
    </h2>

    <form method="POST">

        <label for="name">Festival Name</label><br>
        <input type="text" id="name" name="name"><br>

        <label for="number">Days</label><br>
        <input type="number" id="number" name="number"><br>

        <label for="id">City ID</label><br>
        <input type="number" id="id" name="id"><br>

        <button type="submit">
            <?= $editResource ? 'Update Resource' : 'Add Resource' ?>
        </button>
        <?php if ($editResource): ?>
            <a href="index.php">Cancel</a>
        <?php endif; ?>

    </form>

    <div class="container">
        <?php foreach ($exam_festivals as $exam_festival): ?>
            <div class="card">
                <p>
                    Name:
                    <?= htmlspecialchars($exam_festival['name']) ?>
                </p>
                <p>
                    Days:
                    Rs. <?= htmlspecialchars($exam_festival['days']) ?>
                </p>
                <p>
                    City ID:
                    <?= htmlspecialchars($exam_festival['city']) ?>
                </p>
                <a href="index.php?edit=<?= $exam_festival['city_id'] ?>">
                    Edit
                </a>
                <a href="index.php?delete=<?= $exam_festival['city_id'] ?>"
                   onclick="return confirm('Are you sure?')">

                    Delete

                </a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>

