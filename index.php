<?php
// Start the session.
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body 
        {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #222;
            color: #1F1F1F;
        }

        .container {
            max-width: 400px;
            margin: 100px auto 0;
            padding: 20px;
            box-sizing: border-box;
            text-align: center;
            background-color: #333;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .login-form {
            width: 100%;
        }

        .login-form h2 {
            margin-bottom: 20px;
            color: #fff;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #fff;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #444;
            color: #fff;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .signup-link {
            margin-top: 15px;
            color: #fff;
        }

        .signup-link a {
            color: #007bff;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        /* Style for the image */
        img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto 20px; /* Added bottom margin to separate from form */
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="logo.png" alt="Logo">
        <form class="login-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <h2>Login</h2>
            <div class="input-group">
                <label for="username">NSB_ID</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
            <p class="signup-link">Don't have an account? <a href="#">Sign up</a></p>
        </form>
        <?php
        // Make connection with the database.
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "students"; // Default database name

        $conn = new mysqli($servername, $username, $password, $dbname); // Create connection.

        if ($conn->connect_error) 
        { // If connection fails.
            die("Connection with database failed: " . $conn->connect_error);
        }

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") 
        {
            // Retrieve the username and password from the form 
            $username = $_POST["username"];
            $password = $_POST["password"];

            // Create the SQL query
            $sql_query = "SELECT ID,password, access_level FROM data WHERE ID = '$username'";
            $result = $conn->query($sql_query);

            if ($result->num_rows > 0) 
            {
                // Fetch the row
                $row = $result->fetch_assoc();
                if ($password === $row['password']) 
                {
                    $access_level = $row['access_level'];
                    $_SESSION["user"] = $username;
                    
                    if ($access_level === "student") 
                    {
                        // Redirect to the student dashboard
                        echo ("Student login was success!");
                        $_SESSION["code"] = "student";

                        $sql_query2 = "SELECT ID,name,course_name,academics_year, current_semester FROM data WHERE ID = '$username'";
                        $result = $conn->query($sql_query2);
                        $row = $result -> fetch_assoc();

                        $_SESSION["ID"] = $row["ID"];
                        $_SESSION["name"] = $row["name"];
                        $_SESSION["course_name"] = $row["course_name"];
                        $_SESSION["academics_year"] = $row["academics_year"];
                        $_SESSION["current_semester"] = $row["current_semester"];
                        header("Location: Student_Dashboard.php");
                        exit;
                    } 

                    elseif ($access_level === "admin") 
                    {
                        // Redirect to the admin dashboard
                        echo ("Admin login was success!");
                        // header("Location: Admin_Dashboard.php");
                        exit;
                    }
                }
                else
                {    
                    echo "<p style='color: red;'>Authentication Failed! Invalid password.</p>";
                }
            } 
            
            else 
            {
                echo "<p style='color: red;'>Authentication Failed! User not found.</p>";
            }
        }

        $conn->close();
            
        ?>
    </div>
</body>
</html>