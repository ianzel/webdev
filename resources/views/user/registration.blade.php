<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Registration</title>
  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
</head>

<body class="register-page">
  <div class="register-container">
    <div class="register-card">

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
        <h2>Register</h2>
        <p class="welcome-text">Join our community and start volunteering today.</p>

        <!-- SUCCESS -->
        @if(session('success'))
          <p class="success-text">{{ session('success') }}</p>
        @endif

        <!-- ERRORS -->
        @if($errors->any())
          <div class="error-text">
            @foreach($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('volunteer.register.submit') }}">
          @csrf

          <div class="form-group">
            <label for="regName">Full Name</label>
            <input
              type="text"
              name="name"
              id="regName"
              value="{{ old('name') }}"
              placeholder="Enter your full name"
              required
            />
          </div>

          <div class="form-group">
            <label for="regEmail">Email</label>
            <input
              type="email"
              name="email"
              id="regEmail"
              value="{{ old('email') }}"
              placeholder="Enter your email"
              required
            />
          </div>

          <div class="form-group">
            <label for="regPassword">Password</label>
            <input
              type="password"
              name="password"
              id="regPassword"
              placeholder="Enter your password"
              required
            />
          </div>

          <div class="form-group">
            <label for="regConfirm">Confirm Password</label>
            <input
              type="password"
              name="password_confirmation"
              id="regConfirm"
              placeholder="Confirm your password"
              required
            />
          </div>

          <button type="submit" class="register-btn">Register</button>
        </form>

        <p class="login-text">
          Already have an account?
          <a href="{{ route('volunteer.login') }}" class="login-link">Login here</a>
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
