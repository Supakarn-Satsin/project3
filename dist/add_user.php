<?php
require '../connect.php'; // เชื่อมต่อฐานข้อมูล omegared2

if (isset($_POST['submit'])) {
    // รับค่าจากฟอร์มและตัดช่องว่าง
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // ตรวจสอบค่าว่าง
    if (empty($username) || empty($password) || empty($fullname) || empty($phone) || empty($email)) {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบทุกช่อง');history.back();</script>";
    } else {
        // ตรวจสอบ username ซ้ำ
        $check_user = $con->prepare("SELECT * FROM user WHERE username = ?");
        $check_user->bind_param("s", $username);
        $check_user->execute();
        $result_check = $check_user->get_result();

        if ($result_check->num_rows > 0) {
            echo "<script>alert('username นี้มีคนใช้แล้ว');history.back();</script>";
        } else {
            // เข้ารหัสรหัสผ่าน
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // บันทึกข้อมูลลงฐานข้อมูลแบบปลอดภัย
            $stmt = $con->prepare("INSERT INTO user (username, password, fullname, phone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $hashed_password, $fullname, $phone, $email);

            if ($stmt->execute()) {
                echo "<script>window.location.href='index.php?page=users';</script>";
            } else {
                echo "<script>alert('บันทึกข้อมูลผิดพลาด');history.back();</script>";
            }
        }
    }
}
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
  <div class="card-body">
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" class="form-control" name="username" id="username" />
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" id="password" />
    </div>
    <div class="mb-3">
      <label for="fullname" class="form-label">ชื่อ-นามสกุล</label>
      <input type="text" name="fullname" class="form-control" id="fullname" />
    </div>
    <div class="mb-3">
      <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
      <input type="text" name="phone" class="form-control" id="phone" />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" class="form-control" id="email" />
    </div>
  </div>
  <div class="card-footer">
    <button type="submit" class="btn btn-primary" name="submit">บันทึกข้อมูล</button>
  </div>
</form>
