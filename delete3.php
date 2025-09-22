<?php
include("conn.php");

// Check if ID exists and is valid
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Prepare the delete statement to prevent SQL injection
    $query = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if($stmt) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        // Execute the statement
        $run = mysqli_stmt_execute($stmt);
        
        if($run) {
            // Success - redirect with success message
            header("Location: index.php?section=users");
            exit();
        } else {
            // Error - redirect with error message
            header("Location: index.php?section=users");
            exit();
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        // Statement preparation failed
        header("Location: index.php?section=users");
        exit();
    }
} else {
    // Invalid ID
    header("Location: index.php?section=users");
    exit();
}

// Close connection
mysqli_close($conn);