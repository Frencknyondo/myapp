<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - UniMarket</title>
  <link rel="icon" type="image/png" href="/assets/images/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --blue: #3b82f6;
      --blue-dark: #1e40af;
      --blue-light: #93c5fd;
      --bg: #e8f0fe;
      --white: #ffffff;
      --text-dark: #1e293b;
      --text-mid: #475569;
      --text-light: #94a3b8;
      --border: #dbeafe;
      --success: #10b981;
      --danger: #ef4444;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background-color: var(--bg);
      color: var(--text-dark);
      min-height: 100vh;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 20px;
    }

    /* Header */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
      background: var(--white);
      padding: 24px;
      border-radius: 16px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .header h1 {
      font-family: 'Sora', sans-serif;
      font-size: 32px;
      font-weight: 800;
      margin: 0;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .user-info span {
      font-size: 14px;
      color: var(--text-mid);
    }

    .btn-logout {
      padding: 10px 20px;
      background: var(--danger);
      color: var(--white);
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: opacity 0.2s;
    }

    .btn-logout:hover {
      opacity: 0.9;
    }

    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 24px;
      margin-bottom: 32px;
    }

    .stat-card {
      background: var(--white);
      padding: 24px;
      border-radius: 16px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      border-left: 4px solid var(--blue);
    }

    .stat-card.students { border-left-color: #8b5cf6; }
    .stat-card.admins { border-left-color: #ef4444; }
    .stat-card.in-providers { border-left-color: #f59e0b; }
    .stat-card.ex-providers { border-left-color: #10b981; }

    .stat-card h3 {
      font-size: 14px;
      font-weight: 500;
      color: var(--text-mid);
      margin-bottom: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-card .number {
      font-family: 'Sora', sans-serif;
      font-size: 36px;
      font-weight: 800;
      color: var(--text-dark);
    }

    /* Users Section */
    .section {
      background: var(--white);
      padding: 24px;
      border-radius: 16px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .section h2 {
      font-family: 'Sora', sans-serif;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 20px;
    }

    /* Table */
    .table-container {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background-color: #f3f4f6;
    }

    th {
      padding: 12px;
      text-align: left;
      font-weight: 600;
      color: var(--text-mid);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid var(--border);
      font-size: 14px;
    }

    tr:hover {
      background-color: #f9fafb;
    }

    .badge {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .badge.student { background: #e0e7ff; color: #4338ca; }
    .badge.admin { background: #fee2e2; color: #991b1b; }
    .badge.inprovider { background: #fef3c7; color: #92400e; }
    .badge.exprovider { background: #d1fae5; color: #065f46; }

    .loading {
      text-align: center;
      padding: 40px;
      color: var(--text-light);
    }

    .error {
      background: #fee2e2;
      color: #991b1b;
      padding: 16px;
      border-radius: 8px;
      margin-bottom: 16px;
      border-left: 4px solid var(--danger);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        gap: 16px;
        text-align: center;
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .user-info {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

<div class="container">

  <!-- Header -->
  <div class="header">
    <h1>🎯 UniMarket Admin</h1>
    <div class="user-info">
      <div>
        <p style="margin: 0; font-size: 12px; color: var(--text-light);">Logged in as</p>
        <p style="margin: 0; font-weight: 600;" id="userName">Loading...</p>
      </div>
      <button class="btn-logout" onclick="logout()">Logout</button>
    </div>
  </div>

  <!-- Error Message -->
  <div id="errorContainer" style="display: none;"></div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <h3>Total Users</h3>
      <div class="number" id="totalUsers">0</div>
    </div>
    <div class="stat-card students">
      <h3>Students</h3>
      <div class="number" id="studentCount">0</div>
    </div>
    <div class="stat-card admins">
      <h3>Admins</h3>
      <div class="number" id="adminCount">0</div>
    </div>
    <div class="stat-card in-providers">
      <h3>In Providers</h3>
      <div class="number" id="inProviderCount">0</div>
    </div>
    <div class="stat-card ex-providers">
      <h3>Ex Providers</h3>
      <div class="number" id="exProviderCount">0</div>
    </div>
  </div>

  <!-- Users Table -->
  <div class="section">
    <h2>All Users</h2>
    <div id="loadingContainer" class="loading">
      Loading dashboard data...
    </div>
    <div id="tableContainer" style="display: none;">
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody id="usersTableBody">
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script>
  const API_BASE_URL = '/api';

  async function initDashboard() {
    const token = localStorage.getItem('admin_token');
    const user = JSON.parse(localStorage.getItem('admin_user') || '{}');

    if (!token || !user.id) {
      window.location.href = '/admin/login';
      return;
    }

    // Set user name
    document.getElementById('userName').textContent = user.name;

    try {
      // Fetch dashboard data
      const dashResponse = await fetch(`${API_BASE_URL}/admin/dashboard`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        }
      });

      if (!dashResponse.ok) {
        if (dashResponse.status === 401 || dashResponse.status === 403) {
          window.location.href = '/admin/login';
          return;
        }
        throw new Error('Failed to fetch dashboard');
      }

      const dashData = await dashResponse.json();

      // Update stats
      document.getElementById('totalUsers').textContent = dashData.stats.total_users;
      document.getElementById('studentCount').textContent = dashData.stats.students;
      document.getElementById('adminCount').textContent = dashData.stats.admins;
      document.getElementById('inProviderCount').textContent = dashData.stats.inproviders;
      document.getElementById('exProviderCount').textContent = dashData.stats.exproviders;

      // Fetch users
      const usersResponse = await fetch(`${API_BASE_URL}/admin/users`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        }
      });

      if (!usersResponse.ok) {
        throw new Error('Failed to fetch users');
      }

      const usersData = await usersResponse.json();

      // Populate table
      const tbody = document.getElementById('usersTableBody');
      tbody.innerHTML = '';

      usersData.data.forEach(user => {
        const row = document.createElement('tr');
        const joinedDate = new Date(user.created_at).toLocaleDateString();
        
        row.innerHTML = `
          <td>${user.id}</td>
          <td>${user.name}</td>
          <td>${user.email}</td>
          <td><span class="badge ${user.role}">${user.role}</span></td>
          <td>${joinedDate}</td>
        `;
        
        tbody.appendChild(row);
      });

      // Show table, hide loading
      document.getElementById('loadingContainer').style.display = 'none';
      document.getElementById('tableContainer').style.display = 'block';

    } catch (error) {
      console.error('Error:', error);
      const errorContainer = document.getElementById('errorContainer');
      errorContainer.className = 'error';
      errorContainer.textContent = 'Error loading dashboard: ' + error.message;
      errorContainer.style.display = 'block';
      document.getElementById('loadingContainer').style.display = 'none';
    }
  }

  function logout() {
    if (confirm('Are you sure you want to logout?')) {
      localStorage.removeItem('admin_token');
      localStorage.removeItem('admin_user');
      window.location.href = '/admin/login';
    }
  }

  // Initialize on load
  document.addEventListener('DOMContentLoaded', initDashboard);
</script>

</body>
</html>
