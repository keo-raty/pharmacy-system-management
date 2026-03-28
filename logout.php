<?php   
    //delete session  
    session_start();  
    unset($_SESSION['fullname']);   
    header("Location:login.php");  
?> 
 
 
11- បង្ក ើត PHP File: Index.php ងៅក្ន ុ្ Folder Practice10 
 
<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Home</title>  
    <!-- Bootstrap --> 
    <link href="styles/bootstrap.min.css" rel="stylesheet"> 
    <link href="styles/layout.css" rel="stylesheet"> 
</head> 
 
 
<body>  
 <!-- Sidebar --> 
    <?php include("includes/Sidebar.php"); ?> 
 
    <!-- Main Content --> 
    <div class="main"> 
 
        <!-- Topbar --> 
        <?php include("includes/Topbar.php"); ?> 
         
        <!-- Cards --> 
        <?php include("includes/Statistic.php"); ?> 
        <div class="row"> 
            <div class="col-md-3"> 
                <div class="card-box"> 
                    <h6>Users</h6> 
                    <h3><?php echo(countUser($conn)); ?></h3> 
                </div> 
            </div> 
 
            <div class="col-md-3"> 
                <div class="card-box"> 
                    <h6>Academic</h6> 
                    <h3>?</h3> 
                </div> 
            </div> 
 
            <div class="col-md-3"> 
                <div class="card-box"> 
                    <h6>Skill</h6> 
                    <h3>?</h3> 
                </div> 
            </div> 
 <div class="col-md-3"> 
                <div class="card-box"> 
                    <h6>Register</h6> 
                    <h3>?</h3> 
                </div> 
            </div> 
        </div> 
 
    </div> 
 
</body>  
</html> 
