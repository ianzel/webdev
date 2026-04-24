<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Task Assignment</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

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
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i>Dashboard</a></li>
    <li><a href="{{ url('admin/volunteers') }}"><i class="fa fa-user-friends"></i>Manage Volunteers</a></li>
    <li><a href="{{ url('admin/tasks') }}" class="active"><i class="fa fa-tasks"></i>Task Assignment</a></li>
    <li><a href="{{ url('admin/availability') }}"><i class="fa fa-calendar-check"></i>Availability Tracking</a></li>
    <li><a href="{{ url('admin/reports') }}"><i class="fa fa-chart-bar"></i>Reports & Monitoring</a></li>
    <li><a href="{{ url('admin/communication') }}"><i class="fa fa-comments"></i>Communication</a></li>
  </ul>

  <button class="signout" id="signOutBtn">Log Out</button>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN -->
<div class="main">
  <div class="top-row">
    <h2>Task Assignment</h2>
    <div class="controls">
      <input id="searchTask" placeholder="Search tasks..." />
      <button class="add-btn" id="addTaskBtn">+ Assign Task</button>
    </div>
  </div>

  <!-- TABLE -->
  <table id="taskTable">
    <thead>
      <tr>
        <th>Task Title</th>
        <th>Assigned To</th>
        <th>Location</th>
        <th>Priority</th>
        <th>Due Date</th>
        <th>Status</th>
        <th>Proof</th>
        <th>Hours</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody id="taskTbody">
      @forelse ($tasks as $task)
        @php
          $hoursWorked = $task->hours_worked ?? null; // float/decimal
          $hoursApproved = (bool)($task->hours_approved ?? false); // bool
        @endphp

        <tr>
          <td>{{ $task->title }}</td>
          <td>{{ $task->volunteer->name ?? '—' }}</td>
          <td>{{ $task->location }}</td>
          <td>{{ $task->priority }}</td>
          <td>{{ $task->due }}</td>

          <td>
            <span class="status-badge
              @if($task->accepted === null) badge-pending
              @elseif($task->accepted === false) badge-decline
              @elseif($task->progress == 'Completed') badge-completed
              @elseif($task->progress == 'In Progress') badge-inprogress
              @else badge-notstarted @endif">

              {{ $task->accepted === null ? 'Pending' : ($task->accepted ? ($task->progress ?? 'Not Started') : 'Declined') }}
            </span>
          </td>

          <td>
            @if ($task->proof_file)
              <button class="view-proof-btn" onclick="viewProof('{{ $task->id }}')">View Proof</button>
            @else
              <span style="color:gray;">No Proof</span>
            @endif
          </td>

          <!-- HOURS (display + approve button) -->
          <td style="white-space:nowrap;">
            @if(is_null($hoursWorked))
              <span style="color:gray;">—</span>
            @else
              @if($hoursApproved)
                <span class="status-badge badge-completed">Approved ({{ number_format((float)$hoursWorked, 2) }}h)</span>
              @else
                <span class="status-badge badge-pending">Pending ({{ number_format((float)$hoursWorked, 2) }}h)</span>

                <form action="{{ route('tasks.hours.approve', $task->id) }}" method="POST" style="display:inline;">
                  @csrf
                  <button class="accept-btn" type="submit" onclick="return confirm('Approve these hours?')">
                    Approve
                  </button>
                </form>

                <form action="{{ route('tasks.hours.reject', $task->id) }}" method="POST" style="display:inline;">
                  @csrf
                  <button class="decline-btn" type="submit" onclick="return confirm('Reject these hours?')">
                    Reject
                  </button>
                </form>
              @endif
            @endif
          </td>

          <td>
            <!-- EDIT -->
            <button
              class="edit-btn"
              onclick="openEditTask(
                '{{ $task->id }}',
                `{{ $task->title }}`,
                `{{ $task->desc }}`,
                `{{ $task->location }}`,
                `{{ $task->priority }}`,
                `{{ $task->due }}`,
                '{{ $task->volunteer_id }}'
              )"
            >
              <i class="fa fa-edit"></i>
            </button>

            <!-- DELETE -->
            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="delete-btn" onclick="return confirm('Delete this task?');">
                <i class="fa fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" style="text-align:center;color:gray;">No tasks found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- PROOF MODAL -->
<div id="proofModal" class="proof-modal">
  <div class="proof-content">
    <h3>Submitted Proof</h3>
    <div id="proofDetails"></div>
    <button id="closeProofBtn">Close</button>
  </div>
</div>

