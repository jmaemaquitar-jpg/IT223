<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "MAQUITAR_DB";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$conn->select_db($dbname);

$create_table = "CREATE TABLE IF NOT EXISTS usertbl (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    gender VARCHAR(10) NOT NULL
)";


$check_data = $conn->query("SELECT COUNT(*) as count FROM usertbl");
$result = $check_data->fetch_assoc();

if ($result['count'] == 0) {
    $dummy_data = [
        ["Ali Khan", "ali@gmail.com", "pass123", "03001234567", "Male"],
        ["Fatima Ahmed", "fatima@gmail.com", "pass456", "03009876543", "Female"],
        ["Hassan Ali", "hassan@gmail.com", "pass789", "03005555555", "Male"],
        ["Amina Hassan", "amina@gmail.com", "pass000", "03003333333", "Female"],
        ["Muhammad Usman", "usman@gmail.com", "pass111", "03007777777", "Male"]
    ];
    
    foreach ($dummy_data as $data) {
        $insert = "INSERT INTO usertbl (name, email, password, contact, gender) 
                   VALUES ('" . $conn->real_escape_string($data[0]) . "', 
                           '" . $conn->real_escape_string($data[1]) . "', 
                           '" . $conn->real_escape_string($data[2]) . "', 
                           '" . $conn->real_escape_string($data[3]) . "', 
                           '" . $conn->real_escape_string($data[4]) . "')";
        
        if ($conn->query($insert) !== TRUE) {
            echo "Error inserting data: " . $conn->error . "<br>";
        }
    }
    echo "Dummy data inserted successfully!<br><br>";
}

echo "<h1>Database: " . $dbname . "</h1>";
echo "<h2>Table: usertbl</h2>";

$sql = "SELECT * FROM usertbl";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse;'>";
    echo "<tr style='background-color: #4CAF50; color: white;'>";
    echo "<th>ID</th>";
    echo "<th>Name</th>";
    echo "<th>Email</th>";
    echo "<th>Password</th>";
    echo "<th>Contact</th>";
    echo "<th>Gender</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['password'] . "</td>";
        echo "<td>" . $row['contact'] . "</td>";
        echo "<td>" . $row['gender'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>
