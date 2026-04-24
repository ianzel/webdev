<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Communication</title>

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
      <li><a href="{{ url('admin/availability') }}"><i class="fa fa-calendar-check"></i>Availability Tracking</a></li>
      <li><a href="{{ url('admin/reports') }}"><i class="fa fa-chart-bar"></i>Reports & Monitoring</a></li>
      <li><a href="{{ url('admin/communication') }}" class="active"><i class="fa fa-comments"></i>Communication</a></li>
    </ul>

    <button class="signout" id="signOutBtn">Log Out</button>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <main style="padding: 18px;">
    <section class="page-header">
      <h1>Communication</h1>
      <p>Message any registered volunteer.</p>
    </section>

    <div class="chat-container" style="display:flex; gap:14px;">

      <!-- LEFT: Volunteer List -->
      <div class="chat-list" style="width: 320px; background:#fff; border-radius:12px; padding:12px; border:1px solid #eee;">
        <input id="searchInput" type="text" placeholder="🔍 Search volunteers..."
               style="width:100%; padding:10px 12px; border-radius:10px; border:1px solid #ddd; outline:none;" />

        <ul id="volList" style="list-style:none; padding:0; margin:12px 0 0 0; max-height: 520px; overflow:auto;">
          @forelse($volunteers as $v)
            <li class="chat-item"
                data-id="{{ $v->id }}"
                data-name="{{ $v->name }}"
                style="display:flex; align-items:center; gap:10px; padding:10px; border-radius:10px; cursor:pointer;">
              <span class="avatar" style="width:34px;height:34px;border-radius:50%;background:#6a57ff;color:white;display:flex;align-items:center;justify-content:center;font-weight:800;">
                {{ strtoupper(substr($v->name, 0, 1)) }}
              </span>
              <div style="display:flex; flex-direction:column;">
                <strong style="font-size:14px;">{{ $v->name }}</strong>
                <small style="color:#777;">{{ $v->email }}</small>
              </div>
            </li>
          @empty
            <li style="padding:10px; color:gray;">No volunteers found.</li>
          @endforelse
        </ul>
      </div>

      <!-- RIGHT: Chat Box -->
      <div class="chat-box" style="flex:1; background:#fff; border-radius:12px; border:1px solid #eee; display:flex; flex-direction:column; overflow:hidden;">

        <!-- HEADER -->
        <div class="chat-header" id="chatHeader"
             style="padding:12px 14px; background:transparent; color:#2b1b57; font-weight:900; border-bottom:1px solid #eee;">
          Select a volunteer to start chatting
        </div>

        <div class="chat-messages" id="chatMessages" style="padding:14px; flex:1; overflow:auto; background:#fafafa;"></div>

        <div class="chat-input" style="display:flex; gap:10px; padding:12px; border-top:1px solid #eee;">
          <input id="messageInput" type="text" placeholder="Type a message..." autocomplete="off" disabled
                 style="flex:1; padding:10px 12px; border-radius:10px; border:1px solid #ddd; outline:none;" />
          <button id="sendBtn" disabled
                  style="padding:10px 14px; border-radius:10px; border:none; background:#2b1b57; color:white; font-weight:800; cursor:pointer;">
            Send
          </button>
        </div>

      </div>
    </div>
  </main>

  <!-- Small toast (no alerts) -->
  <div id="toast" style="position:fixed; bottom:18px; right:18px; background:#111; color:#fff; padding:10px 12px; border-radius:10px; font-size:13px; opacity:0; pointer-events:none; transition:opacity .2s;"></div>

