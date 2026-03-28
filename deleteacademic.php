<?php   
    require 'db.php';  
    $accid= $_GET["accid"];  
    $sql = "delete from tblacademic where accid=?";  
    $stmt = $conn->prepare($sql);  
    $stmt->bind_param("i",$accid);  
    if($stmt->execute() ==true){  
        header("Location:Academic.php");  
    }else{  
        echo "Error: " . $sql . "<br>" . $conn->error;  
    }  
 ?> 