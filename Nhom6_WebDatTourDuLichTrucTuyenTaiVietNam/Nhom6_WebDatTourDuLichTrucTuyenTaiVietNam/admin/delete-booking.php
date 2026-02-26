<?php
// Kiểm tra xem bkid có tồn tại trong URL không
if (!isset($_GET["bkid"]) || !is_numeric($_GET["bkid"])) {
    // Nếu không có bkid hoặc bkid không phải số, chuyển hướng về trang quản lý
    header("Location: manage-bookings.php?error=invalid_id");
    exit();
}

// Lấy ID và đảm bảo nó là số nguyên
$id = (int)$_GET["bkid"];

// Thông tin kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "starvel";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset('utf8');

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sử dụng prepared statement để xóa bản ghi
$sql = "DELETE FROM hoadon WHERE id_hoadon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id); // "i" nghĩa là id là kiểu integer

// Thực thi câu lệnh
if ($stmt->execute()) {
    // Xóa thành công, chuyển hướng về trang quản lý
    header("Location: manage-bookings.php?success=deleted");
} else {
    // Lỗi khi xóa, chuyển hướng với thông báo lỗi
    header("Location: manage-bookings.php?error=delete_failed");
}

// Đóng statement và kết nối
$stmt->close();
$conn->close();
exit();
?>