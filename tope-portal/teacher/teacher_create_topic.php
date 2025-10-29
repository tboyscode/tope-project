<?php
require_once("../config.php");
session_set_cookie_params(['path' => '/']);
session_start();

// ✅ Ensure only logged-in teachers can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

$teacher_id = $_SESSION['user']['id'];
$message = "";

// ✅ Handle topic creation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_id   = trim($_POST['subject_id']);
    $topic_title  = trim($_POST['topic_title']);
    $topic_content = trim($_POST['topic_content']);
    $term         = trim($_POST['term']);
    $class_level  = trim($_POST['class_level']);
    $department   = trim($_POST['department']);

    if (!empty($subject_id) && !empty($topic_title) && !empty($topic_content) && !empty($term) && !empty($class_level) && !empty($department)) {
        // ✅ Prevent duplicate topics for same subject, term, class, department, and teacher
        $check = $pdo->prepare("
            SELECT COUNT(*) FROM topics 
            WHERE subject_id = ? AND topic_title = ? AND term = ? 
            AND class_level = ? AND department = ? AND created_by = ?
        ");
        $check->execute([$subject_id, $topic_title, $term, $class_level, $department, $teacher_id]);
        $exists = $check->fetchColumn();

        if ($exists > 0) {
            $message = "⚠️ Topic already exists for this subject, term, class, and department.";
        } else {
            $insert = $pdo->prepare("
                INSERT INTO topics (subject_id, topic_title, topic_content, term, class_level, department, created_by, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $insert->execute([$subject_id, $topic_title, $topic_content, $term, $class_level, $department, $teacher_id]);
            $message = "✅ Topic created successfully!";
        }
    } else {
        $message = "⚠️ Please fill in all fields before submitting.";
    }
}

// ✅ Handle topic search
$search_term = isset($_GET['search_term']) ? trim($_GET['search_term']) : "";

// ✅ Fetch topics created by this teacher
if (!empty($search_term)) {
    $topics = $pdo->prepare("
        SELECT t.*, s.subject_name 
        FROM topics t
        JOIN subjects s ON t.subject_id = s.id
        WHERE t.created_by = ? AND t.term LIKE ?
        ORDER BY t.id DESC
    ");
    $topics->execute([$teacher_id, "%$search_term%"]);
} else {
    $topics = $pdo->prepare("
        SELECT t.*, s.subject_name 
        FROM topics t
        JOIN subjects s ON t.subject_id = s.id
        WHERE t.created_by = ?
        ORDER BY t.id DESC
    ");
    $topics->execute([$teacher_id]);
}

// ✅ Fetch subjects for dropdown
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Topic | Teacher Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 30px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #b00;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        td {
            background: #fafafa;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .search-box input {
            width: calc(100% - 100px);
            display: inline-block;
        }
        .search-box button {
            display: inline-block;
            width: 90px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Teacher - Create New Topic</h2>
    <p class="message"><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <label>Subject:</label>
        <select name="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php foreach ($subjects as $subject): ?>
                <option value="<?= htmlspecialchars($subject['id']) ?>"><?= htmlspecialchars($subject['subject_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Topic Title:</label>
        <input type="text" name="topic_title" placeholder="Enter topic title" required>

        <label>Term:</label>
        <select name="term" required>
            <option value="">-- Select Term --</option>
            <option>First Term</option>
            <option>Second Term</option>
            <option>Third Term</option>
        </select>

        <label>Class Level:</label>
        <input type="text" name="class_level" placeholder="e.g. SS1" required>

        <label>Department:</label>
        <input type="text" name="department" placeholder="e.g. Science" required>

        <label>Topic Content:</label>
        <textarea name="topic_content" rows="6" placeholder="Write your topic content here..." required></textarea>

        <button type="submit">Create Topic</button>
    </form>

    <div class="search-box">
        <form method="GET">
            <input type="text" name="search_term" placeholder="Search by term (e.g. First Term)" value="<?= htmlspecialchars($search_term) ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <h3>Your Topics</h3>
    <table>
        <tr>
            <th>Subject</th>
            <th>Topic Title</th>
            <th>Term</th>
            <th>Class</th>
            <th>Department</th>
            <th>Content</th>
            <th>Created At</th>
        </tr>
        <?php if ($topics->rowCount() > 0): ?>
            <?php foreach ($topics as $topic): ?>
                <tr>
                    <td><?= htmlspecialchars($topic['subject_name']) ?></td>
                    <td><?= htmlspecialchars($topic['topic_title']) ?></td>
                    <td><?= htmlspecialchars($topic['term']) ?></td>
                    <td><?= htmlspecialchars($topic['class_level']) ?></td>
                    <td><?= htmlspecialchars($topic['department']) ?></td>
                    <td><?= nl2br(htmlspecialchars($topic['topic_content'])) ?></td>
                    <td><?= htmlspecialchars($topic['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No topics found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
