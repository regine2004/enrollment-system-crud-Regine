<select name="program_id" id="programSelect" required>
    <option value="">Select Program</option>
    <?php
    // Connect to the database
    $conn = new mysqli("localhost", "username", "password", "database_name");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch programs
    $sql = "SELECT program_id, program_name FROM program_tbl";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['program_id'] . "'>" . $row['program_name'] . "</option>";
        }
    }

    $conn->close();
    ?>
</select>
