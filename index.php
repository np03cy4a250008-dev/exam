<?php

require "connect.php";

$sql = "SELECT * FROM exam_snacks";

$stmt = $pdo->query($sql);

$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>After Exam Snacks</h1>

<a href="add.php">Add A New Snack</a>
<?php foreach ($snacks as $snack): ?>
    <div>
        <h3><?= $snack['snackName'] ?></h3>
        <p>snackID: <?= $snack['snackID'] ?></p>
        <p>price: <?= $snack['price'] ?></p>
       </a>
    </div>
<?php endforeach; ?>

</body>
</html>
