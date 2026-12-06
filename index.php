<?php
$name = "Hariharan";
$studentID = "18dit24f1077";
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Personal Page</title>
</head>
<body>
    <div>
        <h1>Welcome to my Page</h1>

        <h2>My Name is <?php echo $name; ?></h2>

        <h3>Mine <?php echo $studentID; ?></h3>

        <p>
            Today is <?php echo date("d-m-Y"); ?>
        </p>
    </div>
</body>
</html>
