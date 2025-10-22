<?php
require_once "config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM courses WHERE ccode = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();
} else {
    echo "Không tìm thấy khóa học!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết khóa học</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 40px;
        }
        .container {
            background: white;
            width: 600px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        .back-btn a {
            text-decoration: none;
            color: white;
            background: #007bff;
            padding: 10px 20px;
            border-radius: 6px;
        }
        .back-btn a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Thông tin chi tiết khóa học</h2>

    <p><strong>Mã môn học:</strong> <?= htmlspecialchars($course['ccode']) ?></p>
    <p><strong>Tên môn học:</strong> <?= htmlspecialchars($course['cname']) ?></p>
    <p><strong>Thời lượng (tiết):</strong> <?= htmlspecialchars($course['duration']) ?></p>
    <p><strong>Tín chỉ:</strong> <?= htmlspecialchars($course['credits']) ?></p>
    <p><strong>Giảng viên:</strong> <?= htmlspecialchars($course['instructors']) ?></p>
    <p><strong>Đề cương môn học:</strong> <?= nl2br(htmlspecialchars($course['outline'])) ?></p>

    <div class="back-btn">
        <a href="courses.php">← Quay lại danh sách</a>
    </div>
</div>
</body>
</html>
