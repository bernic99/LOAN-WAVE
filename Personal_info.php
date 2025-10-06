<?php
session_start();

$errors = [];

$first_name = $middle_name =  $last_name = $email = $phone_number = $day = $month = $year = $address = $zip_code = $ssn = $maiden_name =  "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $day = trim($_POST['day']);
    $month = trim($_POST['month']);
    $year = trim($_POST['year']);
    $address = trim($_POST['address']);
    $zip_code = trim($_POST['zip_code']);
    $ssn = trim($_POST['ssn']);
    $maiden_name = trim($_POST['maiden_name']);
   
//validate first_name

    if (empty($first_name)) {
        $errors['first_name'] = "First name is required.";
    }
     if(!preg_match('/^[a-zA-Z\s]+$/', $first_name)){ 
      $errors['first_name']= 'Enter a valid name';
    }

    //validate middle name 
    if (empty($middle_name)) {
        $errors['middle_name'] = "middle name is required.";
    }
     if(!preg_match('/^[a-zA-Z\s]+$/', $middle_name)){ 
      $errors['middle_name']= 'Enter a valid name';
    }
//validate last_name
    if (empty($last_name)) {
        $errors['last_name'] = "Last name is required.";
    }

     if(!preg_match('/^[a-zA-Z\s]+$/', $last_name)){ 
      $errors['last_name']= 'Enter a valid name';
    }

    //validate email
     if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email.";
    }
    //validate phone_number
     if (empty($phone_number) || !preg_match("/^(\+?\d{1,3})?[\s\-\.]?\(?\d{3}\)?[\s\-\.]?\d{3}[\s\-\.]?\d{4}$/", $phone_number)) {
        $errors['phone_number'] = "Enter a valid phone number.";
    }
    // validate date of brth
$dayPattern = '/^(0[1-9]|[12][0-9]|3[01])$/';         
$monthPattern = '/^(0[1-9]|1[0-2])$/';                
$yearPattern = '/^(19[0-9]{2}|20[0-2][0-9]|202[0-4])$/'; 
if (!preg_match($dayPattern, $day)) {
    $errors['day'] = "invalid day!";
}
if ( !preg_match($monthPattern, $month) ) {
    $errors['month'] = "invalid month!";
}
if ( !preg_match($yearPattern, $year)) {
    $errors['year'] = "invalid year!";
}

