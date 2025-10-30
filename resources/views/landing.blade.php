<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Weasman Holdings - Receipt Generator</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9fb;
      color: #4E56C0;
    }
    .hero {
      /* background: linear-gradient(to right, #4E56C0, #8C52FF); */
      background-color: #FFD5D5;
      color: #4E56C0;
      text-align: center;
      padding: 100px 20px;
    }
    .hero h1 {
      font-weight: 700;
      font-size: 2.5rem;
    }
    .hero p {
      font-size: 1.1rem;
      opacity: 0.9;
    }
    .btn-primary {
      background-color: #4E56C0;
      color: #FFD5D5;
      border: none;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .btn-primary:hover {
      background-color: #7981faff;
      transform: scale(1.03);
    }
    footer {
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      color: #777;
    }
  </style>
</head>
<body>

  <section class="hero">
    <div class="container">
      <h1>E2 Digital Receipt System</h1>
      <p>Generate, manage and store payment receipts securely.</p>
      <div class="mt-4">
        <a href="{{ route('demo.form') }}" class="btn btn-primary btn-lg me-3">Try Demo</a>
        @guest
          <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Employee Login</a>
        @endguest
        @auth
          <a href="{{ route('receipt.form') }}" class="btn btn-primary btn-lg">My Account</a>
        @endauth
      </div>
    </div>
  </section>

  <section class="container text-center my-5">
    <h3>Simple. Reliable. Instant.</h3>
    <p class="text-muted mb-4"  >Our system allows easy receipt generation for your properties and tenants.</p>
  </section>

  <footer>
    &copy; {{ date('Y') }} E2 Digital Business Solutions. All Rights Reserved.
  </footer>

</body>
</html>
