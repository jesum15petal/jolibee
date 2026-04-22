<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Jollibee Employee Management</title>

    <style>
        body {
            font-family: Arial;
            margin: 20px;

            background-image: url('img/1654024.webp');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.55);
            z-index: -1;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #b61d02f1;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 20px;
            min-height: 200px;
        }

        .logo {
            position: absolute;
            left: 20px;
            width: 220px;
            height: 220px;
            object-fit: contain;
        }

        .header h1 {
            color: white;
            font-size: 48px;
            margin: 0;
        }

        .top-bar {
            margin: 20px 0;
        }

        .top-bar a {
            text-decoration: none;
            background: #b91600ec;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.92);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #b61b00;
            color: white;
            padding: 12px;
        }

        td {
            text-align: center;
            padding: 10px;
        }

        tr:nth-child(even) {
            background: rgba(255,0,0,0.08);
        }

        .photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* 🔥 BUTTON STYLES */
        .edit-btn {
            background-color: #28a745;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        /* ✨ HOVER EFFECT */
        .edit-btn:hover {
            background-color: #218838;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .delete-btn:hover {
            background-color: #b61d02;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* 👇 CLICK EFFECT */
        .edit-btn:active,
        .delete-btn:active {
            transform: scale(0.95);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>

<div class="header">
    <img src="pictures\jollibee logo.jpg" class="logo">
    <h1>Jollibee Employee Management</h1>
</div>

<div class="top-bar">
    <a href="create.php">➕ Add Employee</a>
</div>

<form method="GET">
    <input type="text" name="search" placeholder="Search name..."
        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button>Search</button>
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Age</th>
    <th>Position</th>
    <th>Salary</th>
    <th>Address</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Gender</th>
    <th>Action</th>
</tr>

<?php
$search = $_GET['search'] ?? "";

$sql = "SELECT * FROM employees";
if($search != ""){
    $sql .= " WHERE name LIKE '%$search%'";
}

$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td><img src='uploads/{$row['photo']}' class='photo'></td>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['position']}</td>
        <td>{$row['salary']}</td>
        <td>{$row['address']}</td>
        <td>{$row['contact_number']}</td>
        <td>{$row['email']}</td>
        <td>{$row['gender']}</td>
        <td>
            <a class='edit-btn' href='edit.php?id={$row['id']}'>✏️ Edit</a>
            <a class='delete-btn' href='delete.php?id={$row['id']}'
            onclick='return confirm(\"Are you sure you want to delete this employee?\")'>🗑️ Delete</a>
        </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='11'>No employees found</td></tr>";
}
?>

</table>

</body>
</html>