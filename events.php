<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Society Events</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom, #e0f7fa, #fffde7);
      margin: 0;
      padding: 40px 0;
    }

    .container {
      width: 90%;
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #00796b;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      background: #fff;
      margin-bottom: 15px;
      padding: 20px;
      border-left: 5px solid #009688;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .event-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      color: #555;
      font-weight: bold;
    }

    .event-title {
      font-size: 1.2rem;
      color: #333;
    }

    .event-date {
      font-size: 0.9rem;
      color: #999;
    }

    .event-details {
      color: #555;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🎉 Society Events</h1>
    <ul id="userEventList"></ul>
  </div>

  <script>
    const eventList = document.getElementById('userEventList');
    const events = JSON.parse(localStorage.getItem('events')) || [];

    if (events.length === 0) {
      eventList.innerHTML = '<li>No upcoming events found.</li>';
    } else {
      events.forEach((event, index) => {
        const li = document.createElement('li');
        li.innerHTML = `
          <div class="event-header">
            <span class="event-title">${event.title}</span>
            <span class="event-date">${event.date}</span>
          </div>
          <div class="event-details">${event.details}</div>
        `;
        eventList.appendChild(li);
      });
    }
  </script>
</body>
</html>
