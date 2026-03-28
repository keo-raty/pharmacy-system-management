<!DOCTYPE html>  
<html lang="en">  
<head>  
    <title>Login </title>  
    <link href="styles/bootstrap.min.css" rel="stylesheet"> 
</head>  
 
<body class="bg-light">  
    <div class="container d-flex justify-content-center align-items-center vh-100"> 
        <div class="card shadow p-4" style="width: 350px;"> 
             
            <h3 class="text-center mb-4">Login Here</h3> 
 
            <form method="post"> 
                 
                <div class="mb-3"> 
                    <label for="username" class="form-label">Username</label> 
                    <input type="text" class="form-control" placeholder="Enter UserName" id="username" name="username"> 
                </div> 
 
                <div class="mb-3"> 
                    <label for="password" class="form-label">Password</label> 
                    <input type="password" class="form-control" placeholder="Enter Password" id="password" name="password"> 
                </div> 
 
                <button type="submit" name="submit" class="btn btn-primary w-100">Log In</button> 
 
            </form> 
 <?php  
            if(isset($_POST["submit"])){  
                $u = $_POST['username'];  
                $p = md5($_POST['password']);   
             
                $sql = "SELECT fullname FROM tbluser WHERE username=? AND PASSWORD=?;";  
                require("db.php");  
                $stmt = $conn->prepare($sql);  
                $stmt->bind_param("ss", $u, $p);  
                $stmt->execute();  
                $result = $stmt->get_result();  
                if($row = $result->fetch_assoc()){  
                    session_start();  
                    $_SESSION['fullname'] = $row['fullname']; 
                    header("Location:index.php");  
                }else{  
                    echo("<p style='color:red;'>Invalid username or password!!</p>");  
                }  
            }  
            ?>  
        </div> 
    </div> 
 
 
</body>  
</html>  