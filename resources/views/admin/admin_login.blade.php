<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
</head>

<body class="login-body">

  <div class="login-wrapper">
    <div class="login-card">

      <!-- Branding Section -->
      <div class="brand-section">
        <img src="{{ asset('image/logo.png') }}" alt="Logo" class="logo" />
        <div class="brand-text">
          <p>VOLUNTEER</p>
          <p>MANAGEMENT PLATFORM</p>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Form Section -->
      <div class="form-section">
        <h2>Admin Login</h2>

        <!-- REAL LARAVEL LOGIN -->
        <form method="POST" action="{{ route('admin.login.submit') }}">
          @csrf

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
          </div>

          <button type="submit" class="login-btn">Login</button>

          @if(session('error'))
            <p style="color:red; margin-top:10px;">{{ session('error') }}</p>
          @endif
        </form>

        <p class="back-link">
        <a href="{{ route('volunteer.login') }}">← Back to User Login</a>
        </p>

  <!-- Loading Overlay (optional animation, no JS needed now) -->
  <div id="loading-overlay" style="display:none;">
    <div class="loader"></div>
    <p>Loading Dashboard...</p>
  </div>

</body>
</html>
