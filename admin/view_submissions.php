<?php
include '../includes/db.php';

// fetch all forms for dropdown
$forms = $conn->query("SELECT * FROM forms");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submissions</title>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body>

<h2>View Submissions</h2>

<form method="POST">
    <select name="form_id" onchange="this.form.submit()">
        <option value="">Select form</option>
        <?php while($f = $forms->fetch_assoc()): ?>
            <option value="<?php echo $f['id']; ?>" <?php if(isset($_POST['form_id']) && $_POST['form_id']==$f['id']) echo "selected"; ?>>
                <?php echo htmlspecialchars($f['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>

<?php
if (isset($_POST['form_id']) && $_POST['form_id'] != '') {
    $form_id = intval($_POST['form_id']);

    // fetch submissions of selected form
    $subs = $conn->query(
        "SELECT * FROM submissions 
         WHERE form_id=$form_id 
         ORDER BY submitted_at DESC"
    );

    while ($s = $subs->fetch_assoc()) {
        echo "<h4>Submission #".$s['id']." at ".$s['submitted_at']."</h4>";

        // fetch values for each submission
        $vals = $conn->query(
            "SELECT * FROM submission_values 
             WHERE submission_id=".$s['id']
        );

        while ($v = $vals->fetch_assoc()) {
            // get field label for value
            $field = $conn->query(
                "SELECT label FROM fields WHERE id=".$v['field_id']
            )->fetch_assoc();

            echo "<b>".htmlspecialchars($field['label']).":</b> ".htmlspecialchars($v['value'])."<br>";
        }
        echo "<hr>";
    }
}
?>

</body>
</html>
