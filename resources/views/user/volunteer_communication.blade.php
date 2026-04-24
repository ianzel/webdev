<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Volunteer Communication</title>

  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Joti+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body class="communication-page">
  <!-- NAVBAR -->
  <div class="navbar">
    <span id="menuToggle" class="menu-icon">☰</span>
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
      <li><a href="{{ route('volunteer.communication') }}" class="active"><i class="fa fa-comments"></i><span>Communication</span></a></li>
      <li><a href="{{ route('volunteer.profile') }}"><i class="fa fa-user"></i><span>My Profile</span></a></li>
      <li><a href="{{ route('volunteer.certificates') }}"><i class="fa fa-award"></i><span>Certificates</span></a></li>
    </ul>

    <form action="{{ route('volunteer.logout') }}" method="POST" style="margin:0;">
      @csrf
      <button class="signout" type="submit" onclick="return confirm('Log out?')">Log Out</button>
    </form>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN -->
  <main style="padding: 18px;">
    <section class="page-header">
      <h2>Communication</h2>
    </section>

    <div class="chat-container" style="display:flex; gap:14px;">

      <!-- LEFT -->
      <div class="chat-list" style="width: 320px; background:#fff; border-radius:12px; padding:12px; border:1px solid #eee;">
        <input id="searchInput" type="text" placeholder="🔍 Search chats..."
               style="width:100%; padding:10px 12px; border-radius:10px; border:1px solid #ddd; outline:none;" />

        <ul id="chatList" style="list-style:none; padding:0; margin:12px 0 0 0; max-height: 520px; overflow:auto;">
          <li class="chat-item active"
              id="adminChatItem"
              style="display:flex; align-items:center; gap:10px; padding:10px; border-radius:10px; cursor:pointer; background:#f3f1ff;">
            <span class="avatar" style="width:34px;height:34px;border-radius:50%;background:#6a57ff;color:white;display:flex;align-items:center;justify-content:center;font-weight:800;">
              A
            </span>
            <div style="display:flex; flex-direction:column;">
              <strong style="font-size:14px;">Admin</strong>
              <small style="color:#777;">Support</small>
            </div>
          </li>
        </ul>
      </div>

      <!-- RIGHT -->
      <div class="chat-box" style="flex:1; background:#fff; border-radius:12px; border:1px solid #eee; display:flex; flex-direction:column; overflow:hidden;">

        <div class="chat-header" id="chatHeader"
             style="padding:12px 14px; background:transparent; color:#2b1b57; font-weight:900; border-bottom:1px solid #eee;">
          Admin
        </div>

        <div class="chat-messages" id="chatMessages" style="padding:14px; flex:1; overflow:auto; background:#fafafa;" aria-live="polite"></div>

        <div class="chat-input" style="display:flex; gap:10px; padding:12px; border-top:1px solid #eee;">
          <input id="messageInput" type="text" placeholder="Type a message..." autocomplete="off"
                 style="flex:1; padding:10px 12px; border-radius:10px; border:1px solid #ddd; outline:none;" />
          <button id="sendBtn"
                  style="padding:10px 14px; border-radius:10px; border:none; background:#2b1b57; color:white; font-weight:800; cursor:pointer;">
            Send
          </button>
        </div>

      </div>
    </div>
  </main>

  <script>
    // ===== SIDEBAR =====
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    document.getElementById("menuToggle").onclick = () => {
      sidebar.classList.toggle("active");
      overlay.classList.toggle("show");
    };
    overlay.onclick = () => {
      sidebar.classList.remove("active");
      overlay.classList.remove("show");
    };

    // ===== CHAT =====
    const chatHeader = document.getElementById("chatHeader");
    const chatMessages = document.getElementById("chatMessages");
    const messageInput = document.getElementById("messageInput");
    const sendBtn = document.getElementById("sendBtn");
    const searchInput = document.getElementById("searchInput");
    const adminChatItem = document.getElementById("adminChatItem");

    function escapeHtml(str) {
      return String(str ?? "").replace(/[&<>"']/g, (m) => ({
        "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#039;"
      }[m]));
    }

    // Filter list
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase();
      const name = "admin";
      adminChatItem.style.display = name.includes(q) ? '' : 'none';
    });

    async function loadConversation() {
      try {
        const res = await fetch("{{ route('volunteer.communication.open') }}", {
          headers: { "Accept": "application/json" }
        });
        const data = await res.json();
        if (!data || !Array.isArray(data.messages)) return;
        renderMessages(data.messages);
      } catch (e) {}
    }

    async function updateMessage(id, newText) {
      return fetch(`{{ url('/volunteer/communication/message') }}/${id}`, {
        method: "PUT",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          "Content-Type": "application/json",
          "Accept": "application/json"
        },
        body: JSON.stringify({ message: newText })
      });
    }

    async function deleteMessage(id) {
      return fetch(`{{ url('/volunteer/communication/message') }}/${id}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": "{{ csrf_token() }}",
          "Accept": "application/json"
        }
      });
    }

    function renderMessages(messages) {
      chatMessages.innerHTML = "";

      messages.forEach(msg => {
        const wrap = document.createElement('div');
        wrap.style.marginBottom = "10px";
        wrap.style.display = "flex";
        wrap.style.justifyContent = msg.from_admin ? "flex-start" : "flex-end";

        const bubble = document.createElement('div');
        bubble.style.maxWidth = "68%";
        bubble.style.padding = "10px 12px";
        bubble.style.borderRadius = "12px";
        bubble.style.background = msg.from_admin ? "#ffffff" : "#2b1b57";
        bubble.style.color = msg.from_admin ? "#111" : "#fff";
        bubble.style.border = msg.from_admin ? "1px solid #e6e6e6" : "none";

        // message text
        const textDiv = document.createElement('div');
        textDiv.style.fontWeight = "600";
        textDiv.textContent = msg.message ?? "";

        // date/time
        const timeDiv = document.createElement('div');
        timeDiv.style.fontSize = "12px";
        timeDiv.style.opacity = ".8";
        timeDiv.style.marginTop = "6px";
        timeDiv.textContent = (msg.time ?? "") + (msg.edited ? " (edited)" : "");

        bubble.appendChild(textDiv);
        bubble.appendChild(timeDiv);

        // ✅ ACTIONS BELOW DATE/TIME (ONLY for volunteer messages)
        if (!msg.from_admin) {
          const actions = document.createElement('div');
          actions.style.marginTop = "6px";
          actions.style.display = "flex";
          actions.style.gap = "10px";
          actions.style.justifyContent = "flex-end";

          const editBtn = document.createElement('button');
          editBtn.type = "button";
          editBtn.title = "Edit";
          editBtn.innerHTML = `<i class="fa-solid fa-pen"></i>`;
          editBtn.style.border = "none";
          editBtn.style.background = "transparent";
          editBtn.style.cursor = "pointer";
          editBtn.style.fontSize = "12px";
          editBtn.style.opacity = "0.9";
          editBtn.style.color = "#fff";
          editBtn.onclick = async () => {
            const newText = prompt("Edit your message:", msg.message ?? "");
            if (newText === null) return;
            const trimmed = newText.trim();
            if (!trimmed) return;

            try {
              await updateMessage(msg.id, trimmed);
              await loadConversation();
            } catch (e) {}
          };

          const delBtn = document.createElement('button');
          delBtn.type = "button";
          delBtn.title = "Delete";
          delBtn.innerHTML = `<i class="fa-solid fa-trash"></i>`;
          delBtn.style.border = "none";
          delBtn.style.background = "transparent";
          delBtn.style.cursor = "pointer";
          delBtn.style.fontSize = "12px";
          delBtn.style.opacity = "0.9";
          delBtn.style.color = "#fff";
          delBtn.onclick = async () => {
            if (!confirm("Delete this message?")) return;

            try {
              await deleteMessage(msg.id);
              await loadConversation();
            } catch (e) {}
          };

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
      if (!text) return;

      sendBtn.disabled = true;

      try {
        const res = await fetch("{{ route('volunteer.communication.send') }}", {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json",
            "Accept": "application/json"
          },
          body: JSON.stringify({ message: text })
        });

        const data = await res.json();
        messageInput.value = "";

        if (data && Array.isArray(data.messages)) renderMessages(data.messages);
        else await loadConversation();
      } catch (e) {
      } finally {
        sendBtn.disabled = false;
        messageInput.focus();
      }
    }

    sendBtn.onclick = sendMessage;

    messageInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        sendMessage();
      }
    });

    adminChatItem.addEventListener('click', () => {
      chatHeader.textContent = "Admin";
      messageInput.focus();
      loadConversation();
    });

    loadConversation();
    setInterval(loadConversation, 3000);
  </script>

</body>
</html>
