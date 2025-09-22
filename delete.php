<?php 
include("conn.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $query = "DELETE FROM products WHERE id = $id";
    $run = mysqli_query($conn, $query);

    if ($run) {
        echo "<script>
            alert('Product and related orders deleted successfully');
            window.location.href = 'admin.php?section=products';
        </script>";
    } else {
        echo "<script>
            alert('Failed to delete. Please try again.');
            window.location.href = 'admin.php?section=products';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid ID');
        window.location.href = 'admin.php?section=products';
    </script>";
}
?>
