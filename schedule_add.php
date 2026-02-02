<?php
include('db_connect.php');

if (isset($_POST['add_schedule'])) {
    $subject_id = $_POST['subject_id'];
    $time_start = $_POST['time_start'];
    $time_end = $_POST['time_end'];
    $room = $_POST['room'];
    $day = $_POST['day'];

    // ✅ Prepared statement (secure)
    $stmt = $conn->prepare("INSERT INTO schedules (subject_id, time_start, time_end, room, day) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $subject_id, $time_start, $time_end, $room, $day);

    if ($stmt->execute()) {
        echo "<p class='success'>Schedule added successfully!</p>";
    } else {
        echo "<p class='error'> Error: " . $stmt->error . "</p>";
    }
}
?>

<form method="POST">
  <select name="subject_id" required>
    <option value="">Select Subject</option>
    <?php
    $subjects = $conn->query("SELECT subject_id, subject_name FROM subjects");
    while($s = $subjects->fetch_assoc()){
        echo "<option value='{$s['subject_id']}'>{$s['subject_name']}</option>";
    }
    ?>
  </select>

  <input type="time" name="time_start" required>
  <input type="time" name="time_end" required>
  <input type="text" name="room" placeholder="Room" required>
  <input type="text" name="day" placeholder="Day (e.g., MWF, TTh)" required>
  <button type="submit" name="add_schedule">Add Schedule</button>
</form>
