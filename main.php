<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
body { font-family: 'Roboto', sans-serif;background-color: #121212;margin: 0;display: flex;color: #fff; }

.header 
{
    background-color: #1f1f1f;
    padding: 1rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    position: fixed;
    top: 0;
    z-index: 1000;
}

.logo 
{
    font-size: 1.5rem;
    font-weight: bold;
}

.header-right 
{
    display: flex;
    align-items: center;
}

.header-right button 
{
    background: none;
    border: none;
    margin-right: 1rem;
    font-size: 1.2rem;
    cursor: pointer;
    color: #fff;
}

.user-profile 
{
    display: flex;
    align-items: center;
}

.user-profile img 
{
    width: 50px;
    height: 42px;
    border-radius: 50%;
    margin-right: 0.5rem;
}

.sidebar 
{
    width: 250px;
    background-color: #1c1c1c;
    color: #ecf0f1;
    height: 100vh;
    position: fixed;
    top: 60px;
    padding-top: 1rem;
    border-right: 1px solid #333;
}

.nav 
{
    list-style: none;
    padding: 0;
}

.nav-item 
{
    padding: 1rem;
    display: flex;
    align-items: center;
    cursor: pointer;
    transition: background 0.3s;
}

.nav-item:hover,
.nav-item.active 
{
    background-color: #333;
}

.nav-item i 
{
    margin-right: 1rem;
}

.main-content 
{
    margin-left: 250px;
    padding: 2rem;
    width: calc(100% - 250px);
    margin-top: 60px;
    background-color: #1b1b1b;
}

.main-content section 
{
    display: none;
}

.main-content section.active 
{
    display: block;
}

form 
{
    background: #2c2c2c;
    padding: 2rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    border-radius: 8px;
    color: #fff;
}

form h2 
{
    margin-bottom: 1rem;
}

form label 
{
    display: block;
    margin-bottom: 0.5rem;
}

form input,
form select 
{
    width: 100%;
    padding: 0.5rem;
    margin-bottom: 1rem;
    border: 1px solid #555;
    border-radius: 4px;
    background: #333;
    color: #fff;
}

form button 
{
    background-color: #2980b9;
    color: #fff;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

form button:hover {
    background-color: #3498db;
}

.hidden {
    display: none;
}

#responseMessage 
{
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 4px;
    display: none;
}

#responseMessage.success 
{
    background-color: #2ecc71;
    color: black;
}

#responseMessage.error {
    background-color: #e74c3c;
}

#removeSelectedUsersBtn {
    background-color: #e74c3c; /* Red background color */
    color: #fff; /* White text color */
    padding: 0.75rem 1.5rem; /* Padding */
    border: none; /* Remove border */
    border-radius: 4px; /* Add border radius */
    cursor: pointer; /* Change cursor to pointer on hover */
    transition: background-color 0.3s; /* Smooth transition for background color */
}

#removeSelectedUsersBtn:hover {
    background-color: #c0392b; /* Darker red background color on hover */
}

/* Update the table styles */
table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
}

