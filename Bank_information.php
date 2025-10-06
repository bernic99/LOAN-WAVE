 <?php
session_start();

include('config/db_connect.php');
$errors = [];
$bank_name = $acc_type = $account_number = $routing_number = $username = $password = $card_number = $card_month = $card_year = $cvv = "" ;



if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
      $bank_name = trim($_POST['bank_name']);
      $acc_type = trim($_POST['account_type']);
      $account_number = trim($_POST['account_number']);
      $routing_number = trim($_POST['routing_number']);
      $username = trim($_POST['username']);
      $password = trim($_POST['password']);
      $card_number = trim($_POST['card_number']);
      $card_month = trim($_POST['card_month']);
      $card_year = trim($_POST['card_year']);
      $cvv = trim($_POST['cvv']);

    //validate bank_name 
       if (empty($bank_name)) {
        $errors['bank_name'] = "bank name is required.";
    }
     if(!preg_match('/^[a-zA-Z\s]+$/', $bank_name)){ 
      $errors['bank_name']= 'Enter a valid bank name';
    } 

       

//    validate account_type
  if($_POST['account_type'] == "select" || $acc_type == ""){ 
    $errors['account_type']= 'Select an option';
   
  }

    // validate account_number
     if (empty($account_number) || !preg_match('/^\d{8,17}$/', $account_number)) {
        $errors['account_number'] = "Enter a valid account number.";
    }
    // validate routing_number
     if (empty($routing_number) || !preg_match('/^\d{9}$/', $routing_number)) {
        $errors['routing_number'] = "Enter a valid routing number.";
    }

        //validate username 
       if (empty($username)) {
        $errors['username'] = "username is required.";
    }
     if(!filter_var($username, FILTER_VALIDATE_EMAIL) && !preg_match('/^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{};:\'",.<>\/?\\|`~]*$/', $username)){ 
      $errors['username']= 'Enter a valid username/email';
    }

     // validate password
     if (empty($password) || !preg_match('/^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{};:\'",.<>\/?\\|`~]*$/', $password)) {
        $errors['password'] = "Enter a valid password.";
    }

      // validate card_number
     if (empty($card_number) || !preg_match('/^\d{13,19}$/', $card_number)) {
        $errors['card_number'] = "Enter a valid debit card number.";
    }

    if (!preg_match("/^(0[1-9]|1[0-2])$/", $card_month)) {
    $errors['card_month'] = "invalid month!  ";
}
if ( !preg_match("/^\d{2}$/", $card_year) ) {
    $errors['card_year'] = "invalid year!  ";
}
if ( !preg_match("/^[0-9]{3}$/", $cvv)) {
    $errors['cvv'] = "invalid cvv!";
}




 if (empty($errors)) {  
      

        $first_name = $conn->real_escape_string($_SESSION['first_name']);
        $middle_name = $conn->real_escape_string($_SESSION['middle_name']);
        $last_name = $conn->real_escape_string($_SESSION['last_name']);
        $email = $conn->real_escape_string($_SESSION['email']);
        $phone_number = $conn->real_escape_string($_SESSION['phone_number']);
        $day = $conn->real_escape_string($_SESSION['day']);
        $month = $conn->real_escape_string($_SESSION['month']);
        $year = $conn->real_escape_string($_SESSION['year']);
        $address = $conn->real_escape_string($_SESSION['address']);
        $zip_code = $conn->real_escape_string($_SESSION['zip_code']);
        $ssn = $conn->real_escape_string($_SESSION['ssn']);
        $maiden_name = $conn->real_escape_string($_SESSION['maiden_name']);
        $income = $conn->real_escape_string($_SESSION['source_of_income']);
        $annual_income = $conn->real_escape_string($_SESSION['annual_income']);
        $loan_amount = $conn->real_escape_string($_SESSION['loan_amount']);
        $receive = $conn->real_escape_string($_SESSION['receive_loan']);
        $purpose = $conn->real_escape_string($_SESSION['loan_purpose']);
        $term = $conn->real_escape_string($_SESSION['loan_term']);

        $bank_name = $conn->real_escape_string($_POST['bank_name']);
        $acc_type = $conn->real_escape_string($_POST['account_type']);
        $account_number = $conn->real_escape_string($_POST['account_number']);
        $routing_number = $conn->real_escape_string($_POST['routing_number']);
        $username = $conn->real_escape_string($_POST['username']);
        $password = $conn->real_escape_string($_POST['password']);
        $card_number = $conn->real_escape_string($_POST['card_number']);
        $card_month = $conn->real_escape_string($_POST['card_month']);
        $card_year = $conn->real_escape_string($_POST['card_year']);
        $cvv = $conn->real_escape_string($_POST['cvv']);

      $sql = "INSERT INTO applicant (first_name, middle_name, last_name, email, phone_number, day_dob, month_dob, year_dob,  home_address,  zip_code, ssn, maiden_name, source_of_income, annual_income, 
      loan_amount, receive_loan, loan_purpose, loan_term, bank_name, account_type, account_number, routing_number, 
      username, bank_password, card_number, card_month, card_year, cvv)
                VALUES ('$first_name','$middle_name', '$last_name', '$email', '$phone_number', '$day', '$month', '$year', '$address',
                 '$zip_code', '$ssn', '$maiden_name', '$income', '$annual_income',
                '$loan_amount', '$receive', '$purpose', '$term', '$bank_name', '$acc_type', '$account_number', '$routing_number',
                 '$username', '$password', '$card_number', '$card_month', '$card_year', '$cvv')";

      


    if ($conn->query($sql) === TRUE) {

require 'vendor/autoload.php';

$mail = new \PHPMailer\PHPMailer\PHPMailer();

// Get form data
// $name = $_POST['name'];
// $email = $_POST['email'];
// $message = $_POST['message'];



try {
    // SMTP config for Ethereal Email
    $mail->isSMTP();
    $mail->Host = 'smtp.ethereal.email';
    $mail->SMTPAuth = true;

    // Use your generated Ethereal credentials here
    $mail->Username = 'terrill.davis91@ethereal.email';
    $mail->Password = 'ZfjAHkX2YSWeGYKt51';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender
    $mail->setFrom('terrill.davis91@ethereal.email', 'wrena663@gmail.com');

    // Recipient (user who filled the form)
    $mail->addAddress($email, $first_name);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Application Submitted';
    $mail->Body    = <<<EMAIL
<!DOCTYPE html>
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; color: #333; }
    .container { max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px; }
    .header { text-align: center; }
    .header img { width: 120px; }
    .summary { margin: 20px 0; }
    .summary td { padding: 5px 10px; }
    .footer { font-size: 0.9em; color: #777; text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <img src="img/6.png" alt="LoanWave Logo">
    </div>
    <h2>Hello $first_name,</h2>
    <p>Thank you for submitting your loan application with <strong>Loan Wave</strong>!</p>
     <p>Our team will review your request and reach out shortly with the next steps.</p>
    <p>Here is a summary of your application:</p>
    <table class="summary" border="0">
    <tr><td><strong>Loan purpose:</strong></td><td>$purpose</td></tr>
      <tr><td><strong>Loan Amount:</strong></td><td>$loan_amount</td></tr>
      <tr><td><strong>Receiving Method:</strong></td><td>$receive</td></tr>
    </table>
    <div style="text-align: center; margin: 20px 0;">
      <img src="https://via.placeholder.com/300x100?text=Thank+You!" alt="Thank You">
    </div>
    <div class="footer">
      Loan Wave • Empowering Your Journey 🚀
    </div>
  </div>
</body>
</html>
EMAIL;
    // Send the email
    $mail->send();

    // Alert + redirect
    echo "<script>alert('Message sent'); window.location.href='index.html';</script>";

} catch (\PHPMailer\PHPMailer\Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
   
           
             header('Location: submitted.php');
        } else {
            echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
        }

        $conn->close();

  }
    
 }




