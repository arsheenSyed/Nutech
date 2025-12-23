<!-- submit.php -->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job = htmlspecialchars($_POST['job']);
    $location = htmlspecialchars($_POST['location']);
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    
    // Resume upload (optional)
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === 0) {
        $resumeName = $_FILES['resume']['name'];
        $resumeTmp = $_FILES['resume']['tmp_name'];
        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadPath = $uploadDir . basename($resumeName);
        move_uploaded_file($resumeTmp, $uploadPath);
    } else {
        $resumeName = "No resume uploaded.";
    }

    // Output confirmation
    echo "<h2>Thank you, $name!</h2>";
    echo "<p>Your application for the <strong>$job</strong> position in <strong>$location</strong> has been received.</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Resume: $resumeName</p>";
} else {
    echo "Invalid request.";
}
?>
