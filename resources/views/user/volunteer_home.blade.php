<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Home</title>

  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="home-page">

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
    <div class="sidebar-header">
      <h2>Menu</h2>
    </div>

    <ul class="sidebar-menu">
      <li><a href="{{ route('volunteer.home') }}" class="active"><i class="fa fa-home"></i><span>Home</span></a></li>
      <li><a href="{{ route('volunteer.tasks') }}"><i class="fa fa-tasks"></i><span>My Tasks</span></a></li>
      <li><a href="{{ route('volunteer.availability') }}"><i class="fa fa-calendar-check"></i><span>My Availability</span></a></li>
      <li><a href="{{ route('volunteer.communication') }}"><i class="fa fa-comments"></i><span>Communication</span></a></li>
      <li><a href="{{ route('volunteer.profile') }}"><i class="fa fa-user"></i><span>My Profile</span></a></li>
      <li><a href="{{ route('volunteer.certificates') }}"><i class="fa fa-award"></i><span>Certificates</span></a></li>
    </ul>

    <!-- LOGOUT -->
    <form action="{{ route('volunteer.logout') }}" method="POST">
      @csrf
      <button class="signout" type="submit" onclick="return confirm('Log Out?')">Log Out</button>
    </form>
  </div>

  <!-- OVERLAY -->
  <div class="overlay" id="overlay"></div>

    <!-- MAIN -->
  <main>
    <section class="welcome">
      <!-- Welcome row with bell aligned to the name -->
      <div class="welcome-row">
        <h2 class="welcome-title">
          Welcome back, <span id="userName">{{ $volunteer->name }}</span> 👋
        </h2>

        <!-- NOTIFICATIONS -->
        <div class="notif-wrap">
          <button id="notifBtn" class="notif-btn" type="button" aria-label="Notifications">
            <i class="fa fa-bell"></i>
            <span id="notifCount" class="notif-badge" style="display:none;">0</span>
          </button>

          <div id="notifDropdown" class="notif-dd" style="display:none;">
            <div class="notif-dd-head">
              <span>Notifications</span>
              <button id="markAllReadBtn" type="button" class="notif-link">Mark all read</button>
            </div>

            <div id="notifList" class="notif-dd-list">
              <div class="notif-empty">No notifications</div>
            </div>
          </div>
        </div>
      </div>

      <p id="currentDate"></p>

    <!-- Summary Cards -->
    <section class="cards">
      <div class="card">
        <i class="fa fa-hands-helping"></i>
        <h3>Community Impact</h3>
        <p id="impactInfo">{{ $completed }} completed tasks so far.</p>
      </div>

      <div class="card">
        <i class="fa fa-clock"></i>
        <h3>Your Next Event</h3>

        @if($nextEvent)
          <p id="nextEvent">Next: {{ $nextEvent->title }} ({{ $nextEvent->due }})</p>
        @else
          <p id="nextEvent">No upcoming tasks.</p>
        @endif
      </div>

      <div class="card">
        <i class="fa fa-bullhorn"></i>
        <h3>Task Overview</h3>
        <p id="taskInfo">
          Completed: {{ $completed }} |
          Pending: {{ $pending }} |
          Declined: {{ $declined }}
        </p>
      </div>
    </section>
  </main>

