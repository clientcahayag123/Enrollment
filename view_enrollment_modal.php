<?php
include('db_connect.php');

if (!isset($_GET['id'])) exit("Invalid Request");

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM enrollment_application WHERE id = $id");
if (!$res || $res->num_rows == 0) exit("<p class='text-gray-500'>No details found.</p>");

$row = $res->fetch_assoc();
?>

<h2 class="text-2xl font-bold text-gray-800 mb-2">Enrollment Application Details</h2>
<p class="text-gray-500 mb-4">Tracking No: ENR-<?php echo date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT); ?></p>

<!-- Step Progress Bar -->
<div class="flex justify-between items-center mb-6">
  <div class="flex-1 text-center">
    <div class="w-10 h-10 bg-green-500 text-white rounded-full mx-auto flex items-center justify-center font-bold">1</div>
    <p class="text-sm text-green-600 font-medium mt-1">Application Submitted</p>
  </div>
  <div class="h-0.5 bg-gray-300 flex-1 mx-2"></div>
  <div class="flex-1 text-center">
    <div class="w-10 h-10 bg-gray-200 rounded-full mx-auto flex items-center justify-center font-bold">2</div>
    <p class="text-sm text-gray-500 mt-1">Officially Enrolled</p>
  </div>  
</div>

<!-- Personal Details -->
<h3 class="text-lg font-semibold text-gray-800 mb-2">Personal Details</h3>
<div class="grid grid-cols-2 gap-4 mb-4 text-sm">
  <div><strong>Full Name:</strong> <?= $row['firstname'].' '.$row['middlename'].' '.$row['lastname'] ?></div>
  <div><strong>Birth Date:</strong> <?= $row['birthdate'] ?></div>
  <div><strong>Gender:</strong> <?= $row['gender'] ?></div>
  <div><strong>Contact Number:</strong> <?= $row['contact_no'] ?></div>
  <div><strong>Email:</strong> <?= $row['email_address'] ?></div>
</div>

<!-- Academic Information -->
<h3 class="text-lg font-semibold text-gray-800 mb-2">Academic Information</h3>
<div class="grid grid-cols-2 gap-4 mb-4 text-sm">
  <div><strong>Program:</strong> <?= $row['course'] ?></div>
  <div><strong>Year Level:</strong> <?= $row['year_level'] ?></div>
  <div><strong>Last School Attended:</strong> <?= $row['previous_school'] ?></div>
  <div><strong>School Year:</strong> <?= $row['school_year'] ?></div>
</div>

<!-- Guardian Information -->
<h3 class="text-lg font-semibold text-gray-800 mb-2">Parent / Guardian Information</h3>
<div class="grid grid-cols-2 gap-4 mb-4 text-sm">
  <div><strong>Guardian Name:</strong> <?= $row['guardian_name'] ?></div>
  <div><strong>Relationship:</strong> <?= $row['relationship'] ?></div>
  <div><strong>Contact Number:</strong> <?= $row['guardian_contact'] ?></div>
</div>

<!-- Submitted Documents -->
<h3 class="text-lg font-semibold text-gray-800 mb-2">Submitted Documents</h3>
<ul class="text-sm mb-6">
  <li><strong>Form 138:</strong> <a href="<?= $row['form138'] ?>" target="_blank" class="text-blue-600 hover:underline">View</a></li>
  <li><strong>Valid ID:</strong> <a href="<?= $row['valid_id'] ?>" target="_blank" class="text-blue-600 hover:underline">View</a></li>
  <li><strong>Good Moral Certificate:</strong> <a href="<?= $row['good_moral'] ?>" target="_blank" class="text-blue-600 hover:underline">View</a></li>
</ul>

<!-- Approve / Reject -->
<div class="flex justify-end space-x-4">
  <button onclick="updateStatus(<?php echo $row['id']; ?>, 'Approved')" class="bg-green-500 text-white px-4 py-2 rounded-lg">Approve Enrollment</button>
<button onclick="updateStatus(<?php echo $row['id']; ?>, 'Rejected')" class="bg-red-500 text-white px-4 py-2 rounded-lg">Reject Application</button>
</div>

<script>
function updateStatus(id, status) {
  if (!confirm('Are you sure you want to ' + status + ' this application?')) return;
  fetch('update_status.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id + '&status=' + status
  }).then(res => res.text()).then(msg => {
    if (msg === 'Approved') {
      alert('✅ Application approved successfully!');
      window.location.href = 'approved.php';
    } else if (msg === 'Rejected') {
      alert('❌ Application rejected.');
      window.location.href = 'rejected.php';
    } else {
      alert('⚠️ ' + msg);
    }
  });
}
</script>

