<?php
include("db.php");

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    // 1. Fetch the request details
    $req_query = mysqli_query($conn, "SELECT * FROM requests WHERE id = $request_id");
    $req = mysqli_fetch_assoc($req_query);

    $blood_group = $req['blood_group'];
    $units_requested = $req['units'];

    // 2. Check if stock is enough
    $stock_query = mysqli_query($conn, "SELECT units FROM blood_stock WHERE blood_group = '$blood_group'");
    $stock = mysqli_fetch_assoc($stock_query);

    if ($stock['units'] >= $units_requested) {
        // 3. Approve the request
        mysqli_query($conn, "UPDATE requests SET status = 'Approved' WHERE id = $request_id");

        // 4. Decrease stock
        mysqli_query($conn, "UPDATE blood_stock SET units = units - $units_requested WHERE blood_group = '$blood_group'");

        // 5. Log blood movement history (optional)
        mysqli_query($conn, "INSERT INTO blood_movement_history (blood_group, units, movement_type, description) 
            VALUES ('$blood_group', $units_requested, 'OUT', 'Issued for Request ID $request_id')");

        // Redirect back
        header("Location: view_requests.php");
    } else {
        echo "<script>alert('Not enough stock available for $blood_group. Please restock.'); window.location.href='view_requests.php';</script>";
    }
} else {
    header("Location: view_requests.php");
}
?>