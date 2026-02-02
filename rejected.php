<?php
include('db_connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rejected Enrollments</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 font-sans">
  <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">❌ Rejected Enrollment Applications</h2>
    <a href="enrollment_applications.php" class="text-blue-600 hover:underline text-sm">← Back to Applications</a>

    <div class="overflow-x-auto mt-4">
      <table class="w-full border-collapse text-sm">
        <thead class="bg-gray-50 border-b">
          <tr class="text-left text-gray-600 uppercase text-xs">
            <th class="px-4 py-2">Tracking No.</th>
            <th class="px-4 py-2">Student Name</th>
            <th class="px-4 py-2">Program</th>
            <th class="px-4 py-2">Year Level</th>
            <th class="px-4 py-2">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php
          $result = $conn->query("SELECT * FROM enrollment_application WHERE status = 'Rejected' ORDER BY id DESC");
          if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              $tracking = "ENR-" . date("Y") . "-" . str_pad($row['id'], 4, "0", STR_PAD_LEFT);
              echo "
                <tr class='hover:bg-gray-50'>
                  <td class='px-4 py-2 font-medium'>{$tracking}</td>
                  <td class='px-4 py-2'>{$row['firstname']} {$row['lastname']}</td>
                  <td class='px-4 py-2'>{$row['course']}</td>
                  <td class='px-4 py-2'>{$row['year_level']}</td>
                  <td class='px-4 py-2'>
                    <span class='bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold'>Rejected</span>
                  </td>
                </tr>
              ";
            }
          } else {
            echo "<tr><td colspan='5' class='text-center py-4 text-gray-400'>No rejected applications found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
