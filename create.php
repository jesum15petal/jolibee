<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }

        .form-container {
            width: 400px;
            margin: auto;
            margin-top: 50px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #d60000;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<div class="form-container">

<h2>Add Employees</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="photo" required>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="text" name="position" placeholder="Position" required>
    <input type="number" name="salary" placeholder="Salary" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="contact_number" placeholder="Contact" required>
    <input type="email" name="email" placeholder="Email" required>

    <select name="gender">
        <option>Male</option>
        <option>Female</option>
    </select>

    <button name="save">Save</button>
</form>

</div>

<?php
if(isset($_POST['save'])){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $address = $_POST['address'];
    $contact = $_POST['contact_number'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];

    // upload image
    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $photo);

    $conn->query("INSERT INTO employees 
    (photo, name, age, position, salary, address, contact_number, email, gender)
    VALUES 
    ('$photo','$name','$age','$position','$salary','$address','$contact','$email','$gender')");

    echo "<script>alert('Employee Added'); window.location='index.php';</script>";
}
?>

</body>
</html>