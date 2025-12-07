<?php
require_once 'db.php';

function submitRSVP($name, $guests, $details, $tableNumber) {
    $conn = connectToDatabase();
    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO rsvps (name, guests, details, table_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $name, $guests, $details, $tableNumber);
    
    // Execute the statement
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
    
    // Close the statement and connection
    $stmt->close();
    $conn->close();
}

function validateRSVPInput($name, $guests, $details, $tableNumber) {
    if (empty($name) || empty($guests) || empty($tableNumber)) {
        return false;
    }
    
    if (!is_numeric($guests) || $guests < 1 || $guests > 4) {
        return false;
    }
    
    return true;
}
?>