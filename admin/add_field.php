<?php
include '../includes/db.php';

if (!isset($_GET['form_id'])) {
    die("Form ID missing");
}

$form_id = intval($_GET['form_id']);

// Handle delete
if (isset($_GET['delete_field_id'])) {
    $delete_id = intval($_GET['delete_field_id']);
    $stmt = $conn->prepare("DELETE FROM fields WHERE id = ? AND form_id = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ii", $delete_id, $form_id);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    header("Location: add_field.php?form_id=$form_id");
    exit;
}

// Handle edit submit
if (isset($_POST['update_field_id']) && !empty($_POST['update_field_id'])) {
    $update_id = intval($_POST['update_field_id']);
    $label = trim($_POST['label']);
    $type = $_POST['type'];
    $placeholder = !empty(trim($_POST['placeholder'])) ? trim($_POST['placeholder']) : null;
    $required = isset($_POST['required']) ? 1 : 0;
    $options = isset($_POST['options']) && !empty(trim($_POST['options'])) ? json_encode(array_map('trim', explode(',', $_POST['options']))) : null;

    $stmt = $conn->prepare("UPDATE fields SET label=?, field_type=?, placeholder=?, required=?, options=? WHERE id=? AND form_id=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssissii", $label, $type, $placeholder, $required, $options, $update_id, $form_id);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    header("Location: add_field.php?form_id=$form_id");
    exit;
}

// Handle add new field
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (empty($_POST['update_field_id']) || !isset($_POST['update_field_id']))) {
    $label = trim($_POST['label']);
    $type = $_POST['type'];
    $placeholder = !empty(trim($_POST['placeholder'])) ? trim($_POST['placeholder']) : null;
    $required = isset($_POST['required']) ? 1 : 0;
    $options = isset($_POST['options']) && !empty(trim($_POST['options'])) ? json_encode(array_map('trim', explode(',', $_POST['options']))) : null;

    $stmt = $conn->prepare("INSERT INTO fields (form_id, label, field_type, placeholder, required, options) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("isssss", $form_id, $label, $type, $placeholder, $required, $options);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    header("Location: add_field.php?form_id=$form_id");
    exit;
}

// Fetch field for editing
$edit_field = null;
if (isset($_GET['edit_field_id'])) {
    $edit_id = intval($_GET['edit_field_id']);
    $stmt = $conn->prepare("SELECT * FROM fields WHERE id=? AND form_id=?");
    $stmt->bind_param("ii", $edit_id, $form_id);
    $stmt->execute();
    $edit_field = $stmt->get_result()->fetch_assoc();
}

// Fetch all fields for this form
$fields = $conn->query("SELECT * FROM fields WHERE form_id=$form_id ORDER BY id");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add / Edit Field</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2>Add / Edit Field</h2>

<form method="POST">
    <input type="hidden" name="update_field_id" value="<?php echo $edit_field['id'] ?? ''; ?>">

    <input type="text" name="label" placeholder="Field Label" required value="<?php echo $edit_field['label'] ?? ''; ?>"><br><br>

    <select name="type" required>
        <?php 
        $types = ['text','email','number','textarea','dropdown','radio','checkbox'];
        foreach($types as $t){
            $sel = ($edit_field['field_type']??'')==$t?'selected':'';
            echo "<option value='$t' $sel>$t</option>";
        }
        ?>
    </select><br><br>

    <input type="text" name="placeholder" placeholder="Placeholder (optional)" value="<?php echo $edit_field['placeholder'] ?? ''; ?>"><br><br>

    <input type="checkbox" name="required" <?php if(($edit_field['required']??0)) echo 'checked'; ?>> Required<br><br>

    <textarea name="options" placeholder="Comma-separated options"><?php 
        if(isset($edit_field['options'])) echo implode(',', json_decode($edit_field['options'], true)); 
    ?></textarea><br><br>

    <button><?php echo isset($edit_field)?'Update Field':'Add Field'; ?></button>
</form>

<h3>Fields of this Form</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Label</th>
    <th>Type</th>
    <th>Required</th>
    <th>Actions</th>
</tr>
<?php while($f=$fields->fetch_assoc()): ?>
<tr>
    <td><?php echo $f['id']; ?></td>
    <td><?php echo htmlspecialchars($f['label']); ?></td>
    <td><?php echo $f['field_type']; ?></td>
    <td><?php echo $f['required']?'Yes':'No'; ?></td>
    <td>
        <a href="add_field.php?form_id=<?php echo $form_id; ?>&edit_field_id=<?php echo $f['id']; ?>">Edit</a> | 
        <a href="add_field.php?form_id=<?php echo $form_id; ?>&delete_field_id=<?php echo $f['id']; ?>" onclick="return confirm('Delete this field?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<p>
Public form link: 
<a href="../public/form.php?form_id=<?php echo $form_id; ?>" target="_blank">Open Form</a>
</p>

</body>
</html>
