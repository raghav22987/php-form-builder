<?php
include '../includes/db.php';

if (!isset($_GET['form_id'])) {
    die("Form not found");
}

$form_id = intval($_GET['form_id']);

// fetch form data
$form = $conn->query(
    "SELECT * FROM forms WHERE id = $form_id"
)->fetch_assoc();

// fetch fields for form
$fields = $conn->query(
    "SELECT * FROM fields 
     WHERE form_id = $form_id 
     ORDER BY id"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($form['name']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2><?php echo htmlspecialchars($form['name']); ?></h2>
<p><?php echo htmlspecialchars($form['description']); ?></p>

<form method="POST" action="submit.php">
    <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

    <?php while ($field = $fields->fetch_assoc()): ?>

        <label><?php echo htmlspecialchars($field['label']); ?></label><br>

        <?php
        $name = "field_" . $field['id'];

        if ($field['field_type'] === 'textarea') {
        ?>
            <textarea name="<?php echo $name; ?>"
                <?php echo $field['required'] ? 'required' : ''; ?>>
            </textarea>

        <?php
        } elseif (in_array($field['field_type'], ['dropdown', 'radio', 'checkbox'])) {

            // decode options - handle null
            $options = !empty($field['options']) ? json_decode($field['options'], true) : [];

            if ($field['field_type'] === 'dropdown') {
        ?>
                <select name="<?php echo $name; ?>" <?php echo $field['required'] ? 'required' : ''; ?>>
                    <?php foreach ($options as $opt): ?>
                        <option value="<?php echo htmlspecialchars($opt); ?>">
                            <?php echo htmlspecialchars($opt); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

        <?php
            } else {
                foreach ($options as $opt) {
        ?>
                    <input type="<?php echo $field['field_type']; ?>"
                           name="<?php echo $name; ?>[]"
                           value="<?php echo htmlspecialchars($opt); ?>">
                    <?php echo htmlspecialchars($opt); ?><br>
        <?php
                }
            }
        } else {
        ?>
            <input type="<?php echo $field['field_type']; ?>"
                   name="<?php echo $name; ?>"
                   <?php echo $field['required'] ? 'required' : ''; ?>>
        <?php } ?>

        <br><br>

    <?php endwhile; ?>

    <button type="submit">Submit</button>
</form>

</body>
</html>
