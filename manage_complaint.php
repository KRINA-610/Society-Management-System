<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin | Complaint Records</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7ff;
      padding: 50px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 40px;
    }

    .complaints-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    .complaints-table th,
    .complaints-table td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eaeaea;
    }

    .complaints-table th {
      background-color: #4b0082;
      color: white;
    }

    .complaints-table tr:hover {
      background-color: #f1f1f1;
    }

    .status-pending {
      color: orange;
      font-weight: bold;
    }

    .status-resolved {
      color: green;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <h1>🛠️ Complaint Records</h1>
  <table class="complaints-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Subject</th>
        <th>Description</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody id="complaintsTableBody">
      <!-- Complaints will be loaded here -->
    </tbody>
  </table>

  <script>
    const complaints = JSON.parse(localStorage.getItem("complaints")) || [];
    const tableBody = document.getElementById("complaintsTableBody");

    if (complaints.length === 0) {
      tableBody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#888;">No complaints found.</td></tr>`;
    } else {
      complaints.forEach(c => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${c.id}</td>
          <td>${c.subject}</td>
          <td>${c.description}</td>
          <td><span class="status-${c.status.toLowerCase()}">${c.status}</span></td>
          
        `;
        tableBody.appendChild(row);
      });
    }
  </script>

</body>
</html>
