<?php
include("conn.php");

// Check if ID exists and is valid
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Prepare the delete statement to prevent SQL injection
    $query = "DELETE FROM orders WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if($stmt) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        // Execute the statement
        $run = mysqli_stmt_execute($stmt);
        
        if($run) {
            // Success - redirect with success message
            header("Location: order.php?delete_success=1");
            exit();
        } else {
            // Error - redirect with error message
            header("Location: order.php?delete_error=1");
            exit();
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        // Statement preparation failed
        header("Location: order.php?delete_error=1");
        exit();
    }
} else {
    // Invalid ID
    header("Location: order.php?invalid_id=1");
    exit();
}

// Close connection
mysqli_close($conn);