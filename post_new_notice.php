<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Notice - Society Management</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      height: 100%;
      overflow-x: hidden;
      background: linear-gradient(to top, #a8dadc, #e9f8f7);
    }

    .overlay {
      min-height: 100vh;
      padding: 40px 0;
    }

    .container {
      width: 90%;
      max-width: 1000px;
      margin: 0 auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .cards-container {
      display: flex;
      gap: 20px;
      justify-content: space-between;
      margin-top: 40px;
      flex-wrap: wrap;
    }

    .card {
      flex: 1;
      padding: 30px;
      border-radius: 12px;
      background:rgb(244, 243, 244);
      color: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    .card h2 {
      margin-bottom: 20px;
      font-size: 1.5rem;
      font-weight: bold;
    }

    .add-title {
      color: #00796b; /* Teal */
    }

    .all-title {
      color: #6a1b9a; /* Purple */
    }

    .notice-form input,
    .notice-form textarea {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      margin-bottom: 15px;
      border: 1px solid #aaa;
      border-radius: 6px;
      font-size: 16px;
    }

    .notice-form button {
      width: 100%;
      padding: 14px;
      background-color: #004d40;
      color: white;
      border: none;
      font-weight: bold;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .notice-form button:hover {
      background-color: #002e26;
    }

    .notice-display ul {
      list-style: none;
      padding: 0;
      background: #f1f1f1;
      padding: 20px;
      border-radius: 8px;
    }

    .notice-display li {
      background: #ffffff;
      border-left: 5px solid #4caf50;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
    }

    .notice-header {
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      color: #444;
      margin-bottom: 8px;
    }

    .notice-header .date {
      font-size: 0.9em;
      color: #777;
    }

    .notice-body h3 {
      margin: 5px 0;
      color: #222;
    }

    .notice-body p {
      margin: 0;
      color: #555;
    }

    @media (max-width: 600px) {
      .cards-container {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <div class="overlay">
    <div class="container">
      <h1>🏢 Society Notice Board - Admin Panel</h1>

      <div class="cards-container">
        <div class="card">
          <h2 class="add-title">Add New Notice</h2>
          <div class="notice-form">
            <form id="noticeForm">
              <input type="text" id="noticeTitle" placeholder="Enter Notice Title" required>
              <textarea id="noticeContent" placeholder="Enter Notice Details" required></textarea>
              <button type="submit">Post Notice</button>
            </form>
          </div>
        </div>

        <div class="card">
          <h2 class="all-title">All Notices</h2>
          <div class="notice-display">
            <ul id="noticeList"></ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  const form = document.getElementById('noticeForm');
  const noticeList = document.getElementById('noticeList');

  // Load existing notices from localStorage on page load
  window.addEventListener('load', () => {
    const stored = JSON.parse(localStorage.getItem('notices')) || [];
    noticeList.innerHTML = '';
    stored.forEach((notice, i) => {
      addNoticeToDOM(notice.title, notice.content, notice.date, i + 1);
    });
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const title = document.getElementById('noticeTitle').value;
    const content = document.getElementById('noticeContent').value;

    // Get current date in readable format
    const now = new Date();
    const date = now.getDate().toString().padStart(2, '0') + '/' +
                 (now.getMonth() + 1).toString().padStart(2, '0') + '/' +
                 now.getFullYear();

    if (title && content) {
      const notice = { title, content, date };

      // Get existing notices or initialize new array
      const stored = JSON.parse(localStorage.getItem('notices')) || [];
      stored.push(notice);
      localStorage.setItem('notices', JSON.stringify(stored));

      // Update UI
      addNoticeToDOM(title, content, date, stored.length);
      form.reset();
    }
  });

  function addNoticeToDOM(title, content, date, index) {
    const li = document.createElement('li');
    li.innerHTML = `
      <div class="notice-header">
        <strong>Notice #${index}</strong> <span class="date">${date}</span>
      </div>
      <div class="notice-body">
        <h3>${title}</h3>
        <p>${content}</p>
      </div>
    `;
    noticeList.appendChild(li);
  }
</script>

</body>
</html>
