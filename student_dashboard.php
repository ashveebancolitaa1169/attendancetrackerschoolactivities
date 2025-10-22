<?php
session_start();
include 'db_connection.php';

// Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: loginstudent.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// ✅ Fetch student’s activities + grades
$sql = "
    SELECT a.name AS activity, ad.date, ad.status, ad.score
    FROM attendance_details ad
    JOIN activities a ON ad.activity_id = a.id
    WHERE ad.student_id = ?
    ORDER BY ad.date DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$records = $stmt->get_result();

// ✅ Fetch all available activities (for the “Activities” tab)
$activities = $conn->query("SELECT name FROM activities ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Dashboard - Activities & Grades</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    .hidden { display: none; }
    .nav-btn {
      cursor: pointer;
      padding: 0.5rem 1rem;
      border-bottom: 2px solid transparent;
      font-weight: 600;
      color: #4b5563; /* gray-700 */
    }
    .nav-btn.active {
      border-color: #6366f1; /* indigo-500 */
      color: #6366f1;
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

  <!-- Navigation -->
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 flex space-x-6">
      <button class="nav-btn active" data-target="activities">Activities</button>
      <button class="nav-btn" data-target="grades">Grades</button>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="container mx-auto px-4 py-6 flex-grow">

    <!-- Activities Section -->
    <section id="activities-section" class="content-section">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">School Activities</h1>
      <ul id="activities-list" class="list-disc list-inside text-gray-700 max-w-md">
        <?php if ($activities && $activities->num_rows > 0): ?>
          <?php while ($act = $activities->fetch_assoc()): ?>
            <li><?= htmlspecialchars($act['name']) ?></li>
          <?php endwhile; ?>
        <?php else: ?>
          <li class="text-gray-500">No activities available yet.</li>
        <?php endif; ?>
      </ul>
    </section>

    <!-- Grades Section -->
    <section id="grades-section" class="content-section hidden">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">Your Grades & Attendance</h1>
      <table class="w-full max-w-3xl border-collapse">
        <thead>
          <tr class="bg-indigo-100">
            <th class="border px-3 py-1 text-left">Activity</th>
            <th class="border px-3 py-1">Date</th>
            <th class="border px-3 py-1">Status</th>
            <th class="border px-3 py-1">Grade (%)</th>
          </tr>
        </thead>
        <tbody id="grades-list" class="text-gray-700">
          <?php if ($records->num_rows > 0): ?>
            <?php while ($r = $records->fetch_assoc()): ?>
              <tr>
                <td class="border px-3 py-1"><?= htmlspecialchars($r['activity']) ?></td>
                <td class="border px-3 py-1"><?= htmlspecialchars($r['date']) ?></td>
                <td class="border px-3 py-1"><?= htmlspecialchars($r['status']) ?></td>
                <td class="border px-3 py-1">
                  <?= $r['score'] !== null ? htmlspecialchars($r['score']).'%' : '—' ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="border text-center text-gray-500 py-2">No attendance records found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-white shadow py-4 text-center">
    <p class="text-gray-600">Logged in as <strong><?= htmlspecialchars($student_name) ?></strong></p>
    <a href="logout.php" class="text-indigo-600 hover:underline ml-2">Logout</a>
  </footer>

  <script>
    // Navigation tab logic
    const navButtons = document.querySelectorAll('.nav-btn');
    const sections = document.querySelectorAll('.content-section');

    navButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        navButtons.forEach(b => b.classList.remove('active'));
        sections.forEach(s => s.classList.add('hidden'));
        btn.classList.add('active');
        document.getElementById(btn.dataset.target + '-section').classList.remove('hidden');
      });
    });
  </script>
</body>
</html>
