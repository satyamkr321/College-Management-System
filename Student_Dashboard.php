<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  
<style>
    body, html 
    {
      height: 100%;
      margin: 0;
      padding: 0; 
      background-color: #ddd;
      display: flex; /* Center the dashboard vertically and horizontally */
      justify-content: center;
      align-items: center;
    }

    .welcome_message 
    {
    position: absolute;
    top: 0;
    left: 0;
    margin: 0;
    padding: 10px;
    color: #2BF025;
    }    

    .dashboard 
    {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      grid-gap: 20px;
      padding: 30px;
      background-color: #ddd;
    }

    .widget 
    {
      background-color: #333333;
      border-radius: 5px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(34, 34, 34);
      display: flex;
      justify-content: center; /* Center the content horizontally */
      align-items: center; /* Center the content vertically */
      text-align: center; /* Center the text horizontally */
      cursor: pointer; /* Change cursor to pointer on hover */
      transition: background-color 0.3s; /* Smooth transition for background color change */
    }

    .widget:hover 
    {
      background-color: #444444; /* Darken background color on hover */
    }

    .widget:active 
    {
      animation: click-animation 0.2s ease; /* Apply animation on click */
    }

    @keyframes click-animation 
    {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); } /* Scale up */
      100% { transform: scale(1); }
    }

    h2 
    {
      margin-top: 0;
      font-size: 20px;
      color: #FFFFFF;
    }
  
  </style>
</head>
<body>

<?php
// Start the session.
session_start();

// Check if the session code exists.
if (!isset($_SESSION["code"]) || $_SESSION["code"] !== "student") 
{
    // Redirect the user to the login page.
    header("Location: index.php");
    exit; // Stop further execution
}
?>

  <div class="welcome_message">
	<h3 style="color: #333333">Welcome, <span style="color: #333333;"><?php echo $_SESSION["name"]; ?></span></h3>
  </div>

  <div class="dashboard">
    <center><img src="logo.png" ></center>
    <BR><BR>

    <div class="widget" onclick="attendance_click_js()">
      <h2>Attendance</h2>
      <!-- Place attendance content here -->
    </div>

    <div class="widget" onclick="internal_marks_click_js()">
      <h2>Internal Marks</h2>
      <!-- Place internal marks updation content here -->
    </div>

    <div class="widget" onclick="assignment_click_js()">
      <h2>Assignment</h2>
      <!-- Place assignment submission content here -->
    </div>

    <div class="widget" onclick="log_out()">
      <h2>Logout</h2>
    </div>

  </div>

  <script>
    function attendance_click_js() 
    {
      var ID = "<?php echo $_SESSION['ID']; ?>";
      window.location.href = 'student_attendance.php?ID=' + ID; // Pass the url via the student session, url.
    }

    function internal_marks_click_js() 
    {

      var ID = "<?php echo $_SESSION['ID']; ?>"; 
      window.location.href = 'student_internal_marks.php?ID=' + ID; // Pass the url via the student session, url.
      
    }

    function assignment_click_js() 
    {
      // Your code for handling click on assignment submission widget
      var ID = "<?php echo $_SESSION['ID']; ?>";
      var name = "<?php echo $_SESSION['name'];?>"
      var course = "<?php echo $_SESSION['course_name'];?>";
      var current_semester = "<?php echo $_SESSION['current_semester'];?>";
      window.location.href = 'student_assignment_submission.php?ID=' + ID + '&name=' + name + '&course=' + course + '&current_semester=' + current_semester;

    }

    function log_out()
    {
      window.location.href = 'logout.php';
    }

  </script>
</body>
</html>
