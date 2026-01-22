<?php
include '../includes/db.php';

$form_id = intval($_POST['form_id']);

// create new submission entry
$conn->query("INSERT INTO submissions (form_id) VALUES ($form_id)");
$submission_id = $conn->insert_id;

foreach ($_POST as $key => $value) {

    // process only form fields
    if (strpos($key, 'field_') === 0) {

        $field_id = intval(str_replace('field_', '', $key));

        // handle checkbox / multiple values
        if (is_array($value)) {
            $value = implode(', ', $value);
        }

        // save field values
        $stmt = $conn->prepare(
            "INSERT INTO submission_values (submission_id, field_id, value)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iis", $submission_id, $field_id, $value);
        $stmt->execute();
    }
}

echo "Form submitted successfully! 
      <a href='form.php?form_id=$form_id'>Go back</a>";
