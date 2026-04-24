<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reports & Monitoring</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <span id="menuToggle" class="menu-icon">☰</span>
  <div class="logo-text">
    <h1>VOLUNTEER MANAGEMENT PLATFORM</h1>
    <img src="{{ asset('image/logo.png') }}" alt="Logo" class="navbar-logo">
  </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h2>Menu</h2>
  </div>
  <ul class="sidebar-menu">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
    <li><a href="{{ url('admin/volunteers') }}"><i class="fa fa-user-friends"></i>Manage Volunteers</a></li>
    <li><a href="{{ url('admin/tasks') }}"><i class="fa fa-tasks"></i>Task Assignment</a></li>
    <li><a href="{{ url('admin/availability') }}"><i class="fa fa-calendar-check"></i>Availability Tracking</a></li>
    <li><a href="{{ url('admin/reports') }}" class="active"><i class="fa fa-chart-bar"></i>Reports & Monitoring</a></li>
    <li><a href="{{ url('admin/communication') }}"><i class="fa fa-comments"></i>Communication</a></li>
  </ul>
  <button class="signout" id="signOutBtn"><span>Log Out</span></button>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<!-- MAIN CONTENT -->
<main>
  <section class="page-header">
    <h1>Reports & Monitoring</h1>
    <p>Track volunteer activity, performance, and task completion statistics.</p>
  </section>

  <!-- SUMMARY BOXES (DB DATA) -->
  <section class="summary-section">
    <div class="summary-box"><h2>Total Volunteers</h2><p>{{ $volunteers }}</p></div>
    <div class="summary-box"><h2>Total Tasks</h2><p>{{ $tasks }}</p></div>
    <div class="summary-box"><h2>Completed Tasks</h2><p>{{ $completed }}</p></div>
    <div class="summary-box"><h2>Pending Tasks</h2><p>{{ $pending }}</p></div>
    <div class="summary-box"><h2>Declined Tasks</h2><p>{{ $declined }}</p></div>
  </section>

  <!-- REPORT TABLE -->
  <section class="table-section">
    <table id="reportTable">
      <thead>
        <tr>
          <th>Volunteer Name</th>
          <th>Total Tasks</th>
          <th>Completed</th>
          <th>Pending</th>
          <th>Declined</th>
        </tr>
      </thead>

      <tbody>
        @forelse($tasksPerVolunteer as $v)
        <tr>
          <td>{{ $v->name }}</td>
          <td>{{ $v->tasks_count }}</td>

          <td>{{ $v->tasks->where('progress','Completed')->count() }}</td>

          <td>{{ 
              $v->tasks->where('progress','Not Started')->count() 
              + $v->tasks->where('accepted', null)->count()
          }}</td>

          <td>{{ $v->tasks->where('accepted', false)->count() }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center;color:gray;">No volunteers found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <!-- DOWNLOAD PDF -->
  <button class="download-btn" id="downloadBtn">Download Report (PDF)</button>
  <p class="footer-text">Admins can manage, update, or delete assigned tasks anytime.</p>
</main>

<!-- SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

<script>
  /* SIDEBAR */
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');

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

  /* PDF DOWNLOAD */
  document.getElementById("downloadBtn").addEventListener("click", () => {
    const content = document.querySelector("main");
    html2pdf().set({
      margin: 0.5,
      filename: "Volunteer_Report.pdf",
      image: { type: "jpeg", quality: 0.98 },
      html2canvas: { scale: 2 },
      jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
    }).from(content).save();
  });
</script>

</body>
</html>
