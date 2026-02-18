<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login - UniMarket</title>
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
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #bfdbfe 0%, #60a5fa 50%, #3b82f6 100%);
      font-family: 'DM Sans', sans-serif;
      padding: 20px;
    }

    /* Animated background blobs */
    body::before, body::after {
      content: '';
      position: fixed;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.35;
      pointer-events: none;
      animation: blobFloat 8s ease-in-out infinite alternate;
    }
    body::before {
      width: 500px; height: 500px;
      background: #1d4ed8;
      top: -100px; left: -100px;
    }
    body::after {
      width: 400px; height: 400px;
      background: #93c5fd;
      bottom: -80px; right: -80px;
      animation-delay: 4s;
    }
    @keyframes blobFloat {
      from { transform: translate(0,0) scale(1); }
      to   { transform: translate(30px, 20px) scale(1.08); }
    }

    /* Card */
    .card {
      position: relative;
      z-index: 1;
      display: flex;
      width: 100%;
      max-width: 860px;
      min-height: 480px;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 40px 80px rgba(30,64,175,0.25), 0 0 0 1px rgba(255,255,255,0.2);
      animation: cardIn 0.7s cubic-bezier(0.22,1,0.36,1) both;
    }
    @keyframes cardIn {
      from { opacity: 0; transform: translateY(30px) scale(0.97); }
      to   { opacity: 1; transform: none; }
    }

    /* LEFT PANEL */
    .left {
      flex: 1.1;
      background: linear-gradient(145deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
      padding: 52px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    /* Decorative grid lines */
    .left::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
      background-size: 40px 40px;
    }

    /* Decorative circle */
    .left::after {
      content: '';
      position: absolute;
      width: 300px; height: 300px;
      border-radius: 50%;
      border: 40px solid rgba(255,255,255,0.05);
      bottom: -80px; right: -80px;
    }

    .left-inner {
      position: relative;
      z-index: 1;
    }

    .shield-icon {
      width: 52px; height: 52px;
      background: rgba(255,255,255,0.12);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 28px;
      backdrop-filter: blur(10px);
    }
    .shield-icon svg { width: 28px; height: 28px; }

    .left h1 {
      font-family: 'Sora', sans-serif;
      font-size: 26px;
      font-weight: 800;
      color: #fff;
      line-height: 1.25;
      margin-bottom: 20px;
      letter-spacing: -0.3px;
    }

    .left p {
      font-size: 13.5px;
      color: rgba(255,255,255,0.7);
      line-height: 1.75;
      margin-bottom: 16px;
      font-weight: 300;
    }

    .left p:last-child {
      margin-top: auto;
      font-size: 12px;
      color: rgba(255,255,255,0.4);
      margin-bottom: 0;
      padding-top: 28px;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    /* Secure badge */
    .secure-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 20px;
      padding: 5px 12px;
      font-size: 11px;
      color: #bfdbfe;
      font-weight: 500;
      margin-bottom: 20px;
      letter-spacing: 0.4px;
      backdrop-filter: blur(8px);
    }
    .secure-badge span { width: 6px; height: 6px; border-radius: 50%; background: #34d399; display: inline-block; }

    /* RIGHT PANEL */
    .right {
      flex: 1;
      background: var(--white);
      padding: 52px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right h2 {
      font-family: 'Sora', sans-serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 6px;
      letter-spacing: -0.5px;
    }

    .right .subtitle {
      font-size: 13px;
      color: var(--text-light);
      margin-bottom: 32px;
    }

    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--text-mid);
      margin-bottom: 7px;
      letter-spacing: 0.2px;
    }

    .input-wrap {
      position: relative;
    }
    .input-wrap input {
      width: 100%;
      padding: 12px 16px;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-size: 14px;
      font-family: 'DM Sans', sans-serif;
      color: var(--text-dark);
      background: #f8faff;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .input-wrap input:focus {
      border-color: var(--blue);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
    }
    .input-wrap input::placeholder { color: #b0bec5; }

    .eye-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--blue);
      font-size: 18px;
      line-height: 1;
      padding: 2px;
    }

    .forgot {
      text-align: right;
      margin-top: 6px;
      margin-bottom: 24px;
    }
    .forgot a {
      font-size: 12.5px;
      color: var(--blue);
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.2s;
    }
    .forgot a:hover { opacity: 0.75; }

    .btn-login {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 15px;
      font-weight: 600;
      font-family: 'Sora', sans-serif;
      cursor: pointer;
      letter-spacing: 0.3px;
      box-shadow: 0 6px 20px rgba(37,99,235,0.35);
      transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
    }
    .btn-login:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 28px rgba(37,99,235,0.45);
    }
    .btn-login:active { transform: translateY(0); opacity: 0.92; }

    .error-msg {
      color: #dc2626;
      font-size: 12px;
      margin-top: 4px;
      display: none;
    }

    .error-msg.show {
      display: block;
    }

    /* Responsive */
    @media (max-width: 640px) {
      .card { flex-direction: column; }
      .left { padding: 36px 28px; }
      .right { padding: 36px 28px; }
    }
  </style>
