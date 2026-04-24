<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Assigned Tasks</title>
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
      <li><a href="{{ route('volunteer.tasks') }}" class="active"><i class="fa fa-tasks"></i><span>My Tasks</span></a></li>
      <li><a href="{{ route('volunteer.availability') }}"><i class="fa fa-calendar-check"></i><span>My Availability</span></a></li>
      <li><a href="{{ route('volunteer.communication') }}"><i class="fa fa-comments"></i><span>Communication</span></a></li>
      <li><a href="{{ route('volunteer.profile') }}"><i class="fa fa-user"></i><span>Profile</span></a></li>
      <li><a href="{{ route('volunteer.certificates') }}"><i class="fa fa-award"></i><span>Certificates</span></a></li>
    </ul>

    <!-- REAL LOGOUT -->
    <form action="{{ route('volunteer.logout') }}" method="POST">
      @csrf
      <button class="signout" type="submit"
        onclick="return confirm('Are you sure you want to log out?')">
        Log Out
      </button>
    </form>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <div class="main">
    <div class="top-row">
      <h2 class="page-title">My Assigned Tasks</h2>
      <div class="controls">
        <select id="filterProgress">
          <option value="">All Progress</option>
          <option value="Not Started">Not Started</option>
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
          <option value="Declined">Declined</option>
          <option value="Pending">Pending</option>
        </select>
      </div>
    </div>

    {{-- FLASH MESSAGES --}}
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

    <table id="volunteerTaskTable">
      <thead>
        <tr>
          <th>Task Title</th>
          <th>Description</th>
          <th>Location</th>
          <th>Priority</th>
          <th>Due Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
      @forelse($tasks as $task)
        @php
          if (is_null($task->accepted)) {
              $statusText = 'Pending';
          } elseif ($task->accepted === 0 || $task->accepted === false) {
              $statusText = 'Declined';
          } else {
              $statusText = $task->progress ?? 'Not Started';
          }

          $hoursWorked = $task->hours_worked ?? null; // new field
          $hoursApproved = (bool)($task->hours_approved ?? false); // new field
        @endphp

        <tr data-status="{{ $statusText }}">
          <td>{{ $task->title }}</td>
          <td>{{ $task->desc }}</td>
          <td>{{ $task->location }}</td>
          <td>{{ $task->priority }}</td>
          <td>{{ $task->due }}</td>
          <td>{{ $statusText }}</td>

          <td>
            {{-- PENDING → Accept / Decline --}}
            @if(is_null($task->accepted))
              <form action="{{ route('volunteer.tasks.accept', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="accept-btn">Accept</button>
              </form>

              <form action="{{ route('volunteer.tasks.decline', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="decline-btn">Decline</button>
              </form>

            {{-- DECLINED --}}
            @elseif($task->accepted === 0 || $task->accepted === false)
              <span style="color:red;">Declined</span>

            {{-- ACCEPTED --}}
            @else
              <form action="{{ route('volunteer.tasks.progress', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                <select name="progress" class="progressSelect" onchange="this.form.submit()">
                  <option value="Not Started" {{ ($task->progress ?? 'Not Started') === 'Not Started' ? 'selected' : '' }}>Not Started</option>
                  <option value="In Progress" {{ $task->progress === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                  <option value="Completed" {{ $task->progress === 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
              </form>

              {{-- Completed: show proof + hours flow --}}
              @if($task->progress === 'Completed')
                @if($task->proof_file)
                  <span style="color:green;font-weight:bold;margin-left:10px;">Proof Submitted</span>

                  {{-- Hours status --}}
                  @if(!is_null($hoursWorked))
                    @if($hoursApproved)
                      <span style="color:green;font-weight:bold;margin-left:10px;">
                        Hours Approved ({{ number_format((float)$hoursWorked, 2) }}h)
                      </span>
                    @else
                      <span style="color:orange;font-weight:bold;margin-left:10px;">
                        Hours Pending Approval ({{ number_format((float)$hoursWorked, 2) }}h)
                      </span>
                    @endif
                  @endif
                @else
                  <button
                    type="button"
                    class="proof-btn"
                    data-id="{{ $task->id }}"
                    data-title="{{ $task->title }}"
                    onclick="openProofModal(this)">
                    Submit Proof + Hours
                  </button>
                @endif
              @endif
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;color:gray;">No tasks assigned yet.</td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <!-- Proof Modal -->
  <div id="proofModal" class="proof-modal" style="display:none;">
    <div class="proof-content">
      <h3>Submit Proof</h3>
      <p id="proofTaskLabel" style="font-weight:bold;margin-bottom:8px;"></p>

      <form id="proofForm" method="POST" action="" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="task_id" id="proofTaskId">

        <label>Upload your proof (image or PDF):</label>
        <input type="file" name="proof_file" id="proofFile" accept=".jpg,.jpeg,.png,.pdf" required>

        <label style="display:block;margin-top:10px;">Hours Worked:</label>
        <input
          type="number"
          name="hours_worked"
          id="hoursWorked"
          min="0.25"
          max="24"
          step="0.25"
          placeholder="e.g. 2.5"
          required
          style="width:100%;padding:10px;border:1px solid #d3cfff;border-radius:8px;outline:none;margin-bottom:10px;"
        >

        <textarea name="proof_notes" id="proofNotes" placeholder="Optional notes..." rows="3"></textarea>

        <div class="proof-buttons">
          <button type="submit">Submit</button>
          <button type="button" id="closeProof">Cancel</button>
        </div>
      </form>

      <p style="margin-top:10px;color:#777;font-size:13px;">
        Note: Your hours will be marked <b>Pending</b> until an admin approves them.
      </p>
    </div>
  </div>

  <script>
    // ===== SIDEBAR =====
    const sidebar   = document.getElementById('sidebar');
    const overlay   = document.getElementById('overlay');
    const menuToggle= document.getElementById('menuToggle');
    const filterSelect = document.getElementById('filterProgress');

    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('active');
      overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
      sidebar.classList.remove('active');
      overlay.classList.remove('show');
    });

    // ===== FILTER ROWS BY STATUS (Client-side) =====
    filterSelect.addEventListener('change', () => {
      const value = filterSelect.value;
      document.querySelectorAll('#volunteerTaskTable tbody tr').forEach(row => {
        const status = row.getAttribute('data-status');
        row.style.display = (!value || value === status) ? '' : 'none';
      });
    });

    // ===== PROOF MODAL =====
    const proofModal   = document.getElementById('proofModal');
    const proofForm    = document.getElementById('proofForm');
    const proofTaskId  = document.getElementById('proofTaskId');
    const proofTaskLbl = document.getElementById('proofTaskLabel');
    const closeProof   = document.getElementById('closeProof');

    function openProofModal(button) {
      const id    = button.dataset.id;
      const title = button.dataset.title;

      proofTaskId.value = id;
      proofTaskLbl.textContent = title;
      proofForm.action = `{{ url('/volunteer/tasks') }}/${id}/proof`;

      proofModal.style.display = 'flex';
      document.getElementById('hoursWorked').focus();
    }

    closeProof.addEventListener('click', () => {
      proofModal.style.display = 'none';
      proofForm.reset();
    });

    window.addEventListener('click', (e) => {
      if (e.target === proofModal) {
        proofModal.style.display = 'none';
        proofForm.reset();
      }
    });
  </script>
</body>
</html>
