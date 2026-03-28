<!DOCTYPE html>  
<html>  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Edit</title>  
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
            <h5>Edit Form</h5> 
            <?php    
            if(!isset($_POST['btnsubmit'])){  
                require("db.php");  
                $accid = $_GET['accid'];  
                $sql = "SELECT * FROM tblacademic WHERE accid=?;";  
                $stmt = $conn->prepare($sql);  
                $stmt->bind_param("i",$accid);  
                $stmt->execute();  
                $result = $stmt->get_result();  
                if($row=$result->fetch_assoc()){  
            ?>  
            <form method="post"> 
                <div class="col-md-6 mb-3"> 
                    <label class="form-label">Academic</label> 
                    <input type="text" class="form-control" name="academic" value="<?php echo($row['academic']) ?>"> 
                </div>
                 <button type="submit" class="btn btn-success" name="btnsubmit">Save</button> 
                <button type="reset" class="btn btn-secondary">Reset</button> 
            </form> 
            <?php  } } ?>  
 
            <?php    
            if(isset($_POST['btnsubmit'])){  
                    require("db.php");  
                    $accid = $_GET['accid']; 
                    $academic = $_POST["academic"];  
                    $sql = "update tblacademic set academic=? where accid=?;";  
                    $stmt = $conn->prepare($sql);  
                    $stmt->bind_param("si",$academic,$accid);  
                    if($stmt->execute() ==true){ header("Location:Academic.php"); }  
                    else{ echo "Error: " . $sql . "<br>" . $conn->error; }  
            }  
            ?>  
        </div> 
    </div> 
</body>  
</html>