<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($sql);
    $member = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $id     = $_POST['id'];
    $name   = $_POST['name'];
    $number = $_POST['number'];
    $gender = $_POST['gender'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        
      
        if (file_exists($member['image'])) {
            unlink($member['image']);
        }

        $imageName = time() . '_' . $_FILES['image']['name'];
        $targetDir = "uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir);

        $updateSql = "UPDATE users SET name='$name', number='$number', gender='$gender', image='$targetDir' WHERE id=$id";
    } else {
        
        $updateSql = "UPDATE users SET name='$name', number='$number', gender='$gender' WHERE id=$id";
    }

    if ($conn->query($updateSql)) {
        
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow p-4" style="max-width: 500px; width: 100%;">
        <h4 class="text-center mb-4 text-warning fw-bold">Update Member</h4>

        <form action="update.php?id=<?php echo $member['id']; ?>" method="POST" enctype="multipart/form-data">
            
            
            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">

            
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $member['name']; ?>" required>
            </div>

            
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="number" class="form-control" value="<?php echo $member['number']; ?>" required>
            </div>

            
            <div class="mb-3">
                <label class="form-label d-block">Gender</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Male" <?php if($member['gender'] == 'Male') echo 'checked'; ?>>
                    <label class="form-check-label">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Female" <?php if($member['gender'] == 'Female') echo 'checked'; ?>>
                    <label class="form-check-label">Female</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Other" <?php if($member['gender'] == 'Other') echo 'checked'; ?>>
                    <label class="form-check-label">Other</label>
                </div>
            </div>

            
            <div class="mb-3">
                <label class="form-label d-block">Current Image</label>
                <img src="<?php echo $member['image']; ?>" width="70" height="70" class="rounded mb-2" style="object-fit:cover;">
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Agar new photo nahi lagani to khali chhod dein.</small>
            </div>

            
            <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">Update Record</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>