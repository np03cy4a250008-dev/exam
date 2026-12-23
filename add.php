<?php
require "connect.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$snackName =$_POST['snackName'];
	$price =$_POST['price'];
$sql = "INSERT INTO exam_snacks (snackName,price)
        Values (?,?)";
$stmt=$pdo-> prepare($sql);
$stmt->execute([$snackName,$price]);
}
?>
<html>
<body>

<form method="post">
snackName: <input type="text" name="snackName"><br>
price: <input type="number" name="price"><br>
<input type="submit">
</form>

</body>
</html>