</head>
<body>

<div class="card">

  <!-- LEFT -->
  <div class="left">
    <div class="left-inner">
      <div class="shield-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          <polyline points="9 12 11 14 15 10"/>
        </svg>
      </div>

      <div class="secure-badge">
        <span></span> Secure Access Only
      </div>

      <h1>UniMarket Admin Panel</h1>

      <p>
        Welcome to the administrative dashboard.
        This system allows authorized personnel to manage users,
        monitor transactions, and configure platform settings.
      </p>

      <p>
        Ensure your login credentials are secure and do not share them.
        Unauthorized access attempts are monitored.
      </p>

      <p>© 2026 UniMarket. All rights reserved.</p>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right">
    <h2>Welcome</h2>
    <p class="subtitle">Sign in to your admin account</p>

    <form id="loginForm">
      <div class="form-group">
        <label for="email">Email</label>
        <div class="input-wrap">
          <input type="email" id="email" name="email" placeholder="admin@example.com" required />
        </div>
        <div class="error-msg" id="emailError"></div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input type="password" id="password" name="password" placeholder="••••••••" required />
          <button type="button" class="eye-btn" onclick="togglePassword()" title="Show/Hide">👁</button>
        </div>
        <div class="error-msg" id="passwordError"></div>
      </div>

      <div class="forgot">
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn-login">Login</button>
      <div class="error-msg" id="generalError" style="margin-top: 16px; text-align: center;"></div>
    </form>
  </div>

</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
  }

  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Clear previous errors
    document.getElementById('emailError').classList.remove('show');
    document.getElementById('passwordError').classList.remove('show');
    document.getElementById('generalError').classList.remove('show');

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
      const response = await fetch('/api/admin/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (!response.ok) {
        // Show errors
        if (data.errors) {
          if (data.errors.email) {
            document.getElementById('emailError').textContent = data.errors.email[0];
            document.getElementById('emailError').classList.add('show');
          }
          if (data.errors.password) {
            document.getElementById('passwordError').textContent = data.errors.password[0];
            document.getElementById('passwordError').classList.add('show');
          }
        } else if (data.message) {
          document.getElementById('generalError').textContent = data.message;
          document.getElementById('generalError').classList.add('show');
        }
        return;
      }

      // Success - store token and redirect
      localStorage.setItem('admin_token', data.access_token);
      localStorage.setItem('admin_user', JSON.stringify(data.user));
      
      // Redirect to dashboard
      window.location.href = '/admin/dashboard';

    } catch (error) {
      document.getElementById('generalError').textContent = 'An error occurred. Please try again.';
      document.getElementById('generalError').classList.add('show');
      console.error('Login error:', error);
    }
  });
</script>

</body>
</html>
