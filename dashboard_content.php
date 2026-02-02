<?php
// ====== START SESSION AND CONNECTION ======
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include('db_connect.php');

// ====== FETCH DASHBOARD COUNTS ======

// Total Students
$totalStudents = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];

// Active Courses
$activeCourses = $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'];

// Pending Enrollments (assuming status column = 'Pending')
$pendingEnrollments = $conn->query("SELECT COUNT(*) AS total FROM enrollments WHERE status = 'Pending'")->fetch_assoc()['total'];

// ====== FETCH ENROLLMENT SUMMARY PER SEMESTER ======
$enrollData = $conn->query("
    SELECT semester, COUNT(*) AS total 
    FROM enrollments 
    GROUP BY semester
");
$enrollLabels = [];
$enrollValues = [];
while ($row = $enrollData->fetch_assoc()) {
    $enrollLabels[] = $row['semester'];
    $enrollValues[] = $row['total'];
}

// ====== FETCH STUDENTS PER COURSE ======
$courseData = $conn->query("
    SELECT c.course_name, COUNT(e.student_id) AS total
    FROM enrollments e
    LEFT JOIN courses c ON e.course_id = c.course_id
    GROUP BY c.course_name
");
$courseLabels = [];
$courseValues = [];
while ($row = $courseData->fetch_assoc()) {
    $courseLabels[] = $row['course_name'];
    $courseValues[] = $row['total'];
}

// ====== FETCH ENROLLMENTS PER YEAR ======
$yearData = $conn->query("
    SELECT YEAR(date_enrolled) AS year, COUNT(*) AS total
    FROM enrollments
    WHERE date_enrolled IS NOT NULL
    GROUP BY YEAR(date_enrolled)
    ORDER BY year ASC
");
$yearLabels = [];
$yearValues = [];
while ($row = $yearData->fetch_assoc()) {
    $yearLabels[] = $row['year'];
    $yearValues[] = $row['total'];
}

// ====== FETCH STUDENTS PER YEAR LEVEL ======
$levelData = $conn->query("
    SELECT year_level, COUNT(*) AS total
    FROM enrollments
    GROUP BY year_level
");
$levelLabels = [];
$levelValues = [];
while ($row = $levelData->fetch_assoc()) {
    $levelLabels[] = $row['year_level'];
    $levelValues[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f7f9fc;
    margin: 0;
    padding: 0;
}
.welcome {
    background: white;
    padding: 20px 30px;
    margin-bottom: 20px;
    border-bottom: 2px solid #eaeaea;
}
.stats {
    display: flex;
    gap: 20px;
    margin: 20px 30px;
}
.card {
    background: white;
    flex: 1;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.card h4 {
    color: #666;
    font-weight: 500;
}
.value {
    font-size: 2rem;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}
.orange { color: #f39c12; }
.green { color: #2ecc71; }
.blue { color: #3498db; }
.charts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 30px;
}
.chart-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<section class="welcome">
  <h3>Welcome back, <?php echo ucfirst($_SESSION['admin']); ?> 👋</h3>
  <p>Here’s your admin dashboard overview.</p>
</section>

<section class="stats">
  <div class="card">
    <h4>Total Students</h4>
    <p class="value blue"><?php echo $totalStudents; ?></p>
  </div>
  <div class="card">
    <h4>Active Courses</h4>
    <p class="value orange"><?php echo $activeCourses; ?></p>
  </div>
  <div class="card">
    <h4>Pending Enrollments</h4>
    <p class="value green"><?php echo $pendingEnrollments; ?></p>
  </div>
</section>

<section class="charts">
  <div class="chart-box">
    <h4>📊 Enrollment Summary (per Semester)</h4>
    <canvas id="enrollmentChart"></canvas>
  </div>
  <div class="chart-box">
    <h4>📈 Students per Course</h4>
    <canvas id="courseChart"></canvas>
  </div>
  <div class="chart-box">
    <h4>📅 Enrollments per Year</h4>
    <canvas id="yearChart"></canvas>
  </div>
  <div class="chart-box">
    <h4>🎓 Students per Year Level</h4>
    <canvas id="levelChart"></canvas>
  </div>
</section>

<script>
// === DATA FROM PHP ===
const enrollmentLabels = <?php echo json_encode($enrollLabels); ?>;
const enrollmentValues = <?php echo json_encode($enrollValues); ?>;
const courseLabels = <?php echo json_encode($courseLabels); ?>;
const courseValues = <?php echo json_encode($courseValues); ?>;
const yearLabels = <?php echo json_encode($yearLabels); ?>;
const yearValues = <?php echo json_encode($yearValues); ?>;
const levelLabels = <?php echo json_encode($levelLabels); ?>;
const levelValues = <?php echo json_encode($levelValues); ?>;

// === ENROLLMENT CHART (Line) ===
new Chart(document.getElementById('enrollmentChart'), {
  type: 'line',
  data: {
    labels: enrollmentLabels,
    datasets: [{
      label: 'Enrollments per Semester',
      data: enrollmentValues,
      borderColor: '#3498db',
      backgroundColor: 'rgba(52,152,219,0.2)',
      fill: true,
      tension: 0.3
    }]
  }
});

// === COURSE CHART (Bar) ===
new Chart(document.getElementById('courseChart'), {
  type: 'bar',
  data: {
    labels: courseLabels,
    datasets: [{
      label: 'Students',
      data: courseValues,
      backgroundColor: '#2ecc71'
    }]
  },
  options: { scales: { y: { beginAtZero: true } } }
});

// === YEAR CHART (Bar) ===
new Chart(document.getElementById('yearChart'), {
  type: 'bar',
  data: {
    labels: yearLabels,
    datasets: [{
      label: 'Enrollments',
      data: yearValues,
      backgroundColor: '#f39c12'
    }]
  },
  options: { scales: { y: { beginAtZero: true } } }
});

// === YEAR LEVEL CHART (Pie) ===
new Chart(document.getElementById('levelChart'), {
  type: 'pie',
  data: {
    labels: levelLabels,
    datasets: [{
      label: 'Students',
      data: levelValues,
      backgroundColor: ['#3498db', '#2ecc71', '#f1c40f', '#e74c3c']
    }]
  }
});

// Auto refresh every 60 seconds
setInterval(() => location.reload(), 60000);
</script>

</body>
</html>
