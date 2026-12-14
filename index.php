<?php
require_once 'config.php';
$sql = "SELECT id, title, author, price FROM books";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - CI/CD Demo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Danh sach Sach - Bookstore</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Ten sach</th>
            <th>Tac gia</th>
            <th>Gia (VND)</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= number_format($row['price']) ?> đ</td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">Chua co du lieu sach</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>