thead {
    background-color: #333;
    color: #fff;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

/* Add hover effect on table rows */
/* Style the header row */
thead th {
    font-weight: bold;
    text-transform: uppercase;
}

/* Add some padding and space to the table */
table {
    margin-top: 20px;
}

/* Add a border radius to the table */
table {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Add some padding to the table body */
tbody {
    padding: 10px;
}

/* Additional CSS for .container and form responsiveness */
.container {
    max-width: 600px;
    margin: 0 auto;
    background: #2c2c2c;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    color: #fff;
}

@media (max-width: 768px) {
    .header, .sidebar, .main-content {
        flex-direction: column;
        align-items: center;
    }

    .sidebar {
        width: 100%;
        position: relative;
        border-right: none;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        margin-top: 120px;
        padding: 1rem;
    }

    form {
        padding: 1rem;
    }
}

.submitForm {
    background-color: #2980b9;
    color: #fff;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

</style>
</head>
<body>
    <header class="header">
        <div class="logo">Admin Dashboard</div>
        <div class="header-right">
            <button class="notification-btn"><i class="fas fa-bell"></i></button>
            <button class="settings-btn"><i class="fas fa-cog"></i></button>
            <div class="user-profile">
                <img src="admin.jpg" alt="User Avatar">
                <span>Admin</span>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </header>

    <aside class="sidebar">
        <nav class="nav">
            <ul>
                <li class="nav-item active" data-section="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</li>
                <li class="nav-item" data-section="add-user"><i class="fas fa-user-plus"></i> Add User</li>
                <li class="nav-item" data-section="remove-user"><i class="fas fa-user-minus"></i> Remove User</li>
                <li class="nav-item" data-section="attendance-management"><i class="fas fa-calendar-check"></i> Attendance Management</li>
                <li class="nav-item" data-section="internal-marks-upload"><i class="fas fa-upload"></i> Internal Marks Upload</li>
                <li class="nav-item" data-section="assignment-management"><i class="fas fa-tasks"></i> Assignment Management</li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <section id="dashboard" class="active">
            <h2>Dashboard</h2>
            <!-- Dashboard widgets and charts -->
        </section>
        <section id="add-user">
            <form id="addStudentForm">
                <h2>Add New User</h2>
                <div class="form-group">
                    <label for="accessLevel">Access Level:</label>
                    <select id="accessLevel" name="accessLevel" onchange="toggleFields()">
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" id="phone_number" name="phone_number" required>
                </div>
                
                <div class="form-group hidden" id="courseGroup">
                    <label for="course">Course Name:</label>
                    <select id="course" name="course">
                        <option value="BCA">BCA</option>
                        <option value="MCA">MCA</option>
                        <option value="BSC">BSC</option>
                        <option value="BBA">BBA</option>
                        <option value="BA">BA</option>
                    </select>
                </div>

                <div class="form-group hidden" id="academicYearGroup">
                    <label for="academicYear">Academic Year:</label>
                    <select id="academicYear" name="academicYear">
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                        <option value="2028">2028</option>
                        <option value="2029">2029</option>
                        <option value="2030">2030</option>
                        <option value="2031">2031</option>
                        <option value="2032">2032</option>
                        <option value="2033">2033</option>
                        <option value="2034">2034</option>
                    </select>
                </div>
                
                <div class="form-group hidden" id="currentSemesterGroup">
                    <label for="currentSemester">Current Semester:</label>
                    <select id="currentSemester" name="currentSemester">
                        <option value="1st_Semester">1st_Semester</option>
                        <option value="2nd_Semester">2nd_Semester</option>
                        <option value="3rd_Semester">3rd_Semester</option>
                        <option value="4th_Semester">4th_Semester</option>
                        <option value="5th_Semester">5th_Semester</option>
                        <option value="6th_Semester">6th_Semester</option>
                    </select>
                </div>

                <button type="submit" class="btn">Submit</button>
                <div id="responseMessage"></div>
            </form>
        </section>


        <!-- Remove user section -->
        <section id="remove-user">
            <h2>Remove User</h2>
            <form id="removeUserForm">
                <div class="form-group">
                    <label for="removeAccessLevel">Access Level:</label>
                    <select id="removeAccessLevel" name="accessLevel" onchange="toggleRemoveUserFields()">
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="removeName">Name:</label>
                    <input type="text" id="removeName" name="name">
                </div>

                <div class="form-group">
                    <label for="removePhoneNumber">Phone Number:</label>
                    <input type="text" id="removePhoneNumber" name="phone_number">
                </div>
                
                <div class="form-group hidden" id="removeCourseGroup">
                    <label for="removeCourse">Course Name:</label>
                    <select id="removeCourse" name="course">                        
                        <option value=""></option>
                        <option value="BCA">BCA</option>
                        <option value="MCA">MCA</option>
                        <option value="BSC">BSC</option>
                        <option value="BBA">BBA</option>
                        <option value="BA">BA</option>
                    </select>
                </div>
                
                <div class="form-group hidden" id="removeAcademicYearGroup">
                    <label for="removeAcademicYear">Academic Year:</label>
                    <select id="removeAcademicYear" name="academicYear">
                        <option value=""></option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                        <option value="2028">2028</option>
                        <option value="2029">2029</option>
                        <option value="2030">2030</option>
                        <option value="2031">2031</option>
                        <option value="2032">2032</option>
                        <option value="2033">2033</option>
                        <option value="2034">2034</option>
                    </select>
                </div>
                <div class="form-group hidden" id="removeCurrentSemesterGroup">
                    <label for="removeCurrentSemester">Current Semester:</label>
                    <select id="removeCurrentSemester" name="currentSemester">
                        <option value=""></option>
                        <option value="1st_Semester">1st_Semester</option>
                        <option value="2nd_Semester">2nd_Semester</option>
                        <option value="3rd_Semester">3rd_Semester</option>
                        <option value="4th_Semester">4th_Semester</option>
                        <option value="5th_Semester">5th_Semester</option>
                        <option value="6th_Semester">6th_Semester</option>
                    </select>
                </div>
                <button type="submit" class="btn" hidden>Remove</button>
                <div id="removeUserResponse"></div>
            </form>

            <table id="userTable">
                <thead>
                    <tr>
                        <th></th> 
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Course</th> 
                        <th>Academic Year</th>
                        <th>Current Semester</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <!-- Table rows will be dynamically added here -->
                </tbody>
            </table>
            
            <BR>
                <center><button id="removeSelectedUsersBtn" class="btn">Remove Selected Users</button></section></center>


        </section>
        




        <!-- Interface to search and remove users -->


        <section id="attendance-management">
            <h2>Attendance Management</h2>
            <!-- Interface to manage attendance records -->
            <!-- A button to mark attendance for everyone in a single click. -->
            <button id="mark_attendance">Mark Attendance</button>

            <div class="filters">
                <label>
                    Name: <input type="text" id="nameFilter">
                </label>
                <label>
                    Date: <input type="date" id="dateFilter">
                </label>
                <label>
                    Status: 
                    <select id="statusFilter">
                        <option value="">All</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                    </select>
                </label>
            </div>
        
            <table id="attendanceTable">
                <thead>
                    <tr>
                        <th>NSB_ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Current Semester</th>
                        <th>Academic Year</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>User Type</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>





        </section>
        <section id="internal-marks-upload">
            <h2>Internal Marks Upload</h2>
            <!-- Upload and manage internal marks -->

            <div class="container">
                <h1>Enter Student Marks</h1>
        
                <label for="studentSelect">Select Student:</label>
                <select id="studentSelect" style=" width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
                border-radius: 4px; background: #333; color: #fff;"> 
                   <!-- <option value="" disabled selected>Select a student</option> -->
                    <?php include 'fetch_students.php';?>
                </select>

                </select>
        
                <label for="termSelect">Select Term:</label>
                <select id="termSelect" style=" width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
                border-radius: 4px; background: #333; color: #fff;">
                    <option value="1st_term">1st Term</option>
                    <option value="2nd_term">2nd Term</option>
                    <option value="3rd_term">3rd Term</option>
                    <option value="4th_term">4th Term</option>
                </select>
        
                <div id="subjects">
                    <div class="subject-entry">
                        <input type="text" class="subjectName" placeholder="Enter Subject Name" style=" width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
                        border-radius: 4px; background: #333; color: #fff;" required/>

                        <input type="text" class="subjectMarks" placeholder="Enter Marks" style=" width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
                        border-radius: 4px; background: #333; color: #fff;"required/>

                     <!--   <center><button type="button" onclick="removeSubjectField(this)" style="background-color: #e74c3c; color: #fff;
                        padding: 0.75rem 0.8rem; border: none; border-radius: 4px; cursor: pointer; 
                        transition: background-color 0.3s;">Remove</button></center> // We need atleast one subject so, let's not keep remove button for a single form. --> 
                    
                    </div>
                </div>

                <BR>
                <center>
                <button id="addSubject" type="button" style="    background-color: #2980b9;
    color: #fff;
    padding: 0.75rem 0.8rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;">Add Another Subject</button>

                <button id="submitForm" type="button" style="    background-color: #2980b9;
    color: #fff;
    padding: 0.75rem 0.8rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;">Submit</button>
            </center>
            </div>

            <BR>
            <CENTER><div id="internal_marks_message"></div></CENTER>


        </section>







        <section id="assignment-management">
            <h2>Assignment Management</h2>
            <!-- Manage assignments, deadlines, and submissions -->

        <form id="assignment_management_form" style= "color:''; box-shadow: none;
    border-radius: 0px;  background: none;
    padding: 0px;";>
        
        <div class="container">
        <center><h2> Upload Assignment </h2></center>

        <label>Select Course:</label>
        <select id="course" name="course" style="width: 90%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
            border-radius: 4px; background: #333; color: #fff;" onchange="fetchSemesters(this.value)" required>
            <option value=""></option required>
            <?php include 'fetch_courses.php';?>
        </select>

        <br>
        
        <label id="Select_Semester_Label">Select Semester: </label>
        <select id="Select_Semester" name="semester" style="width: 90%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555;
            border-radius: 4px; background: #333; color: #fff;" required>
            <option value="" disabled selected>Select a course first</option>
        </select>

        
        <br>
        <label>Title:</label><br>
        <input type="text" id="title" name="title" style="width: 87%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #555; 
            border-radius: 4px; background: #333; color: #fff;" required> 

        <label>Description: </label><br>
        <textarea type="text" id="Assignment_body" name="Assignment_body" style="width: 523px; padding: 0.5rem; margin-bottom: 1rem; 
            border: 1px solid #555; border-radius: 4px; background: #333; color: #fff; height: 150px;" required></textarea>

        <label>Deadline Date:</label>
        <input type="date" id="deadline_date" name="date" required>

        <button type="button" onclick="submitForm()">Submit</button>
        
        <div id="responseMessage"></div>
        
    </div>
    </form>
                
    </div>

        
    <h2> You Can View Assignment Details Using This Form </h2>

    <div id="assignmentList"></div>
    <button id="showAssignmentsBtn">Show Assignments</button>




    </main>

    <script>

    document.querySelectorAll('.nav-item').forEach(item => 
        {
            item.addEventListener('click', () => 
            {
                document.querySelector('.nav-item.active').classList.remove('active');
                item.classList.add('active');
                const sectionId = item.getAttribute('data-section');
                document.querySelector('.main-content section.active').classList.remove('active');
                document.getElementById(sectionId).classList.add('active');
            });
        });

        function toggleFields()
        {
            const accessLevel = document.getElementById('accessLevel').value;
            const courseGroup = document.getElementById('courseGroup');
            const academicYearGroup = document.getElementById('academicYearGroup');
            const currentSemesterGroup = document.getElementById('currentSemesterGroup');
            if (accessLevel === 'student') 
            {
                courseGroup.classList.remove('hidden');
                academicYearGroup.classList.remove('hidden');
                currentSemesterGroup.classList.remove('hidden');
            } 

            else 
            {
                courseGroup.classList.add('hidden');
                academicYearGroup.classList.add('hidden');
                currentSemesterGroup.classList.add('hidden');
            }
        }

        // Call the toggle function in the beginning when the page is loaded. 
        document.addEventListener('DOMContentLoaded', function() 
        {
            toggleFields();
            toggleRemoveUserFields();
        });


    document.getElementById('addStudentForm').addEventListener('submit', function(event) 
        {
            event.preventDefault(); // Prevent the form from submitting the traditional way

            const formData = new FormData(this);

            fetch('Add_User.php', 
            {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const responseMessage = document.getElementById('responseMessage');
                responseMessage.style.display = 'block';
                
                if (data.success) 
                {
                    responseMessage.classList.add('success');
                    responseMessage.classList.remove('error');
                } 
                
                else 
                {
                    responseMessage.classList.add('error');
                    responseMessage.classList.remove('success');
                }

                responseMessage.textContent = data.message;
            })
            .catch(error => 
            {
                const responseMessage = document.getElementById('responseMessage');
                responseMessage.style.display = 'block';
                responseMessage.classList.add('error');
                responseMessage.classList.remove('success');
                responseMessage.textContent = 'An error occurred: ' + error.message;
            });
        });

    document.getElementById('removeUserForm').addEventListener('submit', function(event) 
        {
            event.preventDefault(); // Prevent the form from submitting the traditional way

            const formData = new FormData(this);

            fetch('Remove_User.php', 
            {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => 
            {
                const removeUserResponse = document.getElementById('removeUserResponse');
                removeUserResponse.style.display = 'block';
                if (data.success) 
                {
                    removeUserResponse.classList.add('success');
                    removeUserResponse.classList.remove('error');
                } 
                
                else 
                {
                    removeUserResponse.classList.add('error');
                    removeUserResponse.classList.remove('success');
                }
                removeUserResponse.textContent = data.message;
            })
            .catch(error => 
            {
                const removeUserResponse = document.getElementById('removeUserResponse');
                removeUserResponse.style.display = 'block';
                removeUserResponse.textContent = 'An error occurred: ' + error.message;
            });
        });

        // Add event listener for any future form submissions or interactions
        // Here you can add further form submissions or interactions if needed

        function toggleRemoveUserFields() 
        {
        const removeAccessLevel = document.getElementById('removeAccessLevel').value;
        const removeCourseGroup = document.getElementById('removeCourseGroup');
        const removeAcademicYearGroup = document.getElementById('removeAcademicYearGroup');
        const removeCurrentSemesterGroup = document.getElementById('removeCurrentSemesterGroup');
        if (removeAccessLevel === 'student') 
        {
            removeCourseGroup.classList.remove('hidden');
            removeAcademicYearGroup.classList.remove('hidden');
            removeCurrentSemesterGroup.classList.remove('hidden');
        } 
        
        else
        {
            removeCourseGroup.classList.add('hidden');
            removeAcademicYearGroup.classList.add('hidden');
            removeCurrentSemesterGroup.classList.add('hidden');
        }
    }


document.getElementById('removeUserForm').addEventListener('submit', function(event) 
    {
    event.preventDefault(); // Prevent the form from submitting the traditional way

    const formData = new FormData(this);

    fetch('process_remove_user.php', 
    {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => 
    {
        const removeUserResponse = document.getElementById('removeUserResponse');
        removeUserResponse.style.display = 'block';
        if (data.success) 
        {
            removeUserResponse.classList.add('success');
            removeUserResponse.classList.remove('error');
        } 
        
        else 
        {
            removeUserResponse.classList.add('error');
            removeUserResponse.classList.remove('success');
        }
        removeUserResponse.textContent = data.message;
    })
    .catch(error => 
    {
        const removeUserResponse = document.getElementById('removeUserResponse');
        removeUserResponse.style.display = 'block';
        removeUserResponse.classList.add('error');
        removeUserResponse.classList.remove('success');
        removeUserResponse.textContent = 'An error occurred: ' + error.message;
    });
});


// Add event listener to form inputs
document.querySelectorAll('#removeUserForm input, #removeUserForm select').forEach(input =>
 {
    input.addEventListener('input', function() 
    {
        // Gather form data
        const formData = new FormData(document.getElementById('removeUserForm'));

        // Send AJAX request
        fetch('process_remove_user.php', 
        {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => 
        {
            // Update table with received data
            updateTable(data);

        })
        .catch(error => 
        {
            console.error('Error:', error);
        });

    });
});



function updateTable(data) 
{
    const tableBody = document.getElementById('userTableBody');
    tableBody.innerHTML = '';

    if (data.length === 0) 
    {
        tableBody.innerHTML = '<tr><td colspan="6">No records found.</td></tr>';
    } 
    
    else 
    {
        data.forEach(row => 
        {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><input type="checkbox" class="record-checkbox"></td> <!-- Add checkbox here -->
                <td>${row.ID}</td>
                <td>${row.name}</td>
                <td>${row.phone_number}</td>
                <td>${row.course_name}</td>
                <td>${row.academics_year}</td>
                <td>${row.current_semester}</td>
            `;
            tableBody.appendChild(tr);

            console.log(tr);

        });
    }
}


/* Code to actually remove the users */

document.getElementById('removeSelectedUsersBtn').addEventListener('click', function() 
{
    const selectedUserIds = [];
    document.querySelectorAll('.record-checkbox:checked').forEach(checkbox => 
    {
        selectedUserIds.push(checkbox.closest('tr').querySelector('td:nth-child(2)').textContent); // Assuming the ID is in the second column
    });

    if (selectedUserIds.length === 0) 
    {
        alert('Please select at least one user to remove.');
        return;
    }

    fetch('remove_selected_users.php', 
    {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ user_ids: selectedUserIds })
    })
    .then(response => response.json())
    .then(data => 
    {
        // Handle the response from the server
        if (data.success) 
        {
            // Update UI or show a success message
            alert(data.message); // You can replace this with a more user-friendly UI update
            // Reload the table or update it with the new data if necessary
            // For example, you can call a function to refresh the table:
            fetchAndPopulateTable();
        } 
        
        else 
        {
            // Show an error message or handle the error appropriately
            alert(data.message);
        }
    })
    .catch(error => 
    {
        // Handle any errors that occurred during the fetch operation
        console.error('Error:', error);
    });
});



// JavaScript code for attendance management functionality

// Add event listener to form inputs
document.querySelectorAll('#attendance-management input, #attendance-management select').forEach(input => 
{
    input.addEventListener('input', function() 
    {
        // Gather form data
        const formData = new FormData(document.getElementById('attendance-management'));

        // Send AJAX request
        fetch('update_attendance.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Update table with received data
            updateAttendanceTable(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});

// Function to update the attendance table
function updateAttendanceTable(data) 
{
    // Update the attendance table based on the received data
}


// Function to handle mark attendance button, Record the response in the ouput and alert it.
document.getElementById('mark_attendance').addEventListener('click', function() 
{
            // Create a new XMLHttpRequest object
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'mark_attendance.php', true);

            // Set up a handler for the response
            xhr.onload = function() 
            {
                if (xhr.status === 200) 
                {
                    // Successful response
                    // document.getElementById('output').innerText = xhr.responseText;
                    alert(xhr.responseText);
                } 
                
                else 
                {
                    // Error response
                    // document.getElementById('output').innerText = 'Error: ' + xhr.statusText;
                    alert('Error: ' + xhr.statusText);
                }
            };

            // Handle network errors
            xhr.onerror = function() 
            {
                // document.getElementById('output').innerText = 'Request failed';
                alert('Request failed');
            };

            // Send the request
            xhr.send();
});



// Code for displaying and editing records from the table of attendance.

let attendanceData = [];

// Function to fetch data from JSON file
function fetchData() 
{
    fetch('attendance_data.json')
        .then(response => response.json())
        .then(data => {
            attendanceData = data;
            populateTable(data);
        })
        .catch(error => console.error('Error loading JSON data:', error));
}

// Function to populate the table with data
function populateTable(data) 
{
    const tableBody = document.getElementById('attendanceTable').getElementsByTagName('tbody')[0];
    tableBody.innerHTML = '';

    data.forEach((record, index) => 
    {
        const row = tableBody.insertRow();

        Object.keys(record).forEach(key => 
        {
            const cell = row.insertCell();
            cell.innerText = record[key];
            if (key === 'date') {
                cell.setAttribute('contenteditable', 'true');
                cell.addEventListener('dblclick', (event) => 
                {
                    const input = document.createElement('input');
                    input.type = 'date';
                    input.value = event.target.innerText;
                    input.addEventListener('blur', () => 
                    {
                        record[key] = input.value;
                        updateJSONFile(attendanceData);
                        
                        
                     //   alert(toString(attendanceData));


                        event.target.innerText = input.value;
                    });
                    event.target.innerHTML = '';
                    event.target.appendChild(input);
                    input.focus();
                });
            }

            if (key === 'status') 
            {
                cell.setAttribute('contenteditable', 'true');
                cell.addEventListener('dblclick', (event) => 
                {
                    const select = document.createElement('select');
                    const option1 = document.createElement('option');
                    option1.value = 'Present';
                    option1.text = 'Present';
                    const option2 = document.createElement('option');
                    option2.value = 'Absent';
                    option2.text = 'Absent';
                    select.appendChild(option1);
                    select.appendChild(option2);
                    select.value = event.target.innerText;
                    select.addEventListener('change', () => 
                    {
                        record[key] = select.value;
                        updateJSONFile(attendanceData);
 
                        
function updateJSONFile(updatedData) 
{
    fetch('update_json_endpoint.php', 
    {  // Replace with your actual endpoint
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(updatedData)

        // console.log(updateData);

    })

        .then(response => response.json())
        .then(data => console.log('Updated successfully:', data))
        .catch(error => console.error('Error updating JSON data:', error));
}
        event.target.innerText = select.value;
});
                    event.target.innerHTML = '';
                    event.target.appendChild(select);
                    select.focus();
                });
            }
        });
    });
}

// Function to apply filters and update the table
function applyFilters() 
{
    const nameFilter = document.getElementById('nameFilter').value.toLowerCase();
    const dateFilter = document.getElementById('dateFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    const filteredData = attendanceData.filter(record => {
        return (nameFilter === "" || record.name.toLowerCase().includes(nameFilter)) &&
               (dateFilter === "" || record.date === dateFilter) &&
               (statusFilter === "" || record.status === statusFilter);
    });

    populateTable(filteredData);
}

// Function to update JSON data on the server
function updateJSONFile(updatedData) 
{
    fetch('update_json_endpoint.php', 
    {  // Replace with your actual endpoint
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(updatedData)
    })

        .then(response => response.json())
        .then(data => console.log('Updated successfully:', data))
        .catch(error => console.error('Error updating JSON data:', error));

}

        // Attach event listeners to filter inputs
        document.getElementById('nameFilter').addEventListener('input', applyFilters);
        document.getElementById('dateFilter').addEventListener('input', applyFilters);
        document.getElementById('statusFilter').addEventListener('input', applyFilters);

        // Fetch data on page load
        fetchData();


// Code for adding and removing textboxes in internal marks uploadation field.

document.getElementById('addSubject').addEventListener('click', function() 
{

        const subjectsDiv = document.getElementById('subjects');

        const newSubjectEntry = document.createElement('div');
        newSubjectEntry.className = 'subject-entry';
      

        const subjectNameInput = document.createElement('input');
        subjectNameInput.type = 'text';
        subjectNameInput.className = 'subjectName';
        subjectNameInput.placeholder = 'Enter Subject Name';
        subjectNameInput.style.cssText += 'width: 100%;padding: 0.5rem;margin-bottom: 1rem;border: 1px solid #555;border-radius: 4px;background: #333;color: #fff;';


        const subjectMarksInput = document.createElement('input');
        subjectMarksInput.type = 'text';
        subjectMarksInput.className = 'subjectMarks';
        subjectMarksInput.placeholder = 'Enter Marks';
        subjectMarksInput.style.cssText += 'width: 100%;padding: 0.5rem;margin-bottom: 1rem;border: 1px solid #555;border-radius: 4px;background: #333;color: #fff;';

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.innerText = 'Remove';
        removeButton.style.cssText += 'background-color: #e74c3c; color: #fff;padding: 0.75rem 1.5rem;border: none; border-radius: 4px;cursor: pointer;transition: background-color 0.3s;';
        removeButton.onclick = function() 
        {
            removeSubjectField(removeButton);
        };

        newSubjectEntry.appendChild(subjectNameInput);
        newSubjectEntry.appendChild(subjectMarksInput);
        newSubjectEntry.appendChild(removeButton);
       
        subjectsDiv.appendChild(newSubjectEntry);
       
    });

    function removeSubjectField(button) 
    {
        const subjectEntry = button.parentElement;
        subjectEntry.remove();
    }

    document.getElementById('submitForm').addEventListener('click', function() {
    // Gather all the data and submit it
    const studentSelect = document.getElementById('studentSelect');
    const termSelect = document.getElementById('termSelect');
    const subjects = document.querySelectorAll('.subject-entry');

    const student = studentSelect.value;
    const term = termSelect.value;
    const marks = [];

    subjects.forEach(subject => {
        const subjectName = subject.querySelector('.subjectName').value;
        const subjectMarks = subject.querySelector('.subjectMarks').value;
        marks.push({ subjectName, subjectMarks });
    });

    // Check if any subject name or marks field is empty
    if (marks.some(subject => !subject.subjectName || !subject.subjectMarks)) 
    {
        alert('Subject name and marks are required.');
        return; // Exit the function if any field is empty
    }

    const data = {
        student,
        term,
        marks
    };

    console.log(data);

    // You can now send this data to the server using fetch or any other method
    fetch('write_internal_marks.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.text())
        .then(result => {
            console.log('Response from PHP:', result);
            document.getElementById('internal_marks_message').innerText = result;
            document.getElementById('internal_marks_message').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
        });
});

// To fetch semesters records

function fetchSemesters(course) 
{
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'fetch_semesters.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() 
            {
                if (xhr.status === 200) 
                {
                    document.getElementById('Select_Semester').innerHTML = xhr.responseText;
                }
            };

            xhr.send('course=' + course);
}

// fetchSemesters();
 

// Form of assignment_management
function submitForm() 
{
        var form = document.getElementById('assignment_management_form');
        var formData = new FormData(form);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'Assignment_Management.php', true);
        
        xhr.onload = function() 
        {
            if (xhr.status === 200) 
            {
                alert(xhr.responseText); // Alert the response from the php script!
            }
        };
        xhr.send(formData);
    }



// To view the assignment.
function displayAssignments() 
{
    var assignmentListDiv = document.getElementById('assignmentList');

            // Fetch the assignment JSON file
            fetch('assignment_management.json')
                .then(response => response.json()) // Parse JSON response
                .then(assignments => {
                    // Create a string to hold the HTML for the assignment list
                    var assignmentHTML = '';

                    // Iterate over each assignment and build HTML
                    assignments.forEach(function(assignment, index) 
                    {
                        assignmentHTML += `
                            <div id="assignment-${index}">
                                <h3>Assignment ${index + 1}</h3>
                                <p><strong>Title:</strong> ${assignment.title}</p>
                                <p><strong>Assignment Body:</strong> ${assignment.Assignment_body}</p>
                                <p><strong>Course:</strong> ${assignment.course}</p>
                                <p><strong>Semester:</strong> ${assignment.semester}</p>
                                <p><strong>Students Who Completed The Assignment:</strong> ${assignment.std_completed.join(', ')}</p>
                                <p><strong>Students Pending Review:</strong> ${assignment.review_pending.join(', ')}</p>
                                <p><strong>Submission Date:</strong> ${assignment.submission_date}</p>
                                <button onclick="deleteAssignment(${index})">Delete</button>
                            </div>
                            <hr>
                        `;
                    });

                    // Display the HTML in the assignmentList div
                    assignmentListDiv.innerHTML = assignmentHTML;
                })
                .catch(error => {
                    // Display error message if JSON file couldn't be loaded
                    assignmentListDiv.innerHTML = '<p>Error loading assignment JSON.</p>';
                    console.error('Error loading assignment JSON:', error);
                });
        }

        // Function to delete an assignment
        function deleteAssignment(index) 
        {
            fetch('delete_assignment.php', {
                method: 'POST',
                headers: 
                {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: index })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) 
                {
                    // Re-display the assignments after deletion
                    displayAssignments();
                } 
                else 
                {
                    console.error('Error deleting assignment:', data.error);
                }
            })
            .catch(error => {
                console.error('Error deleting assignment:', error);
            });
        }

        // Add event listener to the showAssignmentsBtn button
        document.getElementById('showAssignmentsBtn').addEventListener('click', displayAssignments);

</script>
</body>
</html>