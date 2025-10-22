<?php
require_once "config.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ccode = $_POST['ccode'];
    $cname = $_POST['cname'];
    $duration = $_POST['duration'];
    $credits = $_POST['credits'];
    $instructors = $_POST['instructors'];
    $outline = $_POST['outline'];

    $sql = "INSERT INTO courses (ccode, cname, duration, credits, instructors, outline) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiiss", $ccode, $cname, $duration, $credits, $instructors, $outline);

    if ($stmt->execute()) {
        $message = "Thêm khóa học thành công!";
    } else {
        $message = "Lỗi: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm khóa học mới</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .message {
            text-align: center;
            margin: 15px 0;
            padding: 10px;
            border-radius: 4px;
        }
        .success {
            background: #d4edda;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
        }
        .back-btn {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thêm khóa học mới</h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'thành công') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Mã môn học:</label>
                <input type="number" name="ccode" required>
            </div>
            <div class="form-group">
                <label>Tên môn học:</label>
                <input type="text" name="cname" required>
            </div>
            <div class="form-group">
                <label>Thời lượng (tiết):</label>
                <input type="number" name="duration" required>
            </div>
            <div class="form-group">
                <label>Số tín chỉ:</label>
                <input type="number" name="credits" required>
            </div>
            <div class="form-group">
                <label>Giảng viên:</label>
                <input type="text" name="instructors" required>
            </div>
            <div class="form-group">
                <label>Đề cương môn học:</label>
                <textarea name="outline" rows="5" required></textarea>
            </div>
            <button type="submit">Thêm khóa học</button>
        </form>

        <div class="back-btn">
            <a href="courses.php">← Quay lại danh sách</a>
        </div>
    </div>
</body>
</html>