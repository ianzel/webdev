<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Certificates</title>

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
      <img src="{{ asset('image/logo.png') }}" alt="Logo" class="navbar-logo">
    </div>
  </div>

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header"><h2>Menu</h2></div>
    <ul class="sidebar-menu">
      <li><a href="{{ route('volunteer.home') }}"><i class="fa fa-home"></i><span>Home</span></a></li>
      <li><a href="{{ route('volunteer.tasks') }}"><i class="fa fa-tasks"></i><span>My Tasks</span></a></li>
      <li><a href="{{ route('volunteer.availability') }}"><i class="fa fa-calendar-check"></i><span>My Availability</span></a></li>
      <li><a href="{{ route('volunteer.communication') }}"><i class="fa fa-comments"></i><span>Communication</span></a></li>
      <li><a href="{{ route('volunteer.profile') }}"><i class="fa fa-user"></i><span>Profile</span></a></li>
      <li><a href="{{ route('volunteer.certificates') }}" class="active"><i class="fa fa-award"></i><span>Certificates</span></a></li>
    </ul>

    <form action="{{ route('volunteer.logout') }}" method="POST">
      @csrf
      <button class="signout" type="submit" onclick="return confirm('Log out?')">Log Out</button>
    </form>
  </div>

  <div class="overlay" id="overlay"></div>

  <div class="main">
    <div class="top-row">
      <h2 class="page-title">My Certificates</h2>
    </div>

    @if(session('success'))
      <div class="success-popup">{{ session('success') }}</div>
    @endif

    @if($certs->isEmpty())
      <div style="text-align:center;color:gray;padding:20px;">
        No certificates yet. Complete tasks and get your hours approved to qualify.
      </div>
    @else
      <table>
        <thead>
          <tr>
            <th>Certificate No.</th>
            <th>Title</th>
            <th>Completed Tasks</th>
            <th>Total Hours</th>
            <th>Issued At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($certs as $c)
            <tr>
              <td>{{ $c->certificate_no }}</td>
              <td>{{ $c->title }}</td>
              <td>{{ $c->completed_tasks }}</td>
              <td>{{ number_format((float)$c->hours_total, 2) }}</td>
              <td>{{ optional($c->issued_at)->format('M d, Y h:i A') }}</td>
            </tr>
            {{-- PDF button row (full-width under the certificate row) --}}
            <tr>
              <td colspan="5" style="text-align:center;padding:12px 10px 18px;">
                <a
                 href="{{ route('volunteer.certificates.pdf', $c->id) }}"
                  class="btn-primary"
                  style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;"
                >
                  <i class="fa fa-file-pdf"></i>
                  Download PDF Certificate
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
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
