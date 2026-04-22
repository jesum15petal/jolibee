
<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Jollibee Employee Management</title>

    <style>
        body {
            font-family: Arial;
            margin: 20px;

            /* FULL SCREEN BACKGROUND */
            background-image: url('img/1654024.webp');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        /* LIGHT OVERLAY FOR READABILITY */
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

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #d60000;
            padding: 30px 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* BIG LOGO */
        .logo {
            position: absolute;
            left: 20px;
            width: 120px;
            height: 120px;
            object-fit: contain;
        }

        /* BIG TITLE */
        .header h1 {
            color: white;
            margin: 0;
            font-size: 48px;
            font-weight: bold;
            text-align: center;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .top-bar a {
            text-decoration: none;
            color: white;
            background: #d60000;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 16px;
        }

        .top-bar a:hover {
            background: #ffcc00;
            color: black;
        }

        .search-box {
            margin-bottom: 20px;
            text-align: right;
        }

        .search-box input[type="text"] {
            padding: 8px;
            width: 260px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .search-box button {
            padding: 8px 12px;
            background: #d60000;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .search-box button:hover {
            background: #ffcc00;
            color: black;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.92);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #d60000;
            color: white;
            padding: 12px;
            font-size: 16px;
        }

        td {
            padding: 10px;
            text-align: center;
            color: black;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 0, 0, 0.08);
        }

        a.action-link {
            color: #d60000;
            text-decoration: none;
            font-weight: bold;
        }

        a.action-link:hover {
            color: #ffcc00;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="img/1654024.webp" alt="Jollibee Logo" class="logo">
    <h1>Jollibee Employee Management</h1>
</div>

<div class="top-bar">
    <div><a href="create.php">➕ Add Employee</a></div>
</div>

<!-- SEARCH -->
<div class="search-box">
<form method="GET">
    <input type="text" name="search" placeholder="Search employee name..."
        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button>Search</button>
</form>
</div>

<!-- TABLE -->
<table border="1">
<tr>
    <th>ID</th>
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
$search = isset($_GET['search']) ? $_GET['search'] : "";

$sql = "SELECT * FROM employees";
if($search != ""){
    $sql .= " WHERE name LIKE '%$search%'";
}

$result = $conn->query($sql);

if($result->num_rows == 0){
    echo '<tr><td colspan="10">No employees found.</td></tr>';
} else {
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['position']}</td>
        <td>{$row['salary']}</td>
        <td>{$row['address']}</td>
        <td>{$row['contact_number']}</td>
        <td>{$row['email']}</td>
        <td>{$row['gender']}</td>
        <td>
            <a class='action-link' href='edit.php?id={$row['id']}'>Edit</a> |
            <a class='action-link' href='delete.php?id={$row['id']}' 
            onclick='return confirm(\"Delete this employee?\")'>Delete</a>
        </td>
        </tr>";
    }
}
?>

</table>

</body>
</html>