<!-- ADD / EDIT TASK MODAL -->
<div id="taskModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeModal">&times;</span>

    <h3 id="modalTitle">Assign New Task</h3>

    <form id="taskForm" method="POST" action="{{ route('tasks.store') }}">
      @csrf
      <input type="hidden" name="id" id="taskId">

      <label>Task Title:</label>
      <input type="text" name="title" id="taskTitle" required>

      <label>Description:</label>
      <textarea name="desc" id="taskDesc" required></textarea>

      <label>Assign To:</label>
      <select name="volunteer_id" id="taskVolunteer" required>
        <option disabled selected>Select Volunteer</option>
        @foreach ($volunteers as $vol)
          <option value="{{ $vol->id }}">{{ $vol->name }} ({{ $vol->email }})</option>
        @endforeach
      </select>

      <label>Location:</label>
      <input type="text" name="location" id="taskLocation" placeholder="Enter task location..." required>

      <label>Priority:</label>
      <select name="priority" id="taskPriority" required>
        <option>High</option>
        <option>Medium</option>
        <option>Low</option>
      </select>

      <label>Due Date:</label>
      <input type="date" name="due" id="taskDue" required>

      <button type="submit" id="saveTaskBtn">Save Task</button>
    </form>
  </div>
</div>

<script>
  /* SIDEBAR */
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const signOutBtn = document.getElementById('signOutBtn');

  const modal = document.getElementById("taskModal");
  const form = document.getElementById("taskForm");

  document.getElementById("menuToggle").onclick = () => {
    sidebar.classList.toggle("active");
    overlay.classList.toggle("show");
  };
  overlay.onclick = () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("show");
  };

  /* LOGOUT */
  signOutBtn.onclick = () => {
    if (confirm("Log out?")) window.location.href = "/admin/login";
  };

  /* ADD TASK */
  document.getElementById("addTaskBtn").onclick = () => {
    modal.style.display = "block";
    document.getElementById("modalTitle").textContent = "Assign New Task";
    form.action = "{{ route('tasks.store') }}";

    const oldMethod = document.querySelector("#taskForm input[name='_method']");
    if (oldMethod) oldMethod.remove();

    form.reset();
  };

  /* CLOSE MODAL */
  document.getElementById("closeModal").onclick = () => modal.style.display = "none";
  window.onclick = (e) => { if (e.target === modal) modal.style.display = "none"; };

  /* EDIT TASK */
  function openEditTask(id, title, desc, location, priority, due, volunteerId) {
    modal.style.display = "block";
    document.getElementById("modalTitle").textContent = "Edit Task";
    form.action = "/admin/tasks/" + id;

    const oldMethod = document.querySelector("#taskForm input[name='_method']");
    if (oldMethod) oldMethod.remove();

    let methodInput = document.createElement("input");
    methodInput.type = "hidden";
    methodInput.name = "_method";
    methodInput.value = "PUT";
    form.appendChild(methodInput);

    document.getElementById("taskId").value = id;
    document.getElementById("taskTitle").value = title;
    document.getElementById("taskDesc").value = desc;
    document.getElementById("taskLocation").value = location;
    document.getElementById("taskPriority").value = priority;
    document.getElementById("taskDue").value = due;
    document.getElementById("taskVolunteer").value = volunteerId;
  }

  /* VIEW PROOF */
  function viewProof(taskId) {
    fetch(`/admin/tasks/${taskId}/proof`)
      .then(res => res.text())
      .then(html => {
        document.getElementById("proofDetails").innerHTML = html;
        document.getElementById("proofModal").style.display = "flex";
      });
  }
  document.getElementById("closeProofBtn").onclick = () => {
    document.getElementById("proofModal").style.display = "none";
  };

  // ================= LIVE SEARCH (TYPE TO FILTER TASKS) =================
  const searchTask = document.getElementById('searchTask');
  const taskTbody = document.getElementById('taskTbody');

  const noTaskRow = document.createElement('tr');
  noTaskRow.id = 'noTasksFoundRow';
  noTaskRow.innerHTML = `<td colspan="9" style="text-align:center;color:gray;">No tasks found.</td>`;
  noTaskRow.style.display = 'none';
  taskTbody.appendChild(noTaskRow);

  function normalize(s) {
    return (s ?? '').toString().toLowerCase().trim();
  }

  function filterTasks() {
    const q = normalize(searchTask.value);
    const rows = Array.from(taskTbody.querySelectorAll('tr')).filter(r => r.id !== 'noTasksFoundRow');

    let shown = 0;

    rows.forEach(row => {
      const text = normalize(row.innerText);
      const match = q === '' || text.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) shown++;
    });

    noTaskRow.style.display = shown === 0 ? '' : 'none';
  }

  searchTask.addEventListener('input', filterTasks);
  filterTasks();
</script>

</body>
</html>
