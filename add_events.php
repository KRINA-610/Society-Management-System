<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Events - Society Management</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      height: 100%;
      background: linear-gradient(to top, #ffe29f,hsl(224, 100.00%, 81.20%));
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
      background:rgb(253, 251, 255);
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
      color: #00bfa5;
    }

    .all-title {
      color: #ffcc00;
    }

    .event-form input,
    .event-form textarea {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      margin-bottom: 15px;
      border: 1px solid #aaa;
      border-radius: 6px;
      font-size: 16px;
    }

    .event-form button {
      width: 100%;
      padding: 14px;
      background-color: #006064;
      color: white;
      border: none;
      font-weight: bold;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .event-form button:hover {
      background-color: #004d4d;
    }

    .event-display ul {
      list-style: none;
      padding: 0;
      background: #f3f3f3;
      padding: 20px;
      border-radius: 8px;
    }

    .event-display li {
      background: #ffffff;
      border-left: 5px solid #ff9800;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
    }

    .event-header {
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      color: #444;
      margin-bottom: 8px;
    }

    .event-header .date {
      font-size: 0.9em;
      color: #777;
    }

    .event-body h3 {
      margin: 5px 0;
      color: #222;
    }

    .event-body p {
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
      <h1>📅 Upcoming Events - Admin Panel</h1>

      <div class="cards-container">
        <div class="card">
          <h2 class="add-title">Add New Event</h2>
          <div class="event-form">
            <form id="eventForm">
              <input type="text" id="eventTitle" placeholder="Enter Event Title" required>
              <textarea id="eventDetails" placeholder="Enter Event Details" required></textarea>
              <input type="date" id="eventDate" required>
              <button type="submit">Add Event</button>
            </form>
          </div>
        </div>

        <div class="card">
          <h2 class="all-title">All Events</h2>
          <div class="event-display">
            <ul id="eventList"></ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const eventForm = document.getElementById('eventForm');
    const eventList = document.getElementById('eventList');

    // Load events from localStorage on page load
    window.addEventListener('load', () => {
      const storedEvents = JSON.parse(localStorage.getItem('events')) || [];
      storedEvents.forEach((event, index) => {
        addEventToDOM(event.title, event.details, event.date, index + 1);
      });
    });

    // Handle form submission
    eventForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const title = document.getElementById('eventTitle').value;
      const details = document.getElementById('eventDetails').value;
      const date = document.getElementById('eventDate').value;

      if (title && details && date) {
        const storedEvents = JSON.parse(localStorage.getItem('events')) || [];
        const event = { title, details, date };
        storedEvents.push(event);
        localStorage.setItem('events', JSON.stringify(storedEvents));

        addEventToDOM(title, details, date, storedEvents.length);
        eventForm.reset();
      }
    });

    // Function to add event to DOM
    function addEventToDOM(title, details, date, index) {
      const li = document.createElement('li');
      li.innerHTML = `
        <div class="event-header">
          <strong>Event #${index}</strong> <span class="date">${date}</span>
        </div>
        <div class="event-body">
          <h3>${title}</h3>
          <p>${details}</p>
        </div>
      `;
      eventList.appendChild(li);
    }
  </script>

</body>
</html>
