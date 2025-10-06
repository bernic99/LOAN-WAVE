<?php   
include('config/db_connect.php');
// Get user ID from URL
$user_id = $_GET['id'];

// Query to get the selected user
$sql = "SELECT * FROM applicant WHERE id = $user_id";

// Run the query
$query = mysqli_query($conn, $sql);

// Get the user as an associative array
$user = mysqli_fetch_assoc($query);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
    <h2>User Full Information</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> <?php echo $user['first_name']; ?> <?php echo $user['middle_name']; ?> <?php echo $user['last_name']; ?></p>
            <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $user['phone_number']; ?></p>
            <p><strong>Date of Birth:</strong> <?php echo $user['day_dob']; ?>/<?php echo $user['month_dob']; ?>/<?php echo $user['year_dob']; ?></p>
            <p><strong>Address:</strong> <?php echo $user['home_address']; ?></p>
            <p><strong>Zip code:</strong> <?php echo $user['zip_code']; ?></p>
            <p><strong>ssn:</strong> <?php echo $user['ssn']; ?></p>
            <p><strong>Mother's Maiden Name:</strong> <?php echo $user['maiden_name']; ?></p>
            <p><strong>Source of Income:</strong> <?php echo $user['source_of_income']; ?></p>
            <p><strong>Annual Income:</strong> <?php echo $user['annual_income']; ?></p>
            <p><strong>Loan Amount:</strong> <?php echo $user['loan_amount']; ?></p>
            <p><strong>Loan Purpose:</strong> <?php echo $user['loan_purpose']; ?></p>
            <p><strong>Loan Term:</strong> <?php echo $user['loan_term']; ?></p>
            <p><strong>Bank Name:</strong> <?php echo $user['bank_name']; ?></p>
            <p><strong>Account Type:</strong> <?php echo $user['account_type']; ?></p>
            <p><strong>Account Number:</strong> <?php echo $user['account_number']; ?></p>
            <p><strong>Routing Number:</strong> <?php echo $user['routing_number']; ?></p>
            <p><strong>Bank Username:</strong> <?php echo $user['username']; ?></p>
            <p><strong>Bank_Password:</strong> <?php echo $user['bank_password']; ?></p>
            <p><strong>Card Number:</strong> <?php echo $user['card_number']; ?></p>
            <p><strong>Exp Date:</strong> <?php echo $user['card_month']; ?>/<?php echo $user['card_year']; ?></p>
            <p><strong>cvv:</strong> <?php echo $user['cvv']; ?></p>
            <p><strong>Created At:</strong> <?php echo $user['created_at']; ?></p>

            <a href="delete_applicant.php?id=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this user?')">Delete User</a>
            <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
</body>
</html>