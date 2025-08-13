<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "digitalbusinesstechnology"; // แก้ตรงนี้ให้ตรงกับฐานข้อมูลจริง

$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$birthDate = $_POST['birthDate'] ?? '';
$education = $_POST['education'] ?? '';
$address = $_POST['address'] ?? '';
$program = $_POST['program'] ?? '';
$gpa = floatval($_POST['gpa'] ?? 0);
$motivation = $_POST['motivation'] ?? '';
$hasComputer = isset($_POST['hasComputer']) ? 1 : 0;

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO interest_form (first_name, last_name, email, phone, birth_date, education, address, program, gpa, motivation, has_computer)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssid", $firstName, $lastName, $email, $phone, $birthDate, $education, $address, $program, $gpa, $motivation, $hasComputer);

if ($stmt->execute()) {
    echo "บันทึกข้อมูลเรียบร้อยแล้ว<br>";
    echo '<a href="Interest Form.php" style="display:inline-block;margin-top:16px;padding:8px 24px;background:#9333ea;color:#fff;border-radius:8px;text-decoration:none;">กลับหน้าหลัก</a>';
} else {
    echo "เกิดข้อผิดพลาด: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>