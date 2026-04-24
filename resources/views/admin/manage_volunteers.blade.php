<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Manage Volunteers</title>

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

{{-- ================= NAVBAR ================= --}}
<div class="navbar">
  <span class="menu-icon" id="menuToggle">☰</span>
  <div class="logo-text">
    <h1>VOLUNTEER MANAGEMENT PLATFORM</h1>
    <img src="{{ asset('image/logo.png') }}" class="navbar-logo">
  </div>
</div>

{{-- ================= SIDEBAR ================= --}}
<div class="sidebar" id="sidebar">
  <div class="sidebar-header"><h2>Menu</h2></div>

  <ul class="sidebar-menu">
      <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="{{ url('admin/volunteers') }}" class="active"><i class="fa fa-user-friends"></i>Manage Volunteers</a></li>
      <li><a href="{{ url('admin/tasks') }}"><i class="fa fa-tasks"></i>Task Assignment</a></li>
      <li><a href="{{ url('admin/availability') }}"><i class="fa fa-calendar-check"></i>Availability Tracking</a></li>
      <li><a href="{{ url('admin/reports') }}"><i class="fa fa-chart-bar"></i>Reports & Monitoring</a></li>
      <li><a href="{{ url('admin/communication') }}"><i class="fa fa-comments"></i>Communication</a></li>
  </ul>

  <button class="signout" id="signOutBtn">Log Out</button>
</div>

<div class="overlay" id="overlay"></div>

{{-- ================= MAIN CONTENT ================= --}}
<div class="main">
  <div class="top-row">
    <h2>Manage Volunteers</h2>
    <div class="controls">
      <input id="searchInput" placeholder="Search volunteers...">
      <button class="add-btn" onclick="openModal()">+ Add New Volunteer</button>
    </div>
  </div>

  @if(session('success'))
      <div class="success-popup">{{ session('success') }}</div>
  @endif

  <table id="volunteerTable">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Role</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody id="volTbody">

    @if ($volunteers->isEmpty())
        <tr>
            <td colspan="7" style="text-align:center; color:gray;">No volunteers found.</td>
        </tr>
    @else
        @foreach($volunteers as $vol)
        <tr>
            <td>{{ $vol->name }}</td>
            <td>{{ $vol->email }}</td>
            <td>{{ $vol->contact ?? '-' }}</td>
            <td>{{ $vol->role }}</td>

            <td>
                <span class="status-badge {{ $vol->status == 'Active' ? 'badge-active' : 'badge-inactive' }}">
                    {{ $vol->status }}
                </span>
            </td>

            <td>
                <button class="edit-btn" onclick="editVolunteer({{ json_encode($vol) }})">
                    <i class="fa fa-edit"></i>
                </button>

                <form action="{{ route('volunteers.destroy', $vol->id) }}" 
                      method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="delete-btn" onclick="return confirm('Delete this volunteer?')">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    @endif

</tbody>
  </table>
</div>

{{-- ================= MODAL ================= --}}
<div id="modal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3 id="modalTitle">Add New Volunteer</h3>

    <form id="volForm" method="POST" action="{{ route('volunteers.store') }}">
      @csrf

      <input type="hidden" name="id" id="vid">

      <label>Name:</label>
      <input type="text" name="name" id="vname" required>

      <label>Email:</label>
      <input type="email" name="email" id="vemail" required>

      <label>Password (leave empty if editing):</label>
      <input type="password" name="password" id="vpassword">

      <label>Contact Number:</label>
      <input type="text" name="contact" id="vcontact">

      <label>Role:</label>
      <select name="role" id="vrole" required>
        <option>Volunteer</option>
        <option>Coordinator</option>
        <option>Medic</option>
        <option>Event Staff</option>
      </select>

      <label>Status:</label>
      <select name="status" id="vstatus" required>
        <option>Active</option>
        <option>Inactive</option>
      </select>

      <button type="submit" id="vsubmit">Add Volunteer</button>
    </form>
  </div>
</div>

{{-- ================= JS ================= --}}
<script>
  const modal = document.getElementById('modal');
  const form = document.getElementById('volForm');

  // SIDEBAR
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const signOutBtn = document.getElementById('signOutBtn');

  document.getElementById("menuToggle").onclick = () => {
    sidebar.classList.toggle("active");
    overlay.classList.toggle("show");
  };

  overlay.onclick = () => closeSidebar();

  function closeSidebar() {
    sidebar.classList.remove("active");
    overlay.classList.remove("show");
  }

  /* LOGOUT */
  signOutBtn.onclick = () => {
    if (confirm("Log out?")) window.location.href = "/admin/login";
  };

  // OPEN ADD MODAL
  function openModal() {
    modal.style.display = 'block';
    document.getElementById('modalTitle').innerText = "Add New Volunteer";

    form.action = "{{ route('volunteers.store') }}";
    removePutField();
    form.reset();

    document.getElementById('vsubmit').innerText = "Add Volunteer";
  }

  // OPEN EDIT MODAL
  function editVolunteer(vol) {
    modal.style.display = 'block';
    document.getElementById('modalTitle').innerText = "Edit Volunteer";

    form.action = "/admin/volunteers/" + vol.id;
    removePutField();
    addPutField();

    vname.value = vol.name ?? '';
    vemail.value = vol.email ?? '';
    vcontact.value = vol.contact ?? '';
    vrole.value = vol.role ?? 'Volunteer';
    vstatus.value = vol.status ?? 'Active';

    vpassword.value = "";
    document.getElementById('vsubmit').innerText = "Update Volunteer";
  }

  function addPutField() {
    let input = document.createElement("input");
    input.type = "hidden";
    input.name = "_method";
    input.value = "PUT";
    input.id = "methodPutField";
    form.appendChild(input);
  }

  function removePutField() {
    let old = document.getElementById("methodPutField");
    if (old) old.remove();
  }

  function closeModal() {
    modal.style.display = "none";
  }
  window.onclick = e => { if (e.target === modal) closeModal(); };

  // ================= LIVE SEARCH (TYPE TO FILTER) =================
  const searchInput = document.getElementById('searchInput');
  const tbody = document.getElementById('volTbody');

  // create "no results" row once
  const noRow = document.createElement('tr');
  noRow.id = 'noResultsRow';
  noRow.innerHTML = `<td colspan="6" style="text-align:center; color:gray;">No volunteers found.</td>`;
  noRow.style.display = 'none';
  tbody.appendChild(noRow);

  function normalize(s) {
    return (s ?? '').toString().toLowerCase().trim();
  }

  function filterRows() {
    const q = normalize(searchInput.value);

    // get ONLY real rows (exclude noResultsRow)
    const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.id !== 'noResultsRow');

    let shown = 0;

    rows.forEach(row => {
      const text = normalize(row.innerText); // searches all columns automatically
      const match = q === '' || text.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) shown++;
    });

    // show/hide the "No volunteers found" row
    noRow.style.display = shown === 0 ? '' : 'none';
  }

  // run on every keystroke (instant)
  searchInput.addEventListener('input', filterRows);

  // run once on load (in case there is pre-filled value)
  filterRows();
</script>

</body>
</html>
