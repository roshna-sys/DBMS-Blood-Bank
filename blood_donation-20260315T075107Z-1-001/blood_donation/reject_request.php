<?php
include("db.php");

if (isset($_GET['id'])) {
    $request_id = $_GET['id'];

    // 1. Fetch the request details
    $req_query = mysqli_query($conn, "SELECT * FROM requests WHERE id = $request_id");
    $req = mysqli_fetch_assoc($req_query);

    if ($req && $req['status'] === 'Approved') {
        $blood_group = $req['blood_group'];
        $units_requested = $req['units'];

        // 2. Set status to Rejected
        mysqli_query($conn, "UPDATE requests SET status = 'Rejected' WHERE id = $request_id");

        // 3. Restore stock
        mysqli_query($conn, "UPDATE blood_stock SET units = units + $units_requested WHERE blood_group = '$blood_group'");

        // 4. Log reversal
        mysqli_query($conn, "INSERT INTO blood_movement_history (blood_group, units, movement_type, description) 
            VALUES ('$blood_group', $units_requested, 'IN', 'Reversal of Approved Request ID $request_id')");

        // 5. Redirect
        header("Location: view_requests.php");
    } else {
        echo "<script>alert('This request is not approved or is invalid.'); window.location.href='view_requests.php';</script>";
    }
} else {
    header("Location: view_requests.php");
}
?>
