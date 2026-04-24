<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <span class="menu-icon" onclick="toggleSidebar()">☰</span>

    <div class="logo-text">
      <h1>VOLUNTEER MANAGEMENT PLATFORM</h1>
      <img src="{{ asset('image/logo.png') }}" alt="Logo" class="navbar-logo">
    </div>
  </div>

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header"><h2>Menu</h2></div>

    <ul class="sidebar-menu">

      <li>
        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
          <i class="fa fa-home"></i> <span>Dashboard</span>
        </a>
      </li>

      <li>
        <a href="{{ url('/admin/volunteers') }}"
           class="{{ request()->is('admin/volunteers') ? 'active' : '' }}">
          <i class="fa fa-user-friends"></i> <span>Manage Volunteers</span>
        </a>
      </li>

      <li>
        <a href="{{ url('/admin/tasks') }}"
           class="{{ request()->is('admin/tasks') ? 'active' : '' }}">
          <i class="fa fa-tasks"></i> <span>Task Assignment</span>
        </a>
      </li>

      <li>
        <a href="{{ url('/admin/availability') }}"
           class="{{ request()->is('admin/availability') ? 'active' : '' }}">
          <i class="fa fa-calendar-check"></i> <span>Availability Tracking</span>
        </a>
      </li>

      <li>
        <a href="{{ url('/admin/reports') }}"
           class="{{ request()->is('admin/reports') ? 'active' : '' }}">
          <i class="fa fa-chart-bar"></i> <span>Reports & Monitoring</span>
        </a>
      </li>

      <li>
        <a href="{{ url('/admin/communication') }}"
           class="{{ request()->is('admin/communication') ? 'active' : '' }}">
          <i class="fa fa-comments"></i> <span>Communication</span>
        </a>
      </li>

    </ul>

    <button class="signout" id="signOutBtn">Log Out</button>
  </div>

  <!-- OVERLAY -->
  <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

  <!-- MAIN CONTENT -->
  <main>
    <section class="page-header">
      <h1>Admin Dashboard</h1>
      <p>Welcome back, Admin! Here’s a quick summary of your system activity.</p>
    </section>

    <!-- SUMMARY BOXES -->
    <section class="summary-section">
      <div class="summary-box">
        <h2>Total Volunteers</h2>
        <p>{{ $totalVolunteers }}</p>
      </div>

      <div class="summary-box">
        <h2>Ongoing Tasks</h2>
        <p>{{ $ongoing }}</p>
      </div>

      <div class="summary-box">
        <h2>Completed Tasks</h2>
        <p>{{ $completed }}</p>
      </div>

      <div class="summary-box">
        <h2>Pending Requests</h2>
        <p>{{ $pending }}</p>
      </div>
    </section>


    <!-- CHARTS -->
    <section class="charts-section">
      <div class="chart-card">
        <h2>Volunteer Activity Overview</h2>
        <canvas id="activityChart"></canvas>
      </div>

      <div class="chart-card">
        <h2>Task Completion Rate</h2>
        <canvas id="taskChart"></canvas>
      </div>
    </section>
  </main>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // Sidebar
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("active");
      document.getElementById("overlay").classList.toggle("show");
    }

    function closeSidebar() {
      document.getElementById("sidebar").classList.remove("active");
      document.getElementById("overlay").classList.remove("show");
    }

    /* LOGOUT */
signOutBtn.onclick = () => {
    if (confirm("Log out?")) window.location.href = "/admin/login";
};

    // DATA FROM CONTROLLER
    const statusData = @json($statusData);

    // BAR CHART
    new Chart(document.getElementById("activityChart"), {
      type: "bar",
      data: {
        labels: Object.keys(statusData),
        datasets: [{
          label: "Tasks",
          data: Object.values(statusData),
          backgroundColor: ["#6C63FF", "#FFD166", "#FF6B6B", "#999999"]
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    // DOUGHNUT CHART
    new Chart(document.getElementById("taskChart"), {
      type: "doughnut",
      data: {
        labels: Object.keys(statusData),
        datasets: [{
          data: Object.values(statusData),
          backgroundColor: ["#6C63FF", "#FFD166", "#FF6B6B", "#999999"]
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: "bottom" } }
      }
    });
  </script>

</body>
</html>
