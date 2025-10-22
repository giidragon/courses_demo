<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAITAPVENHA</title>
</head>
<body>
    <h2>List of Courses</h2>
    <?php
    require_once "config.php";
    $sql ="SELECT *
            FROM courses ";
    $result = $conn->query($sql);
   
    ?>
    <?php
    echo "<table border=1>
        <tr>
            <th>Mã môn học</th>
            <th>Tên môn học</th>
            <th>Số tín chỉ</th>
            <th>Số tiết</th>
            <th>Giảng viên</th>
            <th>Chi tiết</th>
        </tr>"
    ?>
    <?php
    if($result) {
         $courses= $result-> fetch_all(MYSQLI_ASSOC); //ccode 401 206 8y1y 939 
         foreach ($courses as $row) {
          echo "<tr>";
                echo "<td><a href='courses_detail.php?id={$row['ccode']}'>{$row['ccode']}</a></td>";
                echo "<td>" .($row['cname']) . "</td>";
                echo "<td>" . ($row['credits']) . "</td>";
                echo "<td>" . ($row['duration']) . "</td>";
                echo "<td>" . ($row['instructors']) . "</td>";
                echo "<td>" . str_replace("Chuong", "<br>Chuong", $row['outline']) . "</td>";
                echo "</tr>";
         }
        
    }
    ?>
    

        
    </table>
    <br>
<div style="text-align: center; margin-top: 20px;">
    <a href="add_course.php">
        <button style="
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        ">
            ➕ Add New Course
        </button>
    </a>
</div>

</body>
</html>
