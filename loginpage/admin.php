<?php
// Set up database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare SQL statement to fetch data from database
$sql = "SELECT f_name, email, ph_no, mk_type, appointment_date, slot FROM hms_appointments";
$result = mysqli_query($conn, $sql);

// Check if any rows were returned
if (mysqli_num_rows($result) > 0) {
    // Output data in an HTML table
    echo "<table>";
    echo "<tr><th>f_name</th><th>email</th><th>ph_no</th><th>mk_type</th><th>appointment_date</th><th>slot</th></tr>";

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["f_name"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["ph_no"] . "</td>";
        echo "<td>" . $row["mk_type"] . "</td>";
        echo "<td>" . $row["appointment_date"] . "</td>";
        echo "<td>" . $row["slot"] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No records found.";
}

// Close database connection
mysqli_close($conn);
?>