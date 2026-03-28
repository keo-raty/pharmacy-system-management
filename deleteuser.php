<?php   
    require 'db.php';  
    $userid= $_GET["userid"];  
    $sql = "delete from tbluser where userid=?";  
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("i",$userid);  
    if($stmt->execute() ==true){  
        header("Location:User.php");  
    }else{  
        echo "Error: " . $sql . "<br>" . $conn->error;  
    }  
 ?>  