// validate address
  if (empty($address) || !preg_match("/^[0-9]+\s+([a-zA-Z0-9\s\.,'-]+)$/", $address)) {
        $errors['address'] = "invalid address.";
    }
  if (empty($zip_code) || !preg_match("/^\d{5}$/", $zip_code)) {
        $errors['zip_code'] = "Enter a valid zip-code";
    }


    // validate ssn
     if (empty($ssn) || !preg_match("/^\d{9}$/", $ssn)) {
        $errors['ssn'] = "Enter a valid social security number.";
    }

    // validate maiden_name
       if (empty($maiden_name) || !preg_match('/^[a-zA-Z\s]+$/', $maiden_name)) {
        $errors['maiden_name'] = "Enter a valid name.";
    }

  





    if (empty($errors)) {
        $_SESSION['first_name'] = $first_name;
        $_SESSION['middle_name'] = $middle_name;
        $_SESSION['last_name'] = $last_name;
        $_SESSION['email'] = $email;
        $_SESSION['phone_number'] = $phone_number;
        $_SESSION['day'] = $day;
        $_SESSION['month'] = $month;
        $_SESSION['year'] = $year;
        $_SESSION['address'] = $address;
        $_SESSION['zip_code'] = $zip_code;
        $_SESSION['ssn'] = $ssn;
        $_SESSION['maiden_name'] = $maiden_name;
     

        header('Location: Loan_details.php');
        exit;
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information</title>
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
                    <h3 class="mb-4 text-center text-dark">Personal Information</h3>
                    <form action="Personal_info.php" method="POST" id="myform">
                        <div class="mb-3 ">
                            <label for="">First Name</label>
                            <input type="text" name="first_name" value="<?= htmlspecialchars($first_name) ?>" class="form-control rounded-3 shadow " placeholder=""
                                >
                                  <?php if (isset($errors['first_name'])) echo '<small style="color:red;">' . $errors['first_name'] . '</small>'; ?>


                        </div>
                        <div class="mb-3 ">
                            <label for="">Middle Name</label>
                            <input type="text" name="middle_name" value="<?= htmlspecialchars($middle_name) ?>" class="form-control rounded-3 shadow " placeholder=""
                                >
                                  <?php if (isset($errors['middle_name'])) echo '<small style="color:red;">' . $errors['middle_name'] . '</small>'; ?>


                        </div>
                        <div class="mb-3 ">
                            <label for="">Last Name</label>
                            <input type="text" name="last_name"  value="<?= htmlspecialchars($last_name) ?>" class="form-control rounded-3 shadow " placeholder=""
                                >
                                  <?php if (isset($errors['last_name'])) echo '<small style="color:red;">' . $errors['last_name'] . '</small>'; ?>
                        </div>


                        <div class="mb-3">
                            <label for="">Date of Birth</label>
                            <div class="">
                                <input type="text" name="day" value="<?= htmlspecialchars($day) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required value=""  placeholder="DD" >
                                <input type="text" name="month" value="<?= htmlspecialchars($month) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required value=""  placeholder="MM"  >  
                                <input type="text" name="year" value="<?= htmlspecialchars($year) ?>" class="form-control-sm w-25 border-0  rounded-3 shadow "
                                    required value=""  placeholder="YYYY" >
                            </div>
                                                              <?php if (isset($errors['day'])) echo '<small style="color:red;">' . $errors['day'] . '</small>'; ?>
                                                              <?php if (isset($errors['month'])) echo '<small style="color:red;">' . $errors['month'] . '</small>'; ?>
                                                              <?php if (isset($errors['year'])) echo '<small style="color:red;">' . $errors['year'] . '</small>'; ?>
                        </div> 

                        <div class="mb-3 ">
                            <label for="">Phone number</label>
                            <input type="text" name="phone_number" value="<?= htmlspecialchars($phone_number) ?>"  class="form-control rounded-3 shadow "
                                placeholder="+1234567890" >
                                 <?php if (isset($errors['phone_number'])) echo '<small style="color:red;">' . $errors['phone_number'] . '</small>'; ?>
                        </div>


                        <div class="mb-3 ">
                            <label for="">Email</label>
                            <input type="text" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control rounded-3 shadow " placeholder="Email"
                                >
                                <?php if (isset($errors['email'])) echo '<small style="color:red;">' . $errors['email'] . '</small>'; ?>
                        </div>


                        <div class="mb-3 ">
                            <label for="">Address</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($address) ?>" class="form-control rounded-3 shadow "
                                placeholder="Enter your full address" required>
                                <?php if (isset($errors['address'])) echo '<small style="color:red;">' . $errors['address'] . '</small>'; ?>
                        </div>

                        <div class="mb-3 ">

                            <input type="text" name="zip_code" value="<?= htmlspecialchars($zip_code) ?>" class="form-control rounded-3 shadow "
                                placeholder="zip-code" required>
                                                                <?php if (isset($errors['zip_code'])) echo '<small style="color:red;">' . $errors['zip_code'] . '</small>'; ?>
                        </div>

                        <div class="mb-3 ">
                            <label for="">Social Security Number(SSN) </label>
                            <input type="text" name="ssn" value="<?= htmlspecialchars($ssn) ?>" class="form-control rounded-3 shadow " placeholder=""
                                required>
                                 <?php if (isset($errors['ssn'])) echo '<small style="color:red;">' . $errors['ssn'] . '</small>'; ?>
                        </div>
                        <div class="mb-3 ">
                            <label for="">Mother's Maiden Name </label>
                            <input type="text" name="maiden_name"  value="<?= htmlspecialchars($maiden_name) ?>" class="form-control rounded-3 shadow " placeholder=""
                                required>
                                 <?php if (isset($errors['maiden_name'])) echo '<small style="color:red;">' . $errors['maiden_name'] . '</small>'; ?>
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
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>




</body>

</html>