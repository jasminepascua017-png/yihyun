<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Company Attendance Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

  <!-- USER LOGIN/REGISTER -->
  <div id="userPage" class="auth-container">
    <div class="auth-box">

      <!-- LOGIN -->
      <div class="form-box" id="loginForm">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST" id="loginFormElement">
          <input type="text" name="username" id="loginUsername" placeholder="username" required>
          <input type="password" name="password" id="loginPassword" placeholder="password" required>
          <button class="btn primary" id="loginBtn" type="submit">Login</button>
        </form>
        <p>Don't have an account? <button id="tabRegister" class="switch-btn" type="button">Sign up</button></p>
        <p class="link" id="goToAdminLogin">Admin Login</p>
      </div>

      <!-- REGISTER -->
      <div class="form-box hidden fade" id="registerForm">
        <h2>REGISTER</h2>
        <form action="register.php" method="POST" id="registerFormElement">
          <input type="text" name="username" id="regUsername" placeholder="username" required>
          <input type="password" name="password" id="regPassword" placeholder="password" required>
          <button class="btn secondary" id="registerBtn" type="submit">Register</button>
        </form>
        <p>Already have an account? <button id="tabLogin" class="switch-btn" type="button">Login</button></p>
      </div>

      <div class="welcome-side" id="userWelcome">
        <h2>HELLO USER!</h2>
      </div>
    </div>
  </div>

  <!-- USER TRACKER -->
  <div id="trackerPage" class="hidden">
    <h2 class="center-text">WORKFORCE ATTENDANCE</h2>
    <p class="center-text">Welcome, <span id="currentUser"></span> 🚀</p>
    <select id="status">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="markBtn">Attendance</button>

    <h3>Your Attendance</h3>
    <table id="attendanceTable">
      <tr><th>Date</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>
    </table>

    <button class="btn danger" id="logoutBtn">Logout</button>
  </div>

  <!-- ADMIN LOGIN -->
  <div id="adminLoginPage" class="auth-container hidden">
    <div class="auth-box">
      <div class="form-box" id="adminForm">
        <h2>ADMIN LOGIN</h2>
        <input type="text" id="adminUsername" placeholder="Admin Username">
        <input type="password" id="adminPassword" placeholder="Admin Password">
        <button class="btn primary" id="adminLoginBtn">Login as Admin</button>
        <p><button id="backToUserLogin" class="switch-btn">Back to User Login</button></p>
      </div>
      <div class="welcome-side admin-welcome">
        <h2>HELLO ADMIN!</h2>
      </div>
    </div>
  </div>

  <!-- para sa admin page -->
  <div id="adminPage" class="hidden">
    <h2>Admin Panel - Employee Attendance</h2>

    <table id="adminTable">
      <tr>
        <th>Employee</th>
        <th>Status</th>
        <th>Date</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
    </table>

    <h3>Set Attendance</h3>
    <select id="attendanceUser"></select>
    <input type="date" id="attendanceDate" value="">
    <select id="attendanceStatus">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="setAttendanceBtn">Set Attendance</button>

    <button class="btn primary" id="viewCountBtn">View Attendance Summary</button>
    <button class="btn danger" id="adminLogout">Logout</button>
  </div>

  <!-- para sa admin summary -->
  <div id="attendanceSummaryPage" class="hidden">
    <div class="summary-header">
      <h2>Admin Attendance Summary</h2>
      <select id="summaryDateFilter"></select>
    </div>
    <table id="summaryTable" class="summary-table">
      <tr>
        <th>Name</th>
        <th>Status</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
      </tr>
    </table>
    <button class="btn danger" id="backToAdminBtn">Back to Admin</button>
  </div>

  <!--  para sa edit popup -->
  <div id="editPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3 id="editPopupText"></h3>
      <div class="popup-actions">
        <button class="approve-btn">Approve</button>
        <button class="unapprove-btn">Unapprove</button>
        <button class="change-date-btn">Change Date</button>
        <button class="cancel-btn">Cancel</button>
      </div>
    </div>
  </div>

  <!-- para sa notif popup -->
  <div id="popup" class="hidden"></div>

  <!-- para sa delete confirmation popup -->
  <div id="deleteConfirmPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3>Are you sure you want to delete this user?</h3>
      <div class="popup-actions">
        <button id="confirmDeleteBtn" class="btn danger">Yes</button>
        <button id="cancelDeleteBtn" class="btn secondary">No</button>
      </div>
    </div>
  </div>

</div>

<script src="script.js"></script>
</body>
</html>



