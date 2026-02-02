<?php 
include('db_connect.php');

if(!isset($_GET['id'])){
  die("<p>No enrollment selected.</p>");
}

$enrollment_id = $_GET['id'];

// Get enrollment and student details
$enroll = $conn->query("SELECT e.*, s.firstname, s.lastname, s.student_no, c.course_name, se.section_name 
                        FROM enrollments e
                        LEFT JOIN students s ON e.student_id = s.student_id
                        LEFT JOIN courses c ON e.course_id = c.course_id
                        LEFT JOIN sections se ON e.section_id = se.section_id
                        WHERE e.enrollment_id = '$enrollment_id'")->fetch_assoc();

// ✅ Fetch ONLY subjects that have schedules assigned
$subjects = $conn->query("
  SELECT 
    sub.subject_code, 
    sub.subject_name, 
    sub.units,
    sch.day,
    sch.time_start,
    sch.time_end,
    sch.room
  FROM enrollment_schedules esch
  INNER JOIN schedules sch ON esch.schedule_id = sch.schedule_id
  INNER JOIN subjects sub ON sch.subject_id = sub.subject_id
  WHERE esch.enrollment_id = '$enrollment_id'
  ORDER BY sub.subject_name
");


// Optional payments (if exists)
$payments = [];
if($conn->query("SHOW TABLES LIKE 'payments'")->num_rows > 0){
  $pay_query = $conn->query("SELECT * FROM payments WHERE enrollment_id = '$enrollment_id'");
  while($p = $pay_query->fetch_assoc()){
    $payments[] = $p;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Statement of Account</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
    }
    .soa-container {
      max-width: 950px;
      margin: 40px auto;
      background: #fff;
      padding: 25px 35px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      position: relative;
    }
    .header img {
      position: absolute;
      left: 0;
      top: 0;
      max-width: 100px;
      height: auto;
    }
    .header-content {
      text-align: center;
      width: 100%;
    }
    .header-content h2 {
      margin: 0;
      color: #007bff;
    }
    .info {
      margin-bottom: 25px;
      line-height: 1.6;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 25px;
      font-size: 13px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 6px 8px;
      text-align: center;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    td:first-child {
      text-align: left;
    }
    .total-row td {
      font-weight: bold;
    }
    .back-btn {
      display: inline-block;
      padding: 8px 14px;
      background-color: #007bff;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
      margin-bottom: 15px;
    }
    .back-btn:hover {
      background-color: #0056b3;
    }
    .print-btn {
      float: right;
      background: #28a745;
      padding: 8px 14px;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
    }
    .print-btn:hover {
      background: #1e7e34;
    }
    @media print {
      .back-btn, .print-btn { display: none; }
      body { background: #fff; }
      .soa-container { box-shadow: none; }
      .header img { position: static; margin-bottom: 10px; }
    }
  </style>
</head>
<body>

<div class="soa-container">
  <div class="header">
    <img src="pedro3.png" alt="School Logo">
    <div class="header-content">
      <h2>Statement of Account</h2>
      <p><strong>PONRSHS State University</strong><br>
      Academic Year <?= htmlspecialchars($enroll['school_year']) ?> - <?= htmlspecialchars($enroll['semester']) ?></p>
    </div>
  </div>

  <a href="dashboard.php?page=enrollments" class="back-btn">← Back</a>
  <a href="#" class="print-btn" onclick="window.print()">🖨️ Print</a>

    <div class="info">
    <p>
      <strong>Student Name:</strong> <?= htmlspecialchars($enroll['firstname'] . ' ' . $enroll['lastname']) ?><br>
      <strong>Student No:</strong> <?= htmlspecialchars($enroll['student_no']) ?><br>
      <strong>Course:</strong> <?= htmlspecialchars($enroll['course_name']) ?><br>
      <strong>Section:</strong> <?= htmlspecialchars($enroll['section_name']) ?><br>
      <strong>Year Level:</strong> <?= htmlspecialchars($enroll['year_level']) ?><br>
      <strong>Semester:</strong> <?= htmlspecialchars($enroll['semester']) ?><br>
      <strong>Date Enrolled:</strong> <?= htmlspecialchars($enroll['date_enrolled']) ?>
    </p>
  </div>


  <h3>Enrolled Subjects and Schedule</h3>
  <table>
    <tr>
      <th>Subject Code</th>
      <th>Subject Name</th>
      <th>Units</th>
      <th>Day</th>
      <th>Time</th>
      <th>Room</th>
    </tr>
    <?php 
      $total_units = 0;
      while($sub = $subjects->fetch_assoc()){
        $time = ($sub['time_start'] && $sub['time_end']) 
                  ? date("g:i A", strtotime($sub['time_start'])) . " - " . date("g:i A", strtotime($sub['time_end'])) 
                  : "TBA";
        $day = $sub['day'] ?: "TBA";
        $room = $sub['room'] ?: "TBA";

        echo "<tr>
                <td>{$sub['subject_code']}</td>
                <td>{$sub['subject_name']}</td>
                <td>{$sub['units']}</td>
                <td>{$day}</td>
                <td>{$time}</td>
                <td>{$room}</td>
              </tr>";
        $total_units += $sub['units'];
      }
      echo "<tr class='total-row'><td colspan='2'>Total Units</td><td>{$total_units}</td><td colspan='3'></td></tr>";
    ?>
  </table>

  <?php if(count($payments) > 0): ?>
  <h3>Payment History</h3>
  <table>
    <tr><th>Date</th><th>Reference No.</th><th>Amount Paid</th></tr>
    <?php 
      $total_paid = 0;
      foreach($payments as $p){
        echo "<tr>
                <td>{$p['payment_date']}</td>
                <td>{$p['reference_no']}</td>
                <td>₱" . number_format($p['amount'], 2) . "</td>
              </tr>";
        $total_paid += $p['amount'];
      }
      echo "<tr class='total-row'><td colspan='2'>Total Paid</td><td>₱" . number_format($total_paid, 2) . "</td></tr>";
    ?>
  </table>
  <?php endif; ?>

</div>

</body>
</html>
