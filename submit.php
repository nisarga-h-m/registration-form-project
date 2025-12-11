<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Application Submitted Successfully</h2>
    <h3>Submitted Details</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($_POST['fullname']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($_POST['phone']); ?></p>
    <p><strong>Course:</strong> <?php echo htmlspecialchars($_POST['course']); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($_POST['gender']); ?></p>
    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($_POST['address'])); ?></p>
</div>
</body>
</html>
