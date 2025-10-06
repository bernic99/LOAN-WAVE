<?php
session_start();


$errors = [];

$income = $annual_income = $loan_amount = $purpose = $receive = $term =   "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $income = trim($_POST['source_of_income']);
    $annual_income = trim($_POST['annual_income']);
    $loan_amount = trim($_POST['loan_amount']);
    $purpose = trim($_POST['loan_purpose']);
    $receive = trim($_POST['receive_loan']);
    $term = trim($_POST['loan_term']);
   
    
//validate source_of_income

   
  if($_POST['source_of_income'] == "select" || $income == ""){ 
    $errors['source_of_income']= 'Select a source of income';
   
  }

   //validate annual_income
     if (empty($annual_income) || !preg_match('/^\$\d{1,3}(,\d{3})*(\.\d{1,2})?$|^\$\d+(\.\d{1,2})?$/', $annual_income)) {
        $errors['annual_income'] = "Enter an amount.";
    }
   //validate loan_amount
     if (empty($loan_amount) || !preg_match('/^\$\d{1,3}(,\d{3})*(\.\d{1,2})?$|^\$\d+(\.\d{1,2})?$/', $loan_amount)) {
        $errors['loan_amount'] = "Enter an amount.";
    }

    //validate loan_purpose

   
  if($_POST['loan_purpose'] == "select" || $purpose == ""){ 
    $errors['loan_purpose']= 'Select an option';
   
  }
    //validate receive_loan

   
  if($_POST['receive_loan'] == "select" || $receive == ""){ 
    $errors['receive_loan']= 'Select an option';
   
  }
    //validate loan_term

  if($_POST['loan_term'] == "select" || $term == ""){ 
    $errors['loan_term']= 'Select an option';
   
  }
 

 



    if (empty($errors)) {
        $_SESSION['source_of_income'] = $income;
        $_SESSION['annual_income'] = $annual_income;
        $_SESSION['loan_amount'] = $loan_amount;
        $_SESSION['loan_purpose'] = $purpose;
        $_SESSION['receive_loan'] = $receive;
        $_SESSION['loan_term'] = $term;
       
       
       
        header('Location: Bank_information.php');
        exit;
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Details</title>
    <link rel="icon" type="image/x-icon" href="img/6.png">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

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
                    <h3 class="mb-4 text-center text-dark">Loan Details</h3>
                    <form action="Loan_details.php" method = "POST" id="myform">
                        <div class="mb-3 ">
                            <label for="">Primary Source of Income</label>
                            <select id="income" name="source_of_income" value="<?= htmlspecialchars($source_of_income) ?>" class="form-control ">
                                <option value="select">select</option>
                                <option value="Employed" <?php if ($income == "Employed") echo 'selected="selected"'; ?>>Employed</option>
                                <option value="Self-Employed" <?php if ($income == "Self-Employed") echo 'selected="selected"'; ?>>Self-Employed</option>
                                <option value="Retirement/Others" <?php if ($income == "Retirement/Others") echo 'selected="selected"'; ?>>Retirement/Others</option>

                            </select>
                             <?php if (isset($errors['source_of_income'])) echo '<small style="color:red;">' . $errors['source_of_income'] . '</small>'; ?>


                        </div>
                        <div class="mb-3 ">
                            <label for="">Annual Income</label>
                            <input type="text" id="Amount" name="annual_income" value="<?= htmlspecialchars($annual_income) ?>" class="form-control rounded-3 shadow "
                                placeholder="e.g $10,000" required>
                                 <?php if (isset($errors['annual_income'])) echo '<small style="color:red;">' . $errors['annual_income'] . '</small>'; ?>
                        </div>


                        <div class="mb-3">
                            <label for="">Purpose of Loan</label>
                            <select id="Purpose" name="loan_purpose" value="<?= htmlspecialchars($loan_purpose) ?>" required class="form-control">
                                <option value="select">select</option>
                                <option value="Personal" <?php if ($purpose == "personal") echo 'selected="selected"'; ?>>Personal</option>
                                <option value="Business" <?php if ($purpose == "Business") echo 'selected="selected"'; ?>>Business</option>
                                <option value="Auto/Car" <?php if ($purpose == "Auto/car") echo 'selected="selected"'; ?>>Auto/Car</option>
                                <option value="Debt Consolidation" <?php if ($purpose == "Debt Consolidation") echo 'selected="selected"'; ?>>Debt Consolidation</option>
                                <option value="Home Improvements" <?php if ($purpose == "Home Improvements") echo 'selected="selected"'; ?>>Home Improvements</option>
                            </select>
                             <?php if (isset($errors['loan_purpose'])) echo '<small style="color:red;">' . $errors['loan_purpose'] . '</small>'; ?>
                        </div>

                        <div class="mb-3 ">
                            <label for="">Loan Amount</label>
                            <input type="text" id="loanAmount" name="loan_amount" value="<?= htmlspecialchars($loan_amount) ?>"  class="form-control rounded-3 shadow "
                                placeholder="How much do you want?" required>
                                                                 <?php if (isset($errors['loan_amount'])) echo '<small style="color:red;">' . $errors['loan_amount'] . '</small>'; ?>
                        </div>


                        <div class="mb-3 ">
                            <label for="">How Would You Prefer to Receive Your Loan</label>
                            <select name="receive_loan" value="<?= htmlspecialchars($receive_loan) ?>" required class="form-control">
                                <option value="select">select</option>
                                <option value="Check" <?php if ($receive == "Check") echo 'selected="selected"'; ?>>Check</option>
                                <option value="Mobile Deposit" <?php if ($receive == "Mobile Deposit") echo 'selected="selected"'; ?>>Mobile Deposit</option>
                                <option value="ACH Transfer" <?php if ($receive == "ACH Transfer") echo 'selected="selected"'; ?>>ACH Transfer</option>

                            </select>
                             <?php if (isset($errors['receive_loan'])) echo '<small style="color:red;">' . $errors['receive_loan'] . '</small>'; ?>
                        </div>


                        <div class="mb-3 ">
                            <label for="">Preferred Loan Term</label>
                            <select id="Loan-Term" name="loan_term"  value="<?= htmlspecialchars($loan_term) ?>" required class="form-control">
                                <option value="select">select</option>
                                <option value="12 Months" <?php if ($term == "12 Months") echo 'selected="selected"'; ?>>12 Months</option>
                                <option value="24 Months" <?php if ($term == "24 Months") echo 'selected="selected"'; ?>>24 Months</option>
                            </select>
                             <?php if (isset($errors['loan_term'])) echo '<small style="color:red;">' . $errors['loan_term'] . '</small>'; ?>
                        </div>



                    





                        <div class="  d-grid ">
                            <label for=""></label>
                            <input type="submit" value="Next"
                                class="btn  py-md-3 px-md-5 me-3 rounded-pill text-light  "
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
    








<!--  
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script> -->







</body>

</html>