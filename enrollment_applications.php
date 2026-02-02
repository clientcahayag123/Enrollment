<?php 
include('db_connect.php');
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    // Convert "Approved" → "Complete"
    if ($status === 'Approved') {
        $newStatus = 'Complete';
    } elseif ($status === 'Rejected') {
        $newStatus = 'Rejected';
    } else {
        echo "Invalid status";
        exit;
    }

    $stmt = $conn->prepare("UPDATE enrollment_application SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $id);

    if ($stmt->execute()) {
        echo $status; // returns "Approved" or "Rejected"
    } else {
        echo "Error updating status";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enrollment Application</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">

  <style>
    /* =================== MODERN ACTION BUTTONS =================== */
    .action-buttons {
      display: flex;
      gap: 8px;
      justify-content: center;
    }

    .icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: none;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .edit-btn {
      background-color: #e8f0ff;
      color: #0d6efd;
      border: 1px solid #bcd0ff;
    }
    .edit-btn:hover {
      background-color: #0d6efd;
      color: white;
    }

    .delete-btn {
      background-color: #fff0f0;
      color: #dc3545;
      border: 1px solid #f5c2c7;
    }
    .delete-btn:hover {
      background-color: #dc3545;
      color: white;
    }

    table td.actions {
      text-align: center;
    }

    /* =================== MODAL STYLES =================== */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
      background-color: #fff;
      margin: 8% auto;
      padding: 20px;
      border-radius: 10px;
      width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .modal-content h3 {
      margin-top: 0;
      color: #007bff;
    }

    .close-btn {
      float: right;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
      color: #333;
    }
    .close-btn:hover {
      color: red;
    }

    input, select {
      margin-bottom: 10px;
    }

    .success {
      color: green;
      font-weight: 500;
    }
    .error {
      color: red;
      font-weight: 500;
    }
  </style>
</head>
<body>
<div class="layout">
  <!-- Sidebar -->
  <?php include('includes/sidebar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enrollment Application</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">
  <div class="max-w-6xl mx-auto mt-10 p-6 bg-white rounded-2xl shadow-lg">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">Enrollment Application</h2>
    <p class="text-gray-500 mb-6">Review and approve student enrollment applications</p>

    <!-- Search + Button -->
    <div class="flex justify-between items-center mb-4">
      <div class="relative w-1/2">
        <input type="text" id="search" placeholder="Search applications..." 
               class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
        <i class="fa fa-search absolute left-3 top-2.5 text-gray-400"></i>
      </div>
      <a href="student_enrollment.php" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
        <i class="fa fa-user-plus"></i> Register Student
      </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left border-collapse">
        <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b">
          <tr>
            <th class="px-4 py-3">Tracking No.</th>
            <th class="px-4 py-3">Student Name</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">Program</th>
            <th class="px-4 py-3">Year Level</th>
            <th class="px-4 py-3">Submitted</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="tableBody" class="divide-y divide-gray-100">
        <?php
        $result = $conn->query("SELECT * FROM enrollment_application ORDER BY id DESC");
        if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            $tracking = "ENR-" . date("Y") . "-" . str_pad($row['id'], 4, "0", STR_PAD_LEFT);
            $statusColor = [
              "Pending" => "bg-yellow-100 text-yellow-800",
              "Under Review" => "bg-blue-100 text-blue-800",
              "Approved" => "bg-green-100 text-green-800",
              "Rejected" => "bg-red-100 text-red-800"
            ][$row['status']] ?? "bg-gray-100 text-gray-600";

            echo "
              <tr class='hover:bg-gray-50'>
                <td class='px-4 py-3 font-medium text-gray-700'>{$tracking}</td>
                <td class='px-4 py-3'>{$row['firstname']} {$row['lastname']}</td>
                <td class='px-4 py-3 text-gray-500'>{$row['email_address']}</td>
                <td class='px-4 py-3'>{$row['course']}</td>
                <td class='px-4 py-3'>{$row['year_level']}</td>
                <td class='px-4 py-3 text-gray-400'>{$row['date_submitted']}</td>
                <td class='px-4 py-3'>
                  <span class='px-3 py-1 text-xs font-semibold rounded-full {$statusColor}'>{$row['status']}</span>
                </td>
                <td class='px-4 py-3 text-center space-x-2'>
                  <button class='text-gray-600 hover:text-blue-600 viewBtn' data-id='{$row['id']}'><i class='fa fa-eye'></i></button>
                  <a href='edit_enrollment.php?id={$row['id']}' class='text-gray-600 hover:text-green-600'><i class='fa fa-edit'></i></a>
                </td>
              </tr>
            ";
          }
        } else {
          echo "<tr><td colspan='8' class='text-center py-4 text-gray-400'>No enrollment applications found.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL -->
  <div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-[800px] max-h-[90vh] overflow-y-auto p-8 relative">
      <button id="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="fa fa-times"></i>
      </button>
      <div id="modalContent"></div>
    </div>
  </div>

  <!-- JS -->
  <script>
    document.querySelectorAll('.viewBtn').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        fetch('view_enrollment_modal.php?id=' + id)
          .then(res => res.text())
          .then(html => {
            document.getElementById('modalContent').innerHTML = html;
            document.getElementById('viewModal').classList.remove('hidden');
            document.getElementById('viewModal').classList.add('flex');
          });
      });
    });

    document.getElementById('closeModal').addEventListener('click', () => {
      document.getElementById('viewModal').classList.add('hidden');
      document.getElementById('viewModal').classList.remove('flex');
    });
  </script>
  <script>
function updateStatus(id, status) {
  if (!confirm('Are you sure you want to ' + status + ' this application?')) return;

  fetch('update_status.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id + '&status=' + status
  })
  .then(res => res.text())
  .then(msg => {
    if (msg === 'Approved') {
      alert('Enrollment marked as COMPLETE successfully!');
      window.location.href = 'approved.php';
    } else if (msg === 'Rejected') {
      alert('Application rejected.');
      window.location.href = 'rejected.php';
    } else {
      alert('⚠️ ' + msg);
    }
  })
  .catch(err => alert('Error: ' + err));
}
</script>
</body>
</html>
