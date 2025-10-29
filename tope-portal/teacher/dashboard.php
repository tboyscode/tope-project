<?php
session_start();
require_once("../config.php");

// Ensure teacher is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Fetch subjects for dropdown
$stmt = $pdo->prepare("SELECT id, subject_name FROM subjects ORDER BY subject_name ASC");
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle topic deletion
if (isset($_GET['delete'])) {
    $topic_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM topics WHERE id = :id AND created_by = :created_by");
    $stmt->execute([':id' => $topic_id, ':created_by' => $_SESSION['user_id']]);
    $message = "<p style='color:red;'>🗑️ Topic deleted successfully!</p>";
}

// Handle topic creation or update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_id = $_POST['subject_id'];
    $topic_title = trim($_POST['topic_title']);
    $topic_content = trim($_POST['topic_content']);
    $term = $_POST['term'];
    $class_level = $_POST['class_level'];
    $department = $_POST['department'];
    $created_by = $_SESSION['user_id'];
    $topic_id = $_POST['topic_id'] ?? null;

    if (!empty($subject_id) && !empty($topic_title) && !empty($term) && !empty($class_level)) {
        if ($topic_id) {
            // Update topic
            $stmt = $pdo->prepare("UPDATE topics 
                                   SET subject_id=:subject_id, topic_title=:topic_title, topic_content=:topic_content, 
                                       term=:term, class_level=:class_level, department=:department, updated_at=NOW() 
                                   WHERE id=:id AND created_by=:created_by");
            $stmt->execute([
                ':subject_id' => $subject_id,
                ':topic_title' => $topic_title,
                ':topic_content' => $topic_content,
                ':term' => $term,
                ':class_level' => $class_level,
                ':department' => $department,
                ':id' => $topic_id,
                ':created_by' => $created_by
            ]);
            $message = "<p style='color: green;'>✅ Topic updated successfully!</p>";
        } else {
            // Create topic
            $stmt = $pdo->prepare("INSERT INTO topics (subject_id, topic_title, topic_content, term, class_level, department, created_by, created_at)
                                   VALUES (:subject_id, :topic_title, :topic_content, :term, :class_level, :department, :created_by, NOW())");
            $stmt->execute([
                ':subject_id' => $subject_id,
                ':topic_title' => $topic_title,
                ':topic_content' => $topic_content,
                ':term' => $term,
                ':class_level' => $class_level,
                ':department' => $department,
                ':created_by' => $created_by
            ]);
            $message = "<p style='color: green;'>✅ Topic created successfully!</p>";
        }
    } else {
        $message = "<p style='color: red;'>⚠️ Please fill in all required fields.</p>";
    }
}

// Fetch teacher's topics
$stmt = $pdo->prepare("SELECT t.*, s.subject_name 
                       FROM topics t 
                       JOIN subjects s ON t.subject_id = s.id 
                       WHERE t.created_by = :created_by
                       ORDER BY t.created_at DESC");
$stmt->execute([':created_by' => $_SESSION['user_id']]);
$topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create & Manage Topics - Teacher Dashboard</title>

<!-- TinyMCE (with your API key) -->
<script src="https://cdn.tiny.cloud/1/fc7fjw5ja4bpabesul7y1f8xdfmgfn8ji7x24nojl9axfv97/tinymce/8/tinymce.min.js" referrerpolicy="origin"></script>

<script>
<!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/fc7fjw5ja4bpabesul7y1f8xdfmgfn8ji7x24nojl9axfv97/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  tinymce.init({
    selector: 'textarea',
    plugins: [
      // Core editing features
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      // Your account includes a free trial of TinyMCE premium features
      // Try the most popular premium features until Nov 5, 2025:
      'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
    uploadcare_public_key: 'f1fc2c56f3f249265a47',
  });
</script>
<textarea>
  Welcome to TinyMCE!
</textarea>
</script>

<style>
body {
  font-family: Arial, sans-serif;
  background: #f8f8f8;
  margin: 20px;
}
.container {
  max-width: 900px;
  margin: auto;
}
.card {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}
.topic {
  background: #fff;
  padding: 15px;
  margin-bottom: 15px;
  border-radius: 8px;
  box-shadow: 0 0 4px rgba(0,0,0,0.1);
}
.topic h3 {
  color: #007BFF;
  margin: 0;
}
.topic small {
  color: #555;
}
button, a.btn {
  background: #007BFF;
  color: white;
  border: none;
  padding: 8px 12px;
  border-radius: 5px;
  cursor: pointer;
  text-decoration: none;
}
a.btn-delete {
  background: red;
}
a.btn-edit {
  background: green;
}
</style>
</head>
<body>

<form action="/tope-portal/auth/logout.php">
<button type="submit">Logout</button>
</form>

<div class="container">
    <h2>Create / Edit Topic</h2>
    <?= $message ?>

    <div class="card">
        <form method="POST">
            <input type="hidden" name="topic_id" id="topic_id">

            <label>Subject:</label><br>
            <select name="subject_id" id="subject_id" required>
                <option value="">Select Subject</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject['id']; ?>"><?= htmlspecialchars($subject['subject_name']); ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Topic Title:</label><br>
            <input type="text" name="topic_title" id="topic_title" required style="width:100%;"><br><br>

            <label>Topic Content / Notes:</label><br>
            <textarea id="topic_content" name="topic_content"></textarea><br><br>

            <label>Term:</label><br>
            <select name="term" id="term" required>
                <option value="First Term">First Term</option>
                <option value="Second Term">Second Term</option>
                <option value="Third Term">Third Term</option>
            </select><br><br>

            <label>Class:</label><br>
            <select name="class_level" id="class_level" required>
                <option value="JSS1">JSS1</option>
                <option value="JSS2">JSS2</option>
                <option value="JSS3">JSS3</option>
                <option value="SS1">SS1</option>
                <option value="SS2">SS2</option>
                <option value="SS3">SS3</option>
            </select><br><br>

            <label>Department:</label><br>
            <select name="department" id="department" required>
                <option value="None">None</option>
                <option value="Science">Science</option>
                <option value="Art">Art</option>
                <option value="Commercial">Commercial</option>
            </select><br><br>

            <button type="submit">Save Topic</button>
        </form>
    </div>

    <h2>Your Topics</h2>
    <?php foreach ($topics as $topic): ?>
        <div class="topic">
            <h3><?= htmlspecialchars($topic['topic_title']); ?></h3>
            <small>
                <b>Subject:</b> <?= htmlspecialchars($topic['subject_name']); ?> |
                <b>Term:</b> <?= htmlspecialchars($topic['term']); ?> |
                <b>Class:</b> <?= htmlspecialchars($topic['class_level']); ?> |
                <b>Department:</b> <?= htmlspecialchars($topic['department']); ?>
            </small>
            <div style="margin-top:10px;"><?= $topic['topic_content']; ?></div>
            <div style="margin-top:10px;">
                <a href="#" class="btn btn-edit" onclick='editTopic(<?= json_encode($topic) ?>)'>✏️ Edit</a>
                <a href="?delete=<?= $topic['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this topic?')">🗑️ Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
function editTopic(topic) {
    document.getElementById('topic_id').value = topic.id;
    document.getElementById('subject_id').value = topic.subject_id;
    document.getElementById('topic_title').value = topic.topic_title;
    tinymce.get('topic_content').setContent(topic.topic_content);
    document.getElementById('term').value = topic.term;
    document.getElementById('class_level').value = topic.class_level;
    document.getElementById('department').value = topic.department;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

</body>
</html>
