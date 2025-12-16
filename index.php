<?php
include 'db.php';


// Thêm dữ liệu
if (isset($_POST['add'])) {
$name = $_POST['name'];
$email = $_POST['email'];


if (!empty($name) && !empty($email)) {
$sql = "INSERT INTO users(name, email) VALUES ('$name', '$email')";
$conn->query($sql);
}
}


// Xóa dữ liệu
if (isset($_GET['delete'])) {
$id = $_GET['delete'];
$conn->query("DELETE FROM users WHERE id=$id");
}


$result = $conn->query("SELECT * FROM users");
?>


<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>PHP + MySQL</title>
<style>
body { font-family: Arial; margin: 40px; }
table { border-collapse: collapse; width: 60%; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #f2f2f2; }
input { padding: 6px; margin: 5px; }
button { padding: 6px 12px; }
</style>
</head>
<body>


<h2>Quản lý người dùng</h2>


<form method="post">
<input type="text" name="name" placeholder="Họ tên" required>
<input type="email" name="email" placeholder="Email" required>
<button type="submit" name="add">Thêm</button>
</form>


<br>


<table>
<tr>
<th>ID</th>
<th>Họ tên</th>
<th>Email</th>
<th>Hành động</th>
</tr>
<?php while ($row = $result->fetch_assoc()) {?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><a href="?delete=<?= $row['id'] ?>">Xóa</a></td>
</tr>
<?php } ?>
</html>