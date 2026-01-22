<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    $formName = trim($_POST['name']);
    $formDesc = trim($_POST['description']); 

    // query to insert new form in database
    $stmt = $conn->prepare("INSERT INTO forms (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $formName, $formDesc);
    $stmt->execute();

    // redirect using newly created form id
    header("Location: add_field.php?form_id=" . $stmt->insert_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Form</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <h2>Create New Form</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Form Name" required><br><br>
        <textarea name="description" placeholder="Form Description (optional)"></textarea><br><br>
        <a href="view_submissions.php" style="text-decoration: none; color: white; border: 2px solid #5a9; padding:2px; background-color: #5a9;">View Submissions</a><br>
        <button>Create Form</button>
    </form>
</body>
</html>
