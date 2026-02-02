<?php
include('db_connect.php');

// ✅ Handle Delete
if (isset($_GET['delete_id'])) {
  $delete_id = intval($_GET['delete_id']);
  $conn->query("DELETE FROM schedules WHERE schedule_id = $delete_id");
  header("Location: dashboard.php?page=schedules");
  exit();
}

// ✅ Handle Add
if (isset($_POST['add'])) {
  $teacher_id = trim($_POST['teacher_id']);
  $subject_id = trim($_POST['subject_id']);
  $section_id = trim($_POST['section_id']);
  $day = trim($_POST['day']);
  $time_start = trim($_POST['time_start']);
  $time_end = trim($_POST['time_end']);
  $room = trim($_POST['room']);

  $stmt = $conn->prepare("INSERT INTO schedules (teacher_id, subject_id, section_id, day, time_start, time_end, room)
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("iiissss", $teacher_id, $subject_id, $section_id, $day, $time_start, $time_end, $room);
  $stmt->execute();
  header("Location: dashboard.php?page=schedules");
  exit();
}

// ✅ Handle Update
if (isset($_POST['update'])) {
  $schedule_id = intval($_POST['schedule_id']);
  $teacher_id = trim($_POST['teacher_id']);
  $subject_id = trim($_POST['subject_id']);
  $section_id = trim($_POST['section_id']);
  $day = trim($_POST['day']);
  $time_start = trim($_POST['time_start']);
  $time_end = trim($_POST['time_end']);
  $room = trim($_POST['room']);

  $stmt = $conn->prepare("UPDATE schedules 
                          SET teacher_id=?, subject_id=?, section_id=?, day=?, time_start=?, time_end=?, room=? 
                          WHERE schedule_id=?");
  $stmt->bind_param("iiissssi", $teacher_id, $subject_id, $section_id, $day, $time_start, $time_end, $room, $schedule_id);
  $stmt->execute();
  header("Location: dashboard.php?page=schedules");
  exit();
}
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="container">
  <h2>Schedule Management</h2>

  <!-- Add/Edit Form -->
  <form method="POST">
    <?php
    if (isset($_GET['edit_id'])) {
      $edit_id = intval($_GET['edit_id']);
      $edit = $conn->query("SELECT * FROM schedules WHERE schedule_id = $edit_id")->fetch_assoc();
      echo "<input type='hidden' name='schedule_id' value='{$edit['schedule_id']}'>";
    }
    ?>

    <select name="teacher_id" required>
      <option value="">Select Teacher</option>
      <?php
        $teachers = $conn->query("SELECT * FROM teachers");
        while($t = $teachers->fetch_assoc()){
          $selected = (isset($edit) && $edit['teacher_id'] == $t['teacher_id']) ? 'selected' : '';
          echo "<option value='{$t['teacher_id']}' $selected>{$t['firstname']} {$t['lastname']}</option>";
        }
      ?>
    </select>

    <select name="subject_id" required>
      <option value="">Select Subject</option>
      <?php
        $subjects = $conn->query("SELECT * FROM subjects");
        while($s = $subjects->fetch_assoc()){
          $selected = (isset($edit) && $edit['subject_id'] == $s['subject_id']) ? 'selected' : '';
          echo "<option value='{$s['subject_id']}' $selected>{$s['subject_name']}</option>";
        }
      ?>
    </select>

    <select name="section_id" required>
      <option value="">Select Section</option>
      <?php
        $sections = $conn->query("SELECT * FROM sections");
        while($sec = $sections->fetch_assoc()){
          $selected = (isset($edit) && $edit['section_id'] == $sec['section_id']) ? 'selected' : '';
          echo "<option value='{$sec['section_id']}' $selected>{$sec['section_name']}</option>";
        }
      ?>
    </select>

    <input type="text" name="day" placeholder="Day (e.g., Monday)" value="<?= isset($edit) ? $edit['day'] : '' ?>" required>
    <input type="time" name="time_start" value="<?= isset($edit) ? $edit['time_start'] : '' ?>" required>
    <input type="time" name="time_end" value="<?= isset($edit) ? $edit['time_end'] : '' ?>" required>
    <input type="text" name="room" placeholder="Room (e.g., CL, MS, MW, MN)" value="<?= isset($edit) ? $edit['room'] : '' ?>" required>

    <button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
      <?= isset($edit) ? 'Update Schedule' : 'Add Schedule' ?>
    </button>
  </form>

  <!-- Display Table -->
  <h3>All Schedules</h3>
  <?php
  $result = $conn->query("SELECT sc.*, t.firstname, t.lastname, s.subject_name, se.section_name 
                          FROM schedules sc
                          LEFT JOIN teachers t ON sc.teacher_id = t.teacher_id
                          LEFT JOIN subjects s ON sc.subject_id = s.subject_id
                          LEFT JOIN sections se ON sc.section_id = se.section_id
                          ORDER BY sc.schedule_id DESC");

  if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>ID</th>
              <th>Teacher</th>
              <th>Subject</th>
              <th>Section</th>
              <th>Day</th>
              <th>Time</th>
              <th>Room</th>
              <th>Actions</th>
            </tr>";

    while($row = $result->fetch_assoc()){
      echo "<tr>
              <td>{$row['schedule_id']}</td>
              <td>{$row['firstname']} {$row['lastname']}</td>
              <td>{$row['subject_name']}</td>
              <td>{$row['section_name']}</td>
              <td>{$row['day']}</td>
              <td>{$row['time_start']} - {$row['time_end']}</td>
              <td>{$row['room']}</td>
              <td class='actions'>
                <a href='dashboard.php?page=schedules&edit_id={$row['schedule_id']}' class='edit' title='Edit'>
                  <i class='fa-solid fa-pen-to-square'></i>
                </a>
                <a href='dashboard.php?page=schedules&delete_id={$row['schedule_id']}' class='delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this schedule?\")'>
                  <i class='fa-solid fa-trash'></i>
                </a>
              </td>
            </tr>";
    }

    echo "</table>";
  } else {
    echo "<p>No schedules found.</p>";
  }
  ?>
</div>

<style>
.container {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 10px #ccc;
  max-width: 1000px;
  margin: 20px auto;
}

h2, h3 {
  background: #003366;
  color: white;
  padding: 8px;
  border-radius: 4px;
  margin-top: 25px;
}

form select, form input, form button {
  width: 100%;
  padding: 10px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

form button {
  background: #1fad1fff;
  color: white;
  border: none;
  cursor: pointer;
  font-weight: bold;
}

form button:hover {
  background: #0056b3;
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 25px;
  font-size: 14px;
}

th, td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: center;
}

th {
  background-color: #007bff;
  color: white;
}

/* ✅ Circle Action Buttons */
.actions {
  display: flex;
  justify-content: center;
  gap: 10px;
}

.actions a {
  width: 38px;
  height: 38px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  color: white;
  text-decoration: none;
  font-size: 16px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.2);
  transition: transform 0.15s ease, box-shadow 0.2s ease;
}

.actions a.edit {
  background: linear-gradient(145deg, #007bff, #0062cc);
}

.actions a.delete {
  background: linear-gradient(145deg, #dc3545, #b02a37);
}

.actions a:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 6px rgba(0,0,0,0.25);
}
</style>
