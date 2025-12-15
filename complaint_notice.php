<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints & Notices</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            color: #333;
            padding: 50px;
            transition: background-color 0.3s ease;
        }

        h1, h2, h3 {
            color: #4b0082;
            font-weight: 600;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h2 {
            font-size: 32px;
            margin-bottom: 30px;
        }

        h3 {
            font-size: 24px;
            margin-top: 30px;
        }

        /* Button Styles */
        button {
            padding: 15px 30px;
            background-color: #4b0082;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        button:hover {
            background-color: #6a0dad;
            transform: translateY(-5px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.5s;
        }

        .modal-content {
            background-color: #fff;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            width: 40%;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            animation: slideUp 0.5s ease;
        }

        .modal-close {
            font-size: 24px;
            cursor: pointer;
            color: #aaa;
            position: absolute;
            top: 10px;
            right: 20px;
        }

        .modal-close:hover {
            color: #333;
        }

        /* Animation for Modal */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Complaint Form Styles */
        .complaint-form input,
        .complaint-form textarea {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .complaint-form input:focus,
        .complaint-form textarea:focus {
            border-color: #4b0082;
            box-shadow: 0 0 8px rgba(75, 0, 130, 0.3);
        }

        .complaint-form button {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            background-color: #4b0082;
            color: white;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .complaint-form button:hover {
            background-color: #6a0dad;
            transform: scale(1.05);
        }

        /* Flexbox for Aligning Form and Complaints */
        .content {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .complaint-form-container,
        .complaints-container {
            width: 48%;
        }

        /* Complaint Cards */
        .complaint-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .complaint-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInCard 0.7s ease;
        }

        .complaint-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .complaint-card h3 {
            margin-bottom: 10px;
            font-size: 22px;
            color: #4b0082;
        }

        .complaint-card p {
            color: #555;
            font-size: 16px;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-resolved {
            color: green;
            font-weight: bold;
        }

        .status-view {
            color: red;
            font-weight: bold;
        }

        /* Notices Section */
        .notice-section {
            margin-top: 50px;
        }

        .notice-card {
            background-color: #eaf7ff;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 5px solid #4b0082;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .notice-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .notice-card h4 {
            font-size: 20px;
            color: #4b0082;
            margin-bottom: 15px;
        }

        .notice-card p {
            color: #666;
            font-size: 16px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-content {
                width: 80%;
            }

            .complaint-cards {
                grid-template-columns: 1fr;
            }

            .content {
                flex-direction: column;
            }

            .complaint-form-container,
            .complaints-container {
                width: 100%;
            }
        }

        /* Animation for Complaint Cards */
        @keyframes fadeInCard {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f9f8;
    }

    .container {
      width: 90%;
      max-width: 900px;
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    h1 {
      text-align: center;
      color: #004d40;
      margin-bottom: 30px;
    }

    .notice {
      background: #ffffff;
      border-left: 5px solid #4caf50;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .notice h2 {
      margin: 0 0 10px;
      color: #222;
    }

    .notice p {
      margin: 0;
      color: #555;
    }

    .date {
      font-size: 0.9em;
      color: #777;
      text-align: right;
      margin-top: 10px;
    }
    </style>
</head>

<body>

    <div class="content">
        <!-- Complaint Form Section -->
        <div class="complaint-form-container">
            <h2>Submit a Complaint</h2>
            <div class="complaint-form">
                <form id="complaintForm">
                    <input type="text" id="complaintSubject" placeholder="Subject" required>
                    <textarea id="complaintDescription" rows="4" placeholder="Describe your complaint..." required></textarea>
                    <button type="submit">Submit Complaint</button>
                </form>
            </div>
        </div>

        <!-- Complaints Section -->
        <div class="complaints-container">
            <h2>Previous Complaints</h2>
            <div class="complaint-cards" id="complaintsCards">
                <!-- Complaints will be dynamically inserted here -->
            </div>
        </div>
    </div>

     <!-- Main Content -->
  <div class="container">
    <h1>📢 Resident Notices</h1>
    <div id="noticeBoard"></div>
  </div>

   
    <script>
    // Load complaints from localStorage or initialize empty array
    const complaints = JSON.parse(localStorage.getItem("complaints")) || [];

    // Function to render complaints on the page
    function loadComplaints() {
        const cardsContainer = document.getElementById('complaintsCards');
        cardsContainer.innerHTML = ''; // Clear previous cards

        complaints.forEach(complaint => {
            const card = document.createElement('div');
            card.classList.add('complaint-card');
            card.innerHTML = `
                <h3>${complaint.subject}</h3>
                <p><strong>Status:</strong> <span class="status-${complaint.status.toLowerCase()}">${complaint.status}</span></p>
                <p><strong>Description:</strong> ${complaint.description}</p>
            `;
            cardsContainer.appendChild(card);
        });
    }

    // Form submission handler
    document.getElementById('complaintForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const subject = document.getElementById('complaintSubject').value.trim();
        const description = document.getElementById('complaintDescription').value.trim();

        if (!subject || !description) {
            alert("Please fill in both subject and description.");
            return;
        }

        const newComplaint = {
            id: `C00${complaints.length + 1}`,
            subject: subject,
            status: 'Pending',
            description: description
        };

        complaints.push(newComplaint); // Add to array
        localStorage.setItem("complaints", JSON.stringify(complaints)); // Save to localStorage

        loadComplaints(); // Refresh the UI
        document.getElementById('complaintForm').reset(); // Clear form
    });

    // Load complaints when page is ready
    window.onload = function () {
        loadComplaints();
    };

    const noticeBoard = document.getElementById('noticeBoard');
    const storedNotices = JSON.parse(localStorage.getItem('notices'));
    if (storedNotices && storedNotices.length > 0) {
  storedNotices.forEach(notice => {
    const div = document.createElement('div');
    div.className = 'notice';
    div.innerHTML = `
      <h2>${notice.title}</h2>
      <p>${notice.content}</p>
      <div class="date">📅 ${notice.date}</div>
    `;
    noticeBoard.appendChild(div);
  });
}

</script>


</body>

</html>
