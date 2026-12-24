//Employee Attendance	Member 1
<?php
require_once "../includes/db.php";
include "../includes/header.php";

$message = "";

if (isset($_POST["checkin"])) {
    $employee_id = $_POST["employee_id"];

    $result = $conn->query("SELECT branch_id FROM user WHERE user_id=$employee_id");
    $row = $result->fetch_assoc();
    $branch_id = $row["branch_id"];

    $open = $conn->query("SELECT attendance_id FROM attendance WHERE employee_id=$employee_id AND check_out IS NULL");
    if ($open->num_rows > 0) {
        $message = "This employee has already checked in and has not checked out yet";
    } else {
        $sql = "INSERT INTO attendance (employee_id, branch_id, check_in)
                VALUES ($employee_id, $branch_id, NOW())";
        if ($conn->query($sql) === TRUE) {
            $message = "Check-in recorded";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

if (isset($_POST["checkout"])) {
    $employee_id = $_POST["employee_id"];

    $sql = "UPDATE attendance SET check_out=NOW()
            WHERE employee_id=$employee_id AND check_out IS NULL";
    $conn->query($sql);

    if ($conn->affected_rows > 0) {
        $message = "Check-out recorded";
    } else {
        $message = "This employee has not checked in";
    }
}
?>

<div class="box">
  <h2>Employee Attendance</h2>

  <p><?php echo $message; ?></p>

  <form method="POST" action="">
    Employee:<br>
    <select name="employee_id" required>
      <option value="">-- Select employee --</option>
      <?php
      $employees = $conn->query("SELECT user_id, name, role FROM user WHERE branch_id IS NOT NULL");
      while ($e = $employees->fetch_assoc()) {
          echo "<option value='" . $e["user_id"] . "'>" . $e["name"] . " (" . $e["role"] . ")</option>";
      }
      ?>
    </select><br><br>

    <button type="submit" name="checkin">Check In</button>
    <button type="submit" name="checkout">Check Out</button>
  </form>

  <h3>Attendance Records</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Employee</th>
      <th>Branch</th>
      <th>Check In</th>
      <th>Check Out</th>
      <th>Time Worked</th>
    </tr>
    <?php
    $sql = "SELECT attendance.attendance_id, user.name, branch.branch_name,
                   attendance.check_in, attendance.check_out,
                   TIMESTAMPDIFF(MINUTE, attendance.check_in, attendance.check_out) AS minutes
            FROM attendance
            JOIN user ON attendance.employee_id = user.user_id
            JOIN branch ON attendance.branch_id = branch.branch_id
            ORDER BY attendance.check_in DESC";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        if ($row["check_out"] == "") {
            $out = "Still working";
            $worked = "-";
        } else {
            $out = $row["check_out"];
            $worked = floor($row["minutes"] / 60) . "h " . ($row["minutes"] % 60) . "m";
        }
        echo "<tr>";
        echo "<td>" . $row["attendance_id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["branch_name"] . "</td>";
        echo "<td>" . $row["check_in"] . "</td>";
        echo "<td>" . $out . "</td>";
        echo "<td>" . $worked . "</td>";
        echo "</tr>";
    }
    ?>
  </table>
</div>

<?php include "../includes/footer.php"; ?>