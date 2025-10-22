<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit();
}

// ✅ Add new activity
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['activity_name'])) {
  $activity_name = trim($_POST['activity_name']);
  if ($activity_name !== "") {
    $stmt = $conn->prepare("INSERT INTO activities (name) VALUES (?)");
    $stmt->bind_param("s", $activity_name);
    $stmt->execute();
  }
}

// ✅ Record attendance
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['record_attendance'])) {
  $student_id = $_POST['student_id'];
  $activity_id = $_POST['activity_id'];
  $date = $_POST['attendance_date'];
  $status = $_POST['status'];
  $score = $_POST['score'] !== "" ? floatval($_POST['score']) : null;

  $stmt = $conn->prepare("
    INSERT INTO attendance_details (student_id, activity_id, date, status, score)
    VALUES (?, ?, ?, ?, ?)
  ");
  $stmt->bind_param("iissd", $student_id, $activity_id, $date, $status, $score);
  $stmt->execute();
}

// ✅ Fetch data
$students = $conn->query("SELECT id, name FROM ashvee ORDER BY name ASC");
$activities = $conn->query("SELECT id, name FROM activities ORDER BY created_at DESC");
$summary = $conn->query("
  SELECT a.name AS activity, s.name AS student, ad.status, ad.score, ad.date
  FROM attendance_details ad
  JOIN activities a ON ad.activity_id = a.id
  JOIN ashvee s ON ad.student_id = s.id
  ORDER BY ad.date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    .hidden { display: none; }
    .nav-btn {
      cursor: pointer;
      padding: 0.5rem 1rem;
      border-bottom: 2px solid transparent;
      font-weight: 600;
      color: #4b5563;
    }
    .nav-btn.active {
      border-color: #6366f1;
      color: #6366f1;
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

  <!-- Navigation -->
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 flex space-x-6">
      <button class="nav-btn active" data-target="activities">Activities</button>
      <button class="nav-btn" data-target="students">Students</button>
      <button class="nav-btn" data-target="attendance">Attendance</button>
      <button class="nav-btn" data-target="summary">Summary</button>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="container mx-auto px-4 py-6 flex-grow">

    <!-- Activities -->
    <section id="activities-section" class="content-section">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">School Activities</h1>
      <form method="POST" class="mb-4 max-w-md">
        <input type="text" name="activity_name" placeholder="Add new activity"
               class="w-full px-3 py-2 border rounded-md" required>
        <button class="mt-2 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
          Add Activity
        </button>
      </form>
      <h2 class="font-semibold mb-2">Activities List</h2>
      <ul class="list-disc list-inside text-gray-700 max-w-md">
        <?php
        $acts = $conn->query("SELECT name FROM activities ORDER BY created_at DESC");
        if ($acts->num_rows > 0):
          while ($a = $acts->fetch_assoc()):
            echo "<li>" . htmlspecialchars($a['name']) . "</li>";
          endwhile;
        else:
          echo "<li class='text-gray-500'>No activities added yet.</li>";
        endif;
        ?>
      </ul>
    </section>

    <!-- Students -->
    <section id="students-section" class="content-section hidden">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">Students</h1>
      <ul class="list-disc list-inside text-gray-700 max-w-md">
        <?php
        $studs = $conn->query("SELECT name FROM ashvee ORDER BY name ASC");
        if ($studs->num_rows > 0):
          while ($s = $studs->fetch_assoc()):
            echo "<li>" . htmlspecialchars($s['name']) . "</li>";
          endwhile;
        else:
          echo "<li class='text-gray-500'>No students found.</li>";
        endif;
        ?>
      </ul>
    </section>

    <!-- Attendance -->
    <section id="attendance-section" class="content-section hidden max-w-md">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">Record Attendance</h1>
      <form method="POST">
        <input type="hidden" name="record_attendance" value="1">

        <div class="mb-4">
          <label class="block mb-1 font-medium text-gray-700">Select Activity</label>
          <select name="activity_id" class="w-full px-3 py-2 border rounded-md" required>
            <option value="">-- Select Activity --</option>
            <?php foreach ($activities as $act): ?>
              <option value="<?= $act['id'] ?>"><?= htmlspecialchars($act['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium text-gray-700">Select Student</label>
          <select name="student_id" class="w-full px-3 py-2 border rounded-md" required>
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $stu): ?>
              <option value="<?= $stu['id'] ?>"><?= htmlspecialchars($stu['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium text-gray-700">Date</label>
          <input type="date" name="attendance_date" class="w-full px-3 py-2 border rounded-md" required>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium text-gray-700">Status</label>
          <select name="status" class="w-full px-3 py-2 border rounded-md">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
          </select>
        </div>

        <div class="mb-4">
          <label class="block mb-1 font-medium text-gray-700">Score (%)</label>
          <input type="number" name="score" min="0" max="100" step="0.1"
                 class="w-full px-3 py-2 border rounded-md" placeholder="optional">
        </div>

        <button class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
          Record Attendance
        </button>
      </form>
    </section>

    <!-- Summary -->
    <section id="summary-section" class="content-section hidden max-w-3xl">
      <h1 class="text-2xl font-bold mb-4 text-gray-800">Attendance Summary</h1>
      <table class="w-full border-collapse text-gray-700">
        <thead class="bg-indigo-100">
          <tr>
            <th class="border px-3 py-1">Activity</th>
            <th class="border px-3 py-1">Student</th>
            <th class="border px-3 py-1">Date</th>
            <th class="border px-3 py-1">Status</th>
            <th class="border px-3 py-1">Score</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($summary->num_rows > 0): ?>
            <?php while ($row = $summary->fetch_assoc()): ?>
              <tr>
                <td class="border px-3 py-1"><?= htmlspecialchars($row['activity']) ?></td>
                <td class="border px-3 py-1"><?= htmlspecialchars($row['student']) ?></td>
                <td class="border px-3 py-1"><?= htmlspecialchars($row['date']) ?></td>
                <td class="border px-3 py-1"><?= htmlspecialchars($row['status']) ?></td>
                <td class="border px-3 py-1">
                  <?= $row['score'] !== null ? htmlspecialchars($row['score']).'%' : '—' ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-gray-500 py-2">No records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

  </main>

  <footer class="bg-white shadow py-4 text-center">
    <a href="logout_admin.php" class="text-indigo-600 hover:underline">Logout</a>
  </footer>

  <script>
    // Navigation logic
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
