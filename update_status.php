<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    if (!$id || !$status) {
        echo "Invalid request";
        exit;
    }

    // Fetch the student's data
    $query = $conn->query("SELECT * FROM enrollment_application WHERE id = '$id'");
    if (!$query || $query->num_rows === 0) {
        echo "Record not found";
        exit;
    }

    $row = $query->fetch_assoc();

    /* =====================================================
       ✅ APPROVE STUDENT
    ====================================================== */
    if ($status === 'Approved') {
        $current_year = date('y');
        $next_year = $current_year + 1;

        // Get last student number
        $latestQuery = $conn->query("SELECT student_no FROM enrollment_application WHERE student_no IS NOT NULL ORDER BY id DESC LIMIT 1");
        $latestNumber = 1;
        if ($latestQuery && $latestQuery->num_rows > 0) {
            $last = $latestQuery->fetch_assoc();
            preg_match('/(\d{5})$/', $last['student_no'], $match);
            if (isset($match[1])) $latestNumber = intval($match[1]) + 1;
        }

        $student_no = sprintf("02-%s%s-%05d", $current_year, $next_year, $latestNumber);
        $approved_at = date('Y-m-d H:i:s'); // current datetime

        // Update enrollment_application table
        $update = $conn->prepare("UPDATE enrollment_application 
                                  SET status = 'Complete', student_no = ?, approved_at = ? 
                                  WHERE id = ?");
        $update->bind_param("ssi", $student_no, $approved_at, $id);
        $update->execute();
        $update->close();

        // Insert into approved_students table
        $stmt = $conn->prepare("INSERT INTO approved_students 
          (application_id, lastname, firstname, middlename, gender, birthdate, email_address, contact_no, course, year_level, previous_school, school_year, guardian_name, relationship, guardian_contact, form138, valid_id, good_moral)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "isssssssssssssssss",
            $row['id'],
            $row['lastname'],
            $row['firstname'],
            $row['middlename'],
            $row['gender'],
            $row['birthdate'],
            $row['email_address'],
            $row['contact_no'],
            $row['course'],
            $row['year_level'],
            $row['previous_school'],
            $row['school_year'],
            $row['guardian_name'],
            $row['relationship'],
            $row['guardian_contact'],
            $row['form138'],
            $row['valid_id'],
            $row['good_moral']
        );
        $stmt->execute();
        $stmt->close();

        echo "Approved";
    }

    /* =====================================================
       ❌ REJECT STUDENT
    ====================================================== */
    elseif ($status === 'Rejected') {
        // Update enrollment_application table
        $update = $conn->prepare("UPDATE enrollment_application 
                                  SET status = 'Rejected' 
                                  WHERE id = ?");
        $update->bind_param("i", $id);
        $update->execute();
        $update->close();

        // Insert into rejected_students table
        $stmt = $conn->prepare("INSERT INTO rejected_students 
          (application_id, lastname, firstname, middlename, gender, birthdate, email_address, contact_no, course, year_level, previous_school, school_year, guardian_name, relationship, guardian_contact, form138, valid_id, good_moral)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "isssssssssssssssss",
            $row['id'],
            $row['lastname'],
            $row['firstname'],
            $row['middlename'],
            $row['gender'],
            $row['birthdate'],
            $row['email_address'],
            $row['contact_no'],
            $row['course'],
            $row['year_level'],
            $row['previous_school'],
            $row['school_year'],
            $row['guardian_name'],
            $row['relationship'],
            $row['guardian_contact'],
            $row['form138'],
            $row['valid_id'],
            $row['good_moral']
        );
        $stmt->execute();
        $stmt->close();

        echo "Rejected";
    }

    /* =====================================================
       ⚠️ INVALID STATUS
    ====================================================== */
    else {
        echo "Unknown status";
    }

    $conn->close();
}
?>
