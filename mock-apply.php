<!-- apply.php -->
<?php
$job = isset($_GET['job']) ? htmlspecialchars($_GET['job']) : '';
$location = isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for <?php echo $job; ?></title>
</head>
<body>
  <h1>Apply for <?php echo $job; ?></h1>

  <form action="submit.php" method="POST" enctype="multipart/form-data">
    <label for="job">Job Title:</label>
    <input type="text" id="job" name="job" value="<?php echo $job; ?>" readonly><br><br>

    <label for="location">Location:</label>
    <input type="text" id="location" name="location" value="<?php echo $location; ?>" readonly><br><br>

    <label for="name">Your Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="email">Email:</label>
    <input type="email" name="email" required><br><br>

    <label for="resume">Upload Resume:</label>
    <input type="file" name="resume" accept=".pdf,.doc,.docx"><br><br>

    <button type="submit">Submit Application</button>
  </form>
</body>
</html>
