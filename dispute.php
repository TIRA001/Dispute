<?php
include "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name  = trim($_POST['customer_name']);
    $email          = trim($_POST['email']);
    $phone          = trim($_POST['phone']);
    $transaction_id = trim($_POST['transaction_id']);
    $amount         = trim($_POST['amount']);
    $dispute_type   = trim($_POST['dispute_type']);
    $description    = trim($_POST['description']);

    $screenshot_name = NULL;

    /* ---------------- Duplicate Check ---------------- */

    $check = $conn->prepare("SELECT id FROM disputes 
        WHERE customer_name=? AND email=? AND phone=? 
        AND transaction_id=? AND amount=? AND dispute_type=?");

    $check->bind_param(
        "ssssss",
        $customer_name,
        $email,
        $phone,
        $transaction_id,
        $amount,
        $dispute_type
    );

    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {

        $message = "⚠️ This dispute has already been submitted.";

    } else {

        /* ---------------- File Upload ---------------- */

        if (!empty($_FILES['screenshot']['name'])) {

            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_tmp  = $_FILES['screenshot']['tmp_name'];
            $file_size = $_FILES['screenshot']['size'];
            $file_ext  = strtolower(pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION));

            $allowed_types = ['jpg','jpeg','png'];

            if (in_array($file_ext,$allowed_types) && $file_size <= 5000000) {

                $screenshot_name = time() . "_" . rand(1000,9999) . "." . $file_ext;

                move_uploaded_file($file_tmp, $upload_dir . $screenshot_name);

            } else {

                $message = "❌ Invalid file. Only JPG, JPEG, PNG allowed (Max 5MB).";

            }
        }

        /* ---------------- Insert Dispute ---------------- */

        if (empty($message)) {

            $stmt = $conn->prepare("INSERT INTO disputes 
                (customer_name,email,phone,transaction_id,amount,dispute_type,description,screenshot)
                VALUES (?,?,?,?,?,?,?,?)");

            $stmt->bind_param(
                "ssssssss",
                $customer_name,
                $email,
                $phone,
                $transaction_id,
                $amount,
                $dispute_type,
                $description,
                $screenshot_name
            );

            if ($stmt->execute()) {

                $message = "✅ Dispute submitted successfully!";

            } else {

                $message = "❌ Error: " . $stmt->error;

            }

            $stmt->close();
        }
    }

    $check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dispute Form</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="dispute.css">

</head>

<body>

<div class="form-container">

<div class="logo">
<h2>Paytogeda Dispute</h2>
</div>

<?php if(!empty($message)): ?>

<div class="<?php echo strpos($message,'successfully') !== false ? 'success':'error'; ?>">

<?php echo $message; ?>

</div>

<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="customer_name" placeholder="Enter your full name" required>
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email" placeholder="Enter your email" required>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone" placeholder="Enter your phone number" required>
</div>

<div class="form-group">
<label>Transaction Reference</label>
<input type="text" name="transaction_id" placeholder="Enter transaction reference" required>
</div>

<div class="form-group">
<label>Amount (₦)</label>
<input type="number" step="0.01" name="amount" placeholder="Enter amount" required>
</div>

<div class="form-group">
<label>Dispute Type</label>

<select name="dispute_type" required>

<option value="">Select Dispute Type</option>

<option>Unauthorized Transaction</option>
<option>Failed Transaction</option>
<option>Wrong Debit</option>
<option>Duplicate Charge</option>
<option>Wrong Account</option>
<option>ATM/POS Issues</option>
<option>Reversal/Refund Delays</option>
<option>Fraud/Identity Theft</option>
<option>Hidden Charges</option>
<option>Account Access Issues</option>
<option>Others/Miscellaneous</option>

</select>

</div>

<div class="form-group">
<label>Upload Screenshot (Optional)</label>
<input type="file" name="screenshot" accept="image/*">
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" placeholder="Describe your issue..." required></textarea>
</div>

<button type="submit" class="btn">Submit Dispute</button>

</form>

</div>

</body>
</html>