<script>
  // ===== SIDEBAR =====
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
  document.getElementById("signOutBtn").onclick = () => {
    if (confirm("Log out?")) window.location.href = "/admin/login";
  };

  // ===== CHAT =====
  const list = document.getElementById('volList');
  const searchInput = document.getElementById('searchInput');
  const chatHeader = document.getElementById('chatHeader');
  const chatMessages = document.getElementById('chatMessages');
  const messageInput = document.getElementById('messageInput');
  const sendBtn = document.getElementById('sendBtn');

  const toast = document.getElementById('toast');

  let activeVolunteerId = null;

  // edit mode
  let editingMessageId = null;

  function showToast(text) {
    toast.textContent = text;
    toast.style.opacity = "1";
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.style.opacity = "0", 1600);
  }

  function escapeHtml(str) {
    return String(str ?? "").replace(/[&<>"']/g, (m) => ({
      "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#039;"
    }[m]));
  }

  function setActiveRow(id) {
    document.querySelectorAll('#volList .chat-item').forEach(li => {
      li.style.background = (li.dataset.id === String(id)) ? '#f3f1ff' : 'transparent';
    });
  }

  async function openConversation(volunteerId, volunteerName) {
    activeVolunteerId = volunteerId;
    setActiveRow(volunteerId);

    chatHeader.textContent = volunteerName;

    messageInput.disabled = false;
    sendBtn.disabled = false;

    // reset edit mode on switching chat
    editingMessageId = null;
    sendBtn.textContent = "Send";
    messageInput.value = "";

    await loadMessages();
    messageInput.focus();
  }

  async function loadMessages() {
    if (!activeVolunteerId) return;

    try {
      const res = await fetch(`{{ url('admin/communication/open') }}/${activeVolunteerId}`, {
        headers: { "Accept": "application/json" }
      });

      const data = await res.json();
      if (!data || !Array.isArray(data.messages)) return;

      renderMessages(data.messages);
    } catch (e) {}
  }

  function renderMessages(messages) {
    chatMessages.innerHTML = "";

    messages.forEach(msg => {
      const wrap = document.createElement('div');
      wrap.style.marginBottom = "10px";
      wrap.style.display = "flex";
      wrap.style.justifyContent = msg.from_admin ? "flex-end" : "flex-start";

      const bubble = document.createElement('div');
      bubble.style.maxWidth = "68%";
      bubble.style.padding = "10px 12px";
      bubble.style.borderRadius = "12px";
      bubble.style.background = msg.from_admin ? "#2b1b57" : "#ffffff";
      bubble.style.color = msg.from_admin ? "white" : "#111";
      bubble.style.border = msg.from_admin ? "none" : "1px solid #e6e6e6";

      // Message text
      const msgDiv = document.createElement('div');
      msgDiv.style.fontWeight = "600";
      msgDiv.textContent = msg.message ?? "";

      // Date/time
      const timeDiv = document.createElement('div');
      timeDiv.style.fontSize = "12px";
      timeDiv.style.opacity = ".8";
      timeDiv.style.marginTop = "6px";
      const editedTag = msg.edited ? " (edited)" : "";
      timeDiv.textContent = (msg.time ?? "") + editedTag;

      bubble.appendChild(msgDiv);
      bubble.appendChild(timeDiv);

      // ✅ Icons BELOW date/time (admin messages only)
      if (msg.from_admin && msg.id) {
        const actions = document.createElement('div');
        actions.style.marginTop = "6px";
        actions.style.display = "flex";
        actions.style.justifyContent = "flex-end";
        actions.style.gap = "10px";
        actions.style.fontSize = "12px";
        actions.style.opacity = ".9";

        const editBtn = document.createElement('button');
        editBtn.type = "button";
        editBtn.title = "Edit";
        editBtn.innerHTML = `<i class="fa-solid fa-pen"></i>`;
        editBtn.style.background = "transparent";
        editBtn.style.border = "none";
        editBtn.style.color = "#fff";
        editBtn.style.cursor = "pointer";
        editBtn.style.padding = "0";

        const delBtn = document.createElement('button');
        delBtn.type = "button";
        delBtn.title = "Delete";
        delBtn.innerHTML = `<i class="fa-solid fa-trash"></i>`;
        delBtn.style.background = "transparent";
        delBtn.style.border = "none";
        delBtn.style.color = "#fff";
        delBtn.style.cursor = "pointer";
        delBtn.style.padding = "0";

        // EDIT: load text into input, switch to Save mode
        editBtn.addEventListener('click', () => {
          editingMessageId = msg.id;
          messageInput.value = msg.message ?? "";
          sendBtn.textContent = "Save";
          messageInput.focus();
          showToast("Editing message...");
        });

        // DELETE: call backend delete
        delBtn.addEventListener('click', async () => {
          if (!confirm("Delete this message?")) return;

          try {
            const url = `{{ url('admin/communication/message') }}/${msg.id}`;
            const res = await fetch(url, {
              method: "DELETE",
              headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
              }
            });

            if (!res.ok) {
              showToast("Delete failed.");
              return;
            }

            showToast("Message deleted.");
            // if we were editing it, cancel edit mode
            if (editingMessageId === msg.id) {
              editingMessageId = null;
              sendBtn.textContent = "Send";
              messageInput.value = "";
            }

            await loadMessages();
          } catch (e) {
            showToast("Delete failed.");
          }
        });

        actions.appendChild(editBtn);
        actions.appendChild(delBtn);
        bubble.appendChild(actions);
      }

      wrap.appendChild(bubble);
      chatMessages.appendChild(wrap);
    });

    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  async function sendMessage() {
    const text = messageInput.value.trim();
    if (!text || !activeVolunteerId) return;

    sendBtn.disabled = true;

    try {
      // ✅ If editing -> PUT update endpoint
      if (editingMessageId) {
        const url = `{{ url('admin/communication/message') }}/${editingMessageId}`;
        const res = await fetch(url, {
          method: "PUT",
          headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json",
            "Accept": "application/json"
          },
          body: JSON.stringify({ message: text })
        });

        if (!res.ok) {
          showToast("Edit failed.");
          return;
        }

        showToast("Message updated.");
        editingMessageId = null;
        sendBtn.textContent = "Send";
        messageInput.value = "";
        await loadMessages();
        return;
      }

      // ✅ Normal send
      const res = await fetch("{{ route('admin.communication.send') }}", {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          "Content-Type": "application/json",
          "Accept": "application/json"
        },
        body: JSON.stringify({
          volunteer_id: activeVolunteerId,
          message: text
        })
      });

      const data = await res.json();
      messageInput.value = "";

      if (data && Array.isArray(data.messages)) {
        renderMessages(data.messages);
      } else {
        await loadMessages();
      }
    } catch (e) {
    } finally {
      sendBtn.disabled = false;
      messageInput.focus();
    }
  }

  list.addEventListener('click', (e) => {
    const li = e.target.closest('.chat-item');
    if (!li) return;
    openConversation(li.dataset.id, li.dataset.name);
  });

  sendBtn.addEventListener('click', sendMessage);
  messageInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      sendMessage();
    }
  });

  searchInput.addEventListener('input', () => {
    const q = searchInput.value.toLowerCase();
    document.querySelectorAll('#volList .chat-item').forEach(li => {
      const name = (li.dataset.name || '').toLowerCase();
      li.style.display = name.includes(q) ? '' : 'none';
    });
  });

  setInterval(loadMessages, 3000);
</script>

</body>
</html>