<script>
  // ===== SIDEBAR =====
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

  // ===== DATE =====
  const today = new Date();
  document.getElementById("currentDate").textContent =
    today.toLocaleDateString("en-US", {
      weekday: "long",
      month: "long",
      day: "numeric",
      year: "numeric"
    });

  // ===== NOTIFICATIONS =====
  const notifBtn = document.getElementById('notifBtn');
  const notifDropdown = document.getElementById('notifDropdown');
  const notifCount = document.getElementById('notifCount');
  const notifList = document.getElementById('notifList');
  const markAllReadBtn = document.getElementById('markAllReadBtn');

  function esc(s){
    return String(s ?? '').replace(/[&<>"']/g, m => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[m]));
  }

  async function loadNotifs(){
    try {
      const res = await fetch("{{ route('volunteer.notifications') }}", {
        headers: { "Accept":"application/json" }
      });
      const data = await res.json();

      const count = data.unread_count ?? 0;
      if (count > 0) {
        notifCount.style.display = 'inline-flex';
        notifCount.textContent = count;
      } else {
        notifCount.style.display = 'none';
      }

      const items = data.notifications ?? [];
      if (!items.length) {
        notifList.innerHTML = `<div class="notif-empty">No notifications</div>`;
        return;
      }

      notifList.innerHTML = items.map(n => `
        <a href="${esc(n.url)}" class="notif-item ${n.read_at ? '' : 'unread'}" data-id="${esc(n.id)}">
          <div class="notif-title">${esc(n.title)}</div>
          <div class="notif-msg">${esc(n.message)}</div>
          <div class="notif-time">${esc(n.created_at)}</div>
        </a>
      `).join('');

      document.querySelectorAll('.notif-item').forEach(a => {
        a.addEventListener('click', async () => {
          const id = a.getAttribute('data-id');
          await fetch("{{ route('volunteer.notifications.read') }}", {
            method: "POST",
            headers: {
              "X-CSRF-TOKEN": "{{ csrf_token() }}",
              "Content-Type": "application/json",
              "Accept": "application/json"
            },
            body: JSON.stringify({ id })
          });
        });
      });
    } catch (e) {
      // ignore on purpose
    }
  }

  notifBtn?.addEventListener('click', async () => {
    notifDropdown.style.display = (notifDropdown.style.display === 'none') ? 'block' : 'none';
    if (notifDropdown.style.display === 'block') await loadNotifs();
  });

  markAllReadBtn?.addEventListener('click', async () => {
    try {
      await fetch("{{ route('volunteer.notifications.readAll') }}", {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json" }
      });
      await loadNotifs();
    } catch (e) {}
  });

  // auto-refresh bell count
  setInterval(loadNotifs, 5000);
  loadNotifs();
</script>

<style>
  /* Align bell with Welcome row */
  .welcome-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
  }
  .welcome-title{ margin:0; }

  /* ===== Notifications (Home only CSS) ===== */
  .notif-wrap { position: relative; }
  .notif-btn {
    background: transparent; border: 0; cursor: pointer;
    font-size: 18px; position: relative; padding: 6px 10px;
    border-radius: 10px;
  }
  .notif-btn:hover{ background:#f3f0ff; }

  .notif-badge{
    position:absolute; top:0; right:2px;
    min-width:18px; height:18px;
    display:inline-flex; align-items:center; justify-content:center;
    border-radius: 999px;
    background:#e53935; color:#fff;
    font-size: 12px; font-weight:700;
    padding: 0 5px;
  }
  .notif-dd{
    position:absolute; right:0; top:42px;
    width: 320px; background:#fff;
    border:1px solid #e6e6ea; border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,.12);
    overflow:hidden; z-index: 9999;
  }
  .notif-dd-head{
    display:flex; align-items:center; justify-content:space-between;
    padding: 10px 12px; font-weight:800;
    background:#fafaff; border-bottom:1px solid #e6e6ea;
  }
  .notif-link{
    background:transparent; border:0; cursor:pointer;
    font-weight:800; color:#4a2db8;
  }
  .notif-dd-list{ max-height: 360px; overflow:auto; }
  .notif-item{
    display:block; padding: 10px 12px;
    text-decoration:none; color:#222;
    border-bottom:1px solid #f0f0f4;
  }
  .notif-item:hover{ background:#f7f5ff; }
  .notif-item.unread{ background:#f2efff; }
  .notif-title{ font-weight:900; margin-bottom:2px; }
  .notif-msg{ font-size: 13px; opacity:.9; }
  .notif-time{ font-size: 12px; opacity:.7; margin-top:4px; }
  .notif-empty{ padding: 14px; text-align:center; color:gray; }
</style>

</body>
</html>
