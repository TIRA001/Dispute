<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'frontline_support') {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
$role = ucfirst(str_replace('_',' ',$_SESSION['role']));

$result = mysqli_query($conn,"SELECT * FROM disputes ORDER BY id ASC");

/* Stats */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes WHERE status='Pending'"))['c'];
$progress = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes WHERE status='In Progress'"))['c'];
$successful = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes WHERE status='Successful'"))['c'];
$failed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes WHERE status='Failed'"))['c'];
$closed = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM disputes WHERE status='Closed'"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Frontline Support</title>
    <link rel="stylesheet" href="frontline_support.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simplelightbox/2.12.1/simple-lightbox.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/simplelightbox/2.12.1/simple-lightbox.jquery.min.js"></script>
</head>
<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="welcome">
            Welcome, <?php echo htmlspecialchars($full_name); ?>
        </div>
        <div class="right-header">
            <span class="role"><?php echo $role; ?></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="card"><div class="card-title">Total</div><div class="card-value" id="total-count"><?php echo $total; ?></div></div>
        <div class="card"><div class="card-title">Pending</div><div class="card-value" id="pending-count"><?php echo $pending; ?></div></div>
        <div class="card"><div class="card-title">In Progress</div><div class="card-value" id="progress-count"><?php echo $progress; ?></div></div>
        <div class="card"><div class="card-title">Successful</div><div class="card-value" id="success-count"><?php echo $successful; ?></div></div>
        <div class="card"><div class="card-title">Failed</div><div class="card-value" id="failed-count"><?php echo $failed; ?></div></div>
        <div class="card"><div class="card-title">Closed</div><div class="card-value" id="closed-count"><?php echo $closed; ?></div></div>
    </div>

    <!-- FILTERS -->
    <div class="filters">
        <input type="text" id="search" placeholder="Search disputes...">
        <select id="statusFilter">
            <option value="">All Status</option>
            <option>Pending</option>
            <option>In Progress</option>
            <option>Successful</option>
            <option>Failed</option>
            <option>Closed</option>
        </select>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Transaction ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Screenshot</th>
                    <th>Status</th>
                    <th>Escalate To</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                <tr id="row-<?php echo $row['id']; ?>" <?php if($row['assigned_role']) echo 'class="escalated-row"'; ?>>
                    <td data-label="ID"><?php echo "DS-".str_pad($row['id'],5,"0",STR_PAD_LEFT); ?></td>
                    <td data-label="Transaction ID"><?php echo $row['transaction_id']; ?></td>
                    <td data-label="Name"><?php echo $row['customer_name']; ?></td>
                    <td data-label="Email"><?php echo $row['email']; ?></td>
                    <td data-label="Amount">₦<?php echo number_format($row['amount'],2); ?></td>
                    <td data-label="Type"><?php echo $row['dispute_type']; ?></td>
                    <td data-label="Screenshot">
                        <?php if($row['screenshot']){ ?>
                            <a href="uploads/<?php echo $row['screenshot']; ?>" class="screenshot-link">View</a>
                        <?php } else { echo "No file"; } ?>
                    </td>
                    <td data-label="Status">
                        <span class="status-badge"><?php echo $row['status']; ?></span>
                        <select class="status-dropdown">
                            <option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                            <option <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
                            <option <?php if($row['status']=="Successful") echo "selected"; ?>>Successful</option>
                            <option <?php if($row['status']=="Failed") echo "selected"; ?>>Failed</option>
                            <option <?php if($row['status']=="Closed") echo "selected"; ?>>Closed</option>
                        </select>

                    </td>
                    <td data-label="Escalate To">
                        <select class="escalate-dropdown">
                            <option value="">Select Role</option>
                            <option value="compliance_officer">Compliance Officer</option>
                            <option value="qa_reviewer">Operations Supervisor</option>
                            <option value="executive">Executive / Partner Liaison</option>
                        </select>
                    </td>
                    <td data-label="Action">
                        <button class="update-btn" data-id="<?php echo $row['id']; ?>">Update</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<div id="notify"></div>

<script>
$(document).ready(function(){
    new SimpleLightbox('.screenshot-link');

    $("#search").on("keyup", function(){
        var value = $(this).val().toLowerCase();
        $("tbody tr").filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });


    
    $(".update-btn").click(function(){
    var rowId = $(this).data("id");
    var row = $("#row-"+rowId);
    var statusVal = row.find(".status-dropdown").val();
    var escalateTo = row.find(".escalate-dropdown").val();
    var oldStatus = row.find(".status-badge").text();

    $.post("escalate_to.php", {
        id: rowId,
        status: statusVal,
        assigned_role: escalateTo
    }, function(response){
        $("#notify").text(response).fadeIn().delay(2500).fadeOut();

        // Update row badge
        row.find(".status-badge").text(statusVal);

        // Highlight if escalated
        if(escalateTo){
            row.addClass("escalated-row");
        }

        // ---- Update stats dynamically ----
        function dec(id){ var v = parseInt($(id).text()); if(v>0) $(id).text(v-1); }
        function inc(id){ var v = parseInt($(id).text()); $(id).text(v+1); }

        // Decrease old status count
        if(oldStatus=="Pending") dec("#pending-count");
        if(oldStatus=="In Progress") dec("#progress-count");
        if(oldStatus=="Successful") dec("#success-count");
        if(oldStatus=="Failed") dec("#failed-count");
        if(oldStatus=="Closed") dec("#closed-count");

        // Increase new status count
        if(statusVal=="Pending") inc("#pending-count");
        if(statusVal=="In Progress") inc("#progress-count");
        if(statusVal=="Successful") inc("#success-count");
        if(statusVal=="Failed") inc("#failed-count");
        if(statusVal=="Closed") inc("#closed-count");
    });
});
});
</script>
</body>
</html>