<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Profile</title>

  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body class="profile-page">

  <!-- NAVBAR -->
  <div class="navbar">
    <span class="menu-icon" id="menuToggle">☰</span>
    <div class="logo-text">
      <h1>VOLUNTEER MANAGEMENT PLATFORM</h1>
      <img src="{{ asset('image/logo.png') }}" alt="Logo" class="navbar-logo" />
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
      <li><a href="{{ route('volunteer.profile') }}" class="active"><i class="fa fa-user"></i><span>My Profile</span></a></li>
      <li><a href="{{ route('volunteer.certificates') }}"><i class="fa fa-award"></i><span>Certificates</span></a></li>
    </ul>

    <form action="{{ route('volunteer.logout') }}" method="POST" style="margin:0;">
      @csrf
      <button class="signout" type="submit" onclick="return confirm('Log out?')">Log Out</button>
    </form>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <main class="main profile-main">

    <section class="page-header">
      <h2 class="page-title">My Profile</h2>
      <p class="page-subtitle">See my information below.</p>
    </section>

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
      $photo = $volunteer->photo ?? null;
      $avatarUrl = $photo ? asset($photo) : asset('image/default-avatar.png');
      $bio = $volunteer->bio ?? null;
    @endphp

    <div class="profile-card">

      <!-- TOP INFO -->
      <div class="profile-top">
        <div class="avatar-wrap">
          <img class="avatar-img" src="{{ $avatarUrl }}" alt="Avatar">

          <!-- click opens upload modal -->
          <button class="avatar-edit" type="button" id="openPhotoModal" title="Change photo">
            <i class="fa fa-camera"></i>
          </button>
        </div>

        <div class="profile-identity">
          <h3 class="profile-name">{{ $volunteer->name ?? 'Volunteer' }}</h3>

          <div class="profile-lines">
            <div class="info-line">
              <i class="fa fa-envelope"></i>
              <span>{{ $volunteer->email ?? '—' }}</span>
            </div>
            <div class="info-line">
              <i class="fa fa-phone"></i>
              <span>{{ $volunteer->contact ?? '—' }}</span>
            </div>
            <div class="info-line">
              <i class="fa fa-location-dot"></i>
              <span>{{ $volunteer->address ?? '—' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- ABOUT -->
      <div class="about-card">
        <div class="about-title">
          <i class="fa fa-book"></i>
          <span>About Me</span>
        </div>
        <div class="about-body">
          {{ $bio ? $bio : 'No bio added yet.' }}
        </div>
      </div>

      <!-- ACTION BUTTONS -->
      <div class="profile-actions">
        <button type="button" class="pill-btn primary" id="openEditProfile"><i class="fa fa-pen"></i> Edit Profile</button>
        <button type="button" class="pill-btn ghost" id="openEditBio"><i class="fa fa-pen-to-square"></i> Edit Bio</button>
        <button type="button" class="pill-btn ghost" id="openChangePassword"><i class="fa fa-lock"></i> Change Password</button>
        <button type="button" class="pill-btn ghost" id="openEmergency"><i class="fa fa-user-shield"></i> Emergency Contact</button>
      </div>

      <!-- STATS -->
      <div class="profile-stats">
        <div class="stat-box">
          <div class="stat-title">Tasks Completed</div>
          <div class="stat-value">{{ $tasksCompleted ?? 0 }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-title">Events Joined</div>
          <div class="stat-value">{{ $eventsJoined ?? 0 }}</div>
        </div>
      </div>

    </div>
  </main>

  <!-- ===================== MODALS ===================== -->

  <!-- PHOTO MODAL -->
  <div class="modal" id="photoModal" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-head">
        <h3>Change Profile Photo</h3>
        <button class="modal-x" type="button" data-close="photoModal">&times;</button>
      </div>

      <form action="{{ route('volunteer.profile.photo') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="modal-body">
          <label class="modal-label">Choose image (JPG/PNG max 2MB)</label>
          <input type="file" name="photo" accept=".jpg,.jpeg,.png" required>
          <img id="photoPreview" src="{{ $avatarUrl }}" class="photo-preview" alt="Preview">
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary"><i class="fa fa-upload"></i> Upload</button>
          <button type="button" class="btn-ghost" data-close="photoModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- EDIT PROFILE MODAL -->
  <div class="modal" id="editProfileModal" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-head">
        <h3>Edit Profile</h3>
        <button class="modal-x" type="button" data-close="editProfileModal">&times;</button>
      </div>

      <form action="{{ route('volunteer.profile.update') }}" method="POST">
        @csrf
        <div class="modal-body grid2">
          <div>
            <label class="modal-label">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $volunteer->name) }}" required>
          </div>

          <div>
            <label class="modal-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $volunteer->email) }}" required>
          </div>

          <div>
            <label class="modal-label">Contact</label>
            <input type="text" name="contact" value="{{ old('contact', $volunteer->contact) }}">
          </div>

          <div>
            <label class="modal-label">Address</label>
            <input type="text" name="address" value="{{ old('address', $volunteer->address) }}">
          </div>
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Save</button>
          <button type="button" class="btn-ghost" data-close="editProfileModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- EDIT BIO MODAL -->
  <div class="modal" id="editBioModal" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-head">
        <h3>Edit Bio</h3>
        <button class="modal-x" type="button" data-close="editBioModal">&times;</button>
      </div>

      <form action="{{ route('volunteer.profile.bio') }}" method="POST">
        @csrf
        <div class="modal-body">
          <label class="modal-label">Bio</label>
          <textarea name="bio" rows="5" placeholder="Write something about you...">{{ old('bio', $volunteer->bio) }}</textarea>
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Save</button>
          <button type="button" class="btn-ghost" data-close="editBioModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- CHANGE PASSWORD MODAL -->
  <div class="modal" id="passwordModal" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-head">
        <h3>Change Password</h3>
        <button class="modal-x" type="button" data-close="passwordModal">&times;</button>
      </div>

      <form action="{{ route('volunteer.profile.password') }}" method="POST">
        @csrf
        <div class="modal-body">
          <label class="modal-label">Current Password</label>
          <input type="password" name="current_password" required>

          <label class="modal-label">New Password</label>
          <input type="password" name="password" required>

          <label class="modal-label">Confirm New Password</label>
          <input type="password" name="password_confirmation" required>
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Save</button>
          <button type="button" class="btn-ghost" data-close="passwordModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- EMERGENCY CONTACT MODAL -->
  <div class="modal" id="emergencyModal" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-head">
        <h3>Emergency Contact</h3>
        <button class="modal-x" type="button" data-close="emergencyModal">&times;</button>
      </div>

      <form action="{{ route('volunteer.profile.emergency') }}" method="POST">
        @csrf
        <div class="modal-body">
          <label class="modal-label">Contact Name</label>
          <input type="text" name="emergency_name" value="{{ old('emergency_name', $volunteer->emergency_name) }}">

          <label class="modal-label">Contact Phone</label>
          <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $volunteer->emergency_phone) }}">
        </div>

        <div class="modal-actions">
          <button type="submit" class="btn-primary"><i class="fa fa-save"></i> Save</button>
          <button type="button" class="btn-ghost" data-close="emergencyModal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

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

  // ===== MODAL HELPERS =====
  function openModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.classList.add('show');
    m.setAttribute('aria-hidden', 'false');
  }

  function closeModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.classList.remove('show');
    m.setAttribute('aria-hidden', 'true');
  }

  // open buttons
  document.getElementById('openPhotoModal')?.addEventListener('click', () => openModal('photoModal'));
  document.getElementById('openEditProfile')?.addEventListener('click', () => openModal('editProfileModal'));
  document.getElementById('openEditBio')?.addEventListener('click', () => openModal('editBioModal'));
  document.getElementById('openChangePassword')?.addEventListener('click', () => openModal('passwordModal'));
  document.getElementById('openEmergency')?.addEventListener('click', () => openModal('emergencyModal'));

  // close buttons
  document.querySelectorAll('[data-close]').forEach(btn => {
    btn.addEventListener('click', () => closeModal(btn.getAttribute('data-close')));
  });

  // click outside to close
  document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal(modal.id);
    });
  });

  // ESC to close
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal.show').forEach(m => closeModal(m.id));
    }
  });

  // ===== PHOTO PREVIEW =====
  const fileInput = document.querySelector('#photoModal input[name="photo"]');
  const preview = document.getElementById('photoPreview');

  if (fileInput && preview) {
    fileInput.addEventListener('change', () => {
      const f = fileInput.files?.[0];
      if (!f) return;
      const url = URL.createObjectURL(f);
      preview.src = url;
    });
  }

  // If validation errors happened, open a sensible modal automatically (optional)
  @if($errors->any())
    // You can decide which modal to open depending on error fields; leaving closed by default.
  @endif
</script>

</body>
</html>
