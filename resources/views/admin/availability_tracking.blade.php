<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Availability Tracking</title>

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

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
      <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="{{ url('admin/volunteers') }}"><i class="fa fa-user-friends"></i>Manage Volunteers</a></li>
      <li><a href="{{ url('admin/tasks') }}"><i class="fa fa-tasks"></i>Task Assignment</a></li>
      <li><a href="{{ url('admin/availability') }}" class="active"><i class="fa fa-calendar-check"></i>Availability Tracking</a></li>
      <li><a href="{{ url('admin/reports') }}"><i class="fa fa-chart-bar"></i>Reports & Monitoring</a></li>
      <li><a href="{{ url('admin/communication') }}"><i class="fa fa-comments"></i>Communication</a></li>
    </ul>

    <button class="signout" id="signOutBtn">Log Out</button>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <main id="availabilityPage">
    <section class="page-header">
      <h1>Availability Tracking</h1>
      <p>Monitor each volunteer’s latest submitted availability.</p>
    </section>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
      <div class="success-popup">{{ session('success') }}</div>
    @endif

    <!-- TABLE -->
    <section class="table-section">
      <table>
        <thead>
          <tr>
            <th>Volunteer Name</th>
            <th>Email</th>
            <th>Date</th>
            <th>Time</th>
            <th>Notes</th>
            <th>Last Updated</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($availabilities as $avail)
          <tr>
            <td>{{ $avail->volunteer->name ?? '—' }}</td>
            <td>{{ $avail->volunteer->email ?? '—' }}</td>
            <td>{{ $avail->date ?? '—' }}</td>
            <td>
              {{ $avail->time_range ?? (($avail->start_time ?? '—') . ' - ' . ($avail->end_time ?? '—')) }}
            </td>
            <td>{{ $avail->notes ?? '—' }}</td>
            <td>
              {{ $avail->updated_at ? $avail->updated_at->format('M d, Y h:i A') : '—' }}
            </td>

            <td>
              <form action="{{ route('admin.availability.delete', $avail->id) }}"
                    method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button class="delete-btn"
                        onclick="return confirm('Delete this availability record?');">
                        <i class="fa fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center; color:gray;">No availability records found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </section>
  </main>

<script>
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const signOutBtn = document.getElementById('signOutBtn');

  document.getElementById("menuToggle").addEventListener("click", () => {
    sidebar.classList.toggle("active");
    overlay.classList.toggle("show");
  });

  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("show");
  });

  /* LOGOUT */
  signOutBtn.onclick = () => {
    if (confirm("Log out?")) window.location.href = "/admin/login";
  };
</script>

</body>
</html>
