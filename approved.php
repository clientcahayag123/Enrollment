<?php
session_start();
include('db_connect.php');

// Redirect if not admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approved Students | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <?php include('includes/sidebar.php'); ?>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <div class="max-w-7xl mx-auto">

      <h2 class="text-2xl font-bold text-gray-800 mb-4">Approved Students</h2>
      <p class="text-gray-500 mb-6">List of students who have been approved</p>

      <!-- Search -->
      <div class="flex mb-4">
        <div class="relative w-1/2">
          <input type="text" id="searchInput" placeholder="Search by Tracking No. or Name..."
                 class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
          <i class="fa fa-search absolute left-3 top-2.5 text-gray-400"></i>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm divide-y divide-gray-200" id="studentsTable">
          <thead class="bg-green-500 text-white uppercase text-xs">
            <tr>
              <th class="px-4 py-3 text-left">Tracking No.</th>
              <th class="px-4 py-3 text-left">Student Name</th>
              <th class="px-4 py-3 text-left">Gender</th>
              <th class="px-4 py-3 text-left">Birthdate</th>
              <th class="px-4 py-3 text-left">Address</th>
              <th class="px-4 py-3 text-left">Year Level</th>
              <th class="px-4 py-3 text-left">Contact No.</th>
              <th class="px-4 py-3 text-left">Approved At</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php
            // Fetch approved students
            $query = "SELECT * FROM enrollment_application WHERE status = 'Complete' ORDER BY id ASC";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Generate Tracking No.
                    $tracking = "ENR-" . date("Y") . "-" . str_pad($row['id'], 4, "0", STR_PAD_LEFT);

                    $firstname  = isset($row['firstname']) ? $row['firstname'] : '';
                    $lastname   = isset($row['lastname']) ? $row['lastname'] : '';
                    $gender     = isset($row['gender']) ? $row['gender'] : '';
                    $birthdate  = isset($row['birthdate']) ? date("M d, Y", strtotime($row['birthdate'])) : '';
                    $address    = isset($row['address']) ? $row['address'] : '';
                    $year       = isset($row['year_level']) ? $row['year_level'] : '';
                    $contact    = isset($row['contact_no']) ? $row['contact_no'] : '';
                    $approvedAt = isset($row['approved_at']) ? date("M d, Y H:i", strtotime($row['approved_at'])) : 'N/A';

                    echo "
                    <tr class='hover:bg-gray-50'>
                      <td class='px-4 py-3 font-medium'>{$tracking}</td>
                      <td class='px-4 py-3'>{$firstname} {$lastname}</td>
                      <td class='px-4 py-3'>{$gender}</td>
                      <td class='px-4 py-3'>{$birthdate}</td>
                      <td class='px-4 py-3'>{$address}</td>
                      <td class='px-4 py-3'>{$year}</td>
                      <td class='px-4 py-3'>{$contact}</td>
                      <td class='px-4 py-3'>{$approvedAt}</td>
                    </tr>
                    ";
                }
            } else {
                echo "<tr><td colspan='8' class='text-center py-4 text-gray-500'>No approved students found.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- Search JS -->
<script>
  const searchInput = document.getElementById('searchInput');
  const table = document.getElementById('studentsTable');
  searchInput.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) { // skip header
      const cells = rows[i].getElementsByTagName('td');
      const tracking = cells[0].textContent.toLowerCase();
      const name = cells[1].textContent.toLowerCase();

      if (tracking.includes(filter) || name.includes(filter)) {
        rows[i].style.display = '';
      } else {
        rows[i].style.display = 'none';
      }
    }
  });
</script>

</body>
</html>
