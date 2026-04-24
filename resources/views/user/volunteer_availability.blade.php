<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Availability</title>

  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="tasks-page">

<!-- NAVBAR -->
<div class="navbar">
  <span class="menu-icon" id="menuToggle">☰</span>
  <div class="logo-text">
    <h1>VOLUNTEER MANAGEMENT PLATFORM</h1>
    <img src="{{ asset('image/logo.png') }}" class="navbar-logo" alt="Logo">
  </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header"><h2>Menu</h2></div>
  <ul class="sidebar-menu">
    <li><a href="{{ route('volunteer.home') }}"><i class="fa fa-home"></i>Home</a></li>
    <li><a href="{{ route('volunteer.tasks') }}"><i class="fa fa-tasks"></i>My Tasks</a></li>
    <li><a href="{{ route('volunteer.availability') }}" class="active"><i class="fa fa-calendar-check"></i>My Availability</a></li>
    <li><a href="{{ route('volunteer.communication') }}"><i class="fa fa-comments"></i>Communication</a></li>
    <li><a href="{{ route('volunteer.profile') }}"><i class="fa fa-user"></i>Profile</a></li>
    <li><a href="{{ route('volunteer.certificates') }}"><i class="fa fa-award"></i><span>Certificates</span></a></li>
  </ul>

  <form action="{{ route('volunteer.logout') }}" method="POST">
    @csrf
    <button class="signout" type="submit" onclick="return confirm('Log out?')">Log Out</button>
  </form>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN -->
<div class="main availability-page">

  <div class="availability-header">
    <h2 class="page-title">My Availability</h2>
    <p class="page-subtitle">See when I'm available.</p>
  </div>

  @if(session('success'))
    <div class="success-popup">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="error-popup">
      @foreach($errors->all() as $err)
        <div>{{ $err }}</div>
      @endforeach
    </div>
  @endif

  @php
    $startTime = old('start_time', $availability->start_time ?? '');
    $endTime   = old('end_time', $availability->end_time ?? '');
  @endphp

  <!-- CARD 1: UPDATE -->
  <div class="availability-card">

    <form action="{{ route('volunteer.availability.save') }}" method="POST">
      @csrf

      <!-- Date + Time Row -->
      <div class="time-grid">
        <div class="time-field">
          <label>Date</label>
          <input type="date" name="date" value="{{ old('date', $availability->date ?? '') }}" required>
        </div>

        <div class="time-field">
          <label>Start Time</label>
          <input type="time" name="start_time" value="{{ $startTime }}" required>
        </div>

        <div class="time-field">
          <label>End Time</label>
          <input type="time" name="end_time" value="{{ $endTime }}" required>
        </div>
      </div>

      <!-- Notes -->
      <div class="notes-block">
        <label>Notes</label>
        <textarea name="notes" placeholder="Optional: e.g., Prefer mornings.">{{ old('notes', $availability->notes ?? '') }}</textarea>
      </div>

      <!-- Actions -->
      <div class="availability-actions">
        <button type="submit" class="btn-primary">
          <i class="fa fa-floppy-disk"></i>
          Save Availability
        </button>

        <button type="submit" name="clear" value="1" class="btn-ghost"
          onclick="return confirm('Clear your saved availability?')">
          <i class="fa fa-trash"></i>
          Clear Availability
        </button>
      </div>
    </form>
  </div>

  <!-- CARD 2: CURRENT SAVED -->
  <div class="availability-card">
    <h3 class="card-title">Current Saved Availability</h3>

    <div class="availability-table-wrap">
      <div class="availability-table-head">
        <div>Date</div>
        <div>Time</div>
        <div>Notes</div>
        <div>Updated</div>
      </div>

      <div class="availability-table-body">
        @if(!$availability)
          <div class="availability-empty centered">No availability saved yet.</div>
        @else
          <div class="availability-row">
            <div>{{ $availability->date }}</div>
            <div>{{ $availability->time_range }}</div>
            <div>{{ $availability->notes ?? '-' }}</div>
            <div>{{ $availability->updated_at }}</div>
          </div>
        @endif
      </div>
    </div>
  </div>

</div>

<script>
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const menuToggle = document.getElementById('menuToggle');

  menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('show');
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('show');
  });
</script>

</body>
</html>
