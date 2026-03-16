<?php
session_start();
include "config.php";

/* Protect page */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'frontline_support') {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];

/* Handle dispute actions */
if(isset($_POST['update_case'])){

    $id = $_POST['id'];
    $status = $_POST['status'];
    $classification = $_POST['classification'];
    $escalation = $_POST['escalation'];
    $note = $_POST['note'];

    $stmt = $conn->prepare("UPDATE disputes 
        SET status=?, dispute_type=?, escalation_level=?, frontline_note=? 
        WHERE id=?");

    $stmt->bind_param("ssssi", $status, $classification, $escalation, $note, $id);
    $stmt->execute();
}

/* Fetch disputes */
$query = "SELECT * FROM disputes ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

/* Stats */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM disputes"))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS pending FROM disputes WHERE status='Pending'"))['pending'];

$solved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS solved FROM disputes WHERE status='Solved'"))['solved'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Frontline Support Dashboard</title>
<link rel="stylesheet" href="frontline_support.css">

</head>

<body>

<div class="container">

<div class="dashboard-top">

<h2>Welcome, <?php echo htmlspecialchars($full_name); ?></h2>

<div>
<span class="role-text">Frontline Support</span>
<a href="logout.php" class="logout-btn">Logout</a>
</div>

</div>

<!-- Stats -->
<div class="stats-cards">

<div class="card">Total Disputes: <?php echo $total; ?></div>
<div class="card">Pending: <?php echo $pending; ?></div>
<div class="card">Solved: <?php echo $solved; ?></div>

</div>

<table>

<thead>

<tr>
<th>ID</th>
<th>Transaction</th>
<th>Customer</th>
<th>Email</th>
<th>Amount</th>
<th>Description</th>
<th>Status</th>
<th>Escalate</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>#DS<?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['transaction_id']); ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td>₦<?php echo number_format($row['amount'],2); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

<td><?php echo htmlspecialchars($row['status']); ?></td>

<td><?php echo $row['escalation_level'] ?? "-"; ?></td>

<td>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<!-- Classify dispute -->
<select name="classification">

<option value="system_issue">System Issue</option>
<option value="user_disagreement">User Disagreement</option>
<option value="refund_request">Refund Request</option>
<option value="unauthorized_transaction">Unauthorized Transaction</option>

</select>

<!-- Status -->
<select name="status">

<option value="Pending">Pending</option>
<option value="Solved">Solved</option>
<option value="Under Review">Under Review</option>

</select>

<!-- Escalation -->
<select name="escalation">

<option value="">No Escalation</option>
<option value="operations_supervisor">Operations Supervisor</option>
<option value="compliance_officer">Compliance Officer</option>
<option value="executive_partner_liason">Executive Partner Liaison</option>

</select>

<!-- Investigation note -->
<textarea name="note" placeholder="Frontline investigation notes"></textarea>

<button type="submit" name="update_case">Update</button>

</form>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</body>
</html>