<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Login</title>
  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
</head>

<body class="login-page">

  <div class="login-container">
    <div class="login-card">

      <!-- Branding -->
      <div class="brand-section">
        <img src="{{ asset('image/logo.png') }}" class="logo" alt="Logo">
        <div class="brand-text">
          <p>VOLUNTEER</p>
          <p>MANAGEMENT PLATFORM</p>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Login Form -->
      <div class="form-section">
        <h2>Volunteer Login</h2>

        <!-- SUCCESS -->
        @if(session('success'))
          <p class="success-text">{{ session('success') }}</p>
        @endif

        <!-- ERROR -->
        @if($errors->any())
          <p class="error-text">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('volunteer.login.submit') }}">
          @csrf

          <div class="form-group">
            <label for="loginEmail">Email</label>
            <input
              type="email"
              name="email"
              id="loginEmail"
              value="{{ old('email') }}"
              placeholder="Enter your email"
              required
            >
          </div>

          <div class="form-group">
            <label for="loginPassword">Password</label>
            <input
              type="password"
              name="password"
              id="loginPassword"
              placeholder="Enter your password"
              required
            >
          </div>

          <button type="submit" class="login-btn">Login</button>
        </form>

        <p class="register-text">
          Don't have an account?
          <a href="{{ route('volunteer.register') }}">Register here</a>
        </p>

        <p class="back-link">
        <a href="{{ route('admin.login') }}">← Back to Admin Login</a>
        </p>

      </div>
    </div>
  </div>

  <style>
    .error-text { color:red; text-align:center; margin-bottom:10px; }
    .success-text { color:green; text-align:center; margin-bottom:10px; }
  </style>

</body>
</html>
