<?php
include 'db.php';
$error = "";

// Get employee ID from URL
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Fetch current employee data
$result = $conn->query("SELECT * FROM employees WHERE id = $id");
if($result->num_rows == 0){
    header("Location: index.php");
    exit();
}

$employee = $result->fetch_assoc();

// Update on form submission
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $age = trim($_POST['age']);
    $position = trim($_POST['position']);
    $salary = trim($_POST['salary']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $gender = trim($_POST['gender']);

    // Validation
    if(empty($name) || empty($age) || empty($position) || empty($salary) || empty($address) || empty($contact) || empty($email) || empty($gender)){
        $error = "All fields are required!";
    } elseif(!is_numeric($age) || !is_numeric($salary)){
        $error = "Age and Salary must be numbers!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    } else {
        $conn->query("UPDATE employees SET
            name='$name',
            age='$age',
            position='$position',
            salary='$salary',
            address='$address',
            contact_number='$contact',
            email='$email',
            gender='$gender'
            WHERE id=$id
        ");
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <style>
        body {
            font-family: Arial;
            background-color: #fff5f5;
            margin: 0;
        }

        .container {
            width: 450px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-top: 8px solid #d60000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #d60000;
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #d60000;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 10px;
            border-radius: 5px;
        }

        button:hover {
            background: #ffcc00;
            color: black;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #d60000;
        }
    </style>
</head>
<body>

<div class="container">
<h2>✏️ Edit Employee</h2>

<p class="error"><?= $error; ?></p>

<form method="POST">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($employee['name']); ?>">
    Age: <input type="number" name="age" value="<?= htmlspecialchars($employee['age']); ?>">
    Position: <input type="text" name="position" value="<?= htmlspecialchars($employee['position']); ?>">
    Salary: <input type="text" name="salary" value="<?= htmlspecialchars($employee['salary']); ?>">
    Address: <textarea name="address"><?= htmlspecialchars($employee['address']); ?></textarea>
    Contact Number: <input type="text" name="contact_number" value="<?= htmlspecialchars($employee['contact_number']); ?>">
    Email: <input type="email" name="email" value="<?= htmlspecialchars($employee['email']); ?>">
    Gender:
    <select name="gender">
        <option value="">--Select Gender--</option>
        <option value="Male" <?= $employee['gender']=='Male'?'selected':''; ?>>Male</option>
        <option value="Female" <?= $employee['gender']=='Female'?'selected':''; ?>>Female</option>
    </select>
    <button name="update">Update Employee</button>
</form>

<a href="index.php">⬅ Back to Employee List</a>

</div>

</body>
</html>