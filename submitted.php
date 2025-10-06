<?php  
session_start();
$loan_amount =   $_SESSION['loan_amount'];
$loan_term =   $_SESSION['loan_term'];
$first_name =   $_SESSION['first_name'];
$last_name =   $_SESSION['last_name'];
$receive_loan =   $_SESSION['receive_loan'];
$loan_purpose =   $_SESSION['loan_purpose'];






?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loan Application Submitted</title>
  <link rel="icon" type="image/x-icon" href="img/6.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" type="text/css" href="css/style.css?v=<?php echo time(); ?>">
  <style>
    .thank-you-icon {
      font-size: 4rem;
      color:rgb(75, 75, 194);
    }
    .card-step {
      background: #f8f9fa;
      border-radius: .5rem;
      padding: 1rem;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body class="">
  <header>
        <div class="logo-alone">
            <img src="img/6.png" alt="" width=" 60px">
        </div>
    </header>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="text-center mb-4">
          <div class="thank-you-icon mb-2">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <h1 class="fw-bold">Congratulations!</h1>
          <p class="lead">Your loan application has been submitted.</p>
        </div>

        <!-- Summary Card -->
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Application Summary</h5>
            <ul class="list-unstyled mb-0">
                <li><strong>Full name:  </strong><?php echo htmlspecialchars($first_name) ?> <?php echo htmlspecialchars($last_name) ?></li>
              <li><strong>Loan amount:  </strong><?php echo htmlspecialchars($loan_amount) ?> </li>
              <li><strong>Tenure:  </strong><?php echo htmlspecialchars($loan_term) ?> </li>
              <li><strong>Interest:  </strong> 0% per annum</li>
              <li><strong>Purpose of loan:  </strong><?php echo htmlspecialchars($loan_purpose) ?></li>
    
              <li><strong>Preferred payment method:  </strong><?php echo htmlspecialchars($receive_loan) ?></li>

              <li><strong>Next step:</strong> Verification & approval</li>
            </ul>
          </div>
        </div>

        <!-- Progress CTA -->
        <!-- <div class="text-center mb-4">
          <a href="/track-application" class="btn btn-primary btn-lg">Track Application Status</a>
        </div> -->

        <!-- Steps -->
        <div class="card-step">
          <h6>What happens next:</h6>
          <ol class="mb-0 ps-3">
            <li>Your documents will be reviewed for verification.</li>
            <li>You’ll receive a call/SMS from our specialist within 24 hours for further briefing on your loan application.</li>
            <li>Funds will be released upon approval.</li>
          </ol>
        </div>

        <!-- Communication Info -->
        <div class="card-step">
          <p class="mb-0">
            📬 A confirmation email will be sent to you.
          </p>
        </div>

        <!-- Resources -->
        <div class="card-step">
          <p class="mb-1"><strong>Need help?</strong></p>
          <a href="#" class="me-3">FAQs</a>
          <a href="#">Contact Support</a>
        </div>

        <!-- Social/share suggestion -->
        <div class="card-step text-center">
          <p class="mb-2">Let friends know! ⬇️</p>
          <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-facebook"></i></a>
          <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-twitter"></i></a>
          <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-whatsapp"></i></a>
        </div>

        <p class="text-center text-muted small mt-4">
          Thank you for choosing LOAN WAVE. We’re here to support your finance journey!
        </p>
      </div>
    </div>
  </div>

  <!-- Bootstrap & Icons JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css"/>
</body>
</html>