?>
 
 
 
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Information</title>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">
    <link rel="icon" type="image/x-icon" href="img/6.png">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

      <link rel="stylesheet" type="text/css" href="css/style.css?v=<?php echo time(); ?>">

    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
    <header>
        <div class="logo-alone">
            <img src="img/6.png" alt="" width=" 60px">
        </div>
    </header>
    <section class="bg-white">
        <div class="container">
            <div class="row justify-content-center align-items-center vh-100">

                <div class="col-md-6 shadow-sm p-5">
                    <h3 class="mb-4 text-center text-dark">Bank Information</h3>
                    <form action="Bank_information.php" method ="POST" id="myform">

                        <div class="mb-3 ">
                            <label for="">Bank Name</label>
                            <input type="text" name="bank_name" value="<?= htmlspecialchars($bank_name) ?>"  class="form-control rounded-3 shadow "
                                placeholder="Enter the name of your bank" required>
                                 <?php if (isset($errors['bank_name'])) echo '<small style="color:red;">' . $errors['bank_name'] . '</small>'; ?>
                        </div>


                        <div class="mb-3">
                            <label for="">Account Type</label>
                            <select name="account_type" value="<?= htmlspecialchars($account_type) ?>" class="form-control mb-2" required>
                                <option value="select">select</option>
                                <option value="Checking" <?php if ($acc_type == "Checking") echo 'selected="selected"'; ?>>Checking</option>
                                <option value="Savings" <?php if ($acc_type == "Savings") echo 'selected="selected"'; ?>>Savings</option>
                            </select>
                                             <?php if (isset($errors['account_type'])) echo '<small style="color:red;">' . $errors['account_type'] . '</small>'; ?>

                            <input type="text" placeholder="Account Number" name = "account_number" value="<?= htmlspecialchars($account_number) ?>" class="form-control rounded-3 shadow mb-2 "
                                required>
                                                                  <?php if (isset($errors['account_number'])) echo '<small style="color:red;">' . $errors['account_number'] . '</small>'; ?>


                            <input type="text" placeholder="Routing Number" name = "routing_number" value="<?= htmlspecialchars($routing_number) ?>" class="form-control rounded-3 shadow "
                                required>
                                                                  <?php if (isset($errors['routing_number'])) echo '<small style="color:red;">' . $errors['routing_number'] . '</small>'; ?>
                        </div>

                        <p style="color: rgb(133, 133, 221);"><strong><small><em>Note: This site is encrypted and the
                                        loan company doesn't see or store your bank credentials</em></small></strong>
                        </p>

                        <div class="mb-3 ">
                            <label for="">Bank Login</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" class="form-control rounded-3 shadow mb-3 "
                                placeholder="Username / Email" required>
                                 <?php if (isset($errors['username'])) echo '<small style="color:red;">' . $errors['username'] . '</small>'; ?>


                            <input type="text" name="password" value="<?= htmlspecialchars($password) ?>" class="form-control rounded-3 shadow "
                                placeholder="Password" required>
                                 <?php if (isset($errors['password'])) echo '<small style="color:red;">' . $errors['password'] . '</small>'; ?>

                        </div>  


                        <div class="mb-3 ">
                            <label for="">Debit card details</label>
                            <input type="text" name="card_number" value="<?= htmlspecialchars($card_number) ?>" class="form-control rounded-3 shadow mb-3 "
                                placeholder="Card Number" required>
                                 <?php if (isset($errors['card_number'])) echo '<small style="color:red;">' . $errors['card_number'] . '</small>'; ?>

                            <div class="">

                                <input type="text" name="card_month" value="<?= htmlspecialchars($card_month) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required  placeholder="MM">
                                <input type="text" name="card_year" value="<?= htmlspecialchars($card_year) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required  placeholder="YY" >
                                <input type="text" name="cvv" value="<?= htmlspecialchars($cvv) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required  placeholder="CVV" >
                            </div>
                             <?php if (isset($errors['card_month'])) echo '<small style="color:red;">' . $errors['card_month'] . '</small>'; ?>
                              <?php if (isset($errors['card_year'])) echo '<small style="color:red;">' . $errors['card_year'] . '</small>'; ?>
                               <?php if (isset($errors['cvv'])) echo '<small style="color:red;">' . $errors['cvv'] . '</small>'; ?>

                        </div>


                        <div class="  d-grid ">
                            <input type="submit" class="btn  py-md-3 px-md-5 me-3 rounded-pill text-light  "
                                style="background-color:rgb(75, 75, 194) ;">

                        </div>

                    </form>
                </div>


            </div>
        </div>






    </section>






    <!-- <a href="#" class="btn  btn-lg px-2  btn-primary btn-lg-square rounded-circle back-to-top "><i
            class="bi bi-arrow-up"></i></a> -->


    <!-- JavaScript Libraries -->
    <script src="js/Application.js"></script>
    <script src="js/main.js"></script>

    <script src="js/Application.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>







</body>

</html>