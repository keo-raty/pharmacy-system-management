<!DOCTYPE html>  
<html>  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>EditUser</title>  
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
 
      <div class="card-box"> 
            <h5>Edit User Form</h5> 
 
          <?php    
            if(!isset($_POST['btnsubmit'])){  
              require("db.php");  
              $userid = $_GET['userid'];  
              $sql = "SELECT * FROM tbluser WHERE userid=?;";  
              $stmt = $conn->prepare($sql); 
               $stmt->bind_param("i",$userid);  
              $stmt->execute();  
              $result = $stmt->get_result();  
              if($row=$result->fetch_assoc()){  
          ?>  
 
        <form method="post" >  
 
         <div class="col-md-6 mb-3"> 
          <label for="fullname" class="form-label">FullName</label>  
          <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo($row['fullname']) ?>">  
        </div> 
 
         <div class="col-md-6 mb-3"> 
          <label for="username" class="form-label">UserName</label>  
          <input type="text" class="form-control" id="username" name="username" value="<?php echo($row['username']) ?>">  
        </div> 
 
        <div class="col-md-6 mb-3"> 
          <label for="password" class="form-label">Password</label>  
          <input type="password" class="form-control" id="password" name="password">  
        </div> 
 
        <div class="col-md-6 mb-3"> 
          <label for="cpassword" class="form-label">Confirm-Password</label>  
          <input type="password" class="form-control" id="cpassword" name="cpassword">  
        </div> 
 
          <button type="submit" class="btn btn-success" name="btnsubmit">Save</button> 
          <button type="reset" class="btn btn-secondary">Reset</button> 
        </form>  
    <?php  } } ?>  
 <?php    
        if(isset($_POST['btnsubmit'])){  
          require("db.php");  
          $userid = $_GET['userid'];  
          $fullname = $_POST["fullname"];  
          $username = $_POST["username"];  
          $password = $_POST["password"];  
          $cpassword = $_POST["cpassword"];  
          if($password != $cpassword){ die("<p style='color:red;'>password and con-password not match!!</p>"); }  
          $sql = "update tbluser set fullname=?, username=?, password=? where userid=?";  
          $stmt = $conn->prepare($sql);  
          $stmt->bind_param("sssi",$fullname,$username,md5($password),$userid);  
          if($stmt->execute() ==true){  
            header("Location:User.php");  
          }else{  
            echo "Error: " . $sql . "<br>" . $conn->error;  
          }  
        }  
      ?>  
  </div> 
</div> 
 
</body>  
</html>  