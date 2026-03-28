<!DOCTYPE html>  
<html>  
<head>  
    <meta charset="utf-8">  
    <title>Users</title>  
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
            <?php $text = isset($_POST['txtsearch']) ? $_POST['txtsearch'] : null; ?>  
            <?php $filterby = isset($_POST['filterby']) ? $_POST['filterby'] : null; ?>  
 
            <form method="post">  
                    <input type="radio" name="filterby" id="rbtid" value="userid" <?php echo($filterby=='userid' ? 'checked' : null) ?>>  
                    <label for="rbtid">UserID</label>  
                    <input type="radio" name="filterby" id="rbtfullname" value="fullname" <?php echo($filterby=='fullname' ? 'checked' : null) ?>>  
                    <label for="rbtfullname">FullName</label>  
             
                    <input type="text" name="txtsearch" value="<?php echo($text) ?>">  
                    <input type="submit" name="btnsearch" value="Search" class='btn btn-sm btn-primary'>  
                    <input type="submit" name="btnreset" value="Reset" class='btn btn-sm btn-secondary'>  
            </form>   
 
            <table class="table table-bordered table-hover mt-3">  
                <thead> 
                <tr>  
                    <th>userid</th>  
                    <th>fullname</th> 
                    <th>username</th>  
                    <th>password</th>  
                    <th>Options</th>  
                </tr>
                 </thead> 
                <tbody> 
                <?php    
                    require("db.php");  
                    $sql = "SELECT * FROM tbluser ";  
             
                    //Search  
                    if(isset($_POST["btnsearch"])){  
                        switch($filterby){  
                            case 'userid': $sql .= " where userid=?";   
                                    $stmt = $conn->prepare($sql);  
                                    $stmt->bind_param('s',$text);  
                                    break;  
                                     
                            case 'fullname': $sql .= " WHERE fullname like CONCAT('%',?,'%')";   
                                    $stmt = $conn->prepare($sql);  
                                    $stmt->bind_param('s',$text);  
                                    break;   
                        }  
                    }else{  
                        $stmt = $conn->prepare($sql);  
                    }  
                    $stmt->execute();  
                    $result = $stmt->get_result();  
                    while($row = $result->fetch_assoc()){  
                        echo "<tr>";  
                        echo "<td>" . $row["userid"] . "</td>";  
                        echo "<td>" . $row["fullname"] . "</td>";  
                        echo "<td>" . $row["username"] . "</td>";  
                        echo "<td>" . $row["password"] . "</td>";  
                        echo "<td>   
                                <a href='EditUser.php?userid=" . $row["userid"] . "' class='btn btn-sm btn-warning'>Edit</a> |   
                                <a href='DeleteUser.php?userid=" . $row["userid"] . "' class='btn btn-sm btn-danger'  
                                onclick='return confirm(\"Sure?\");'>Delete</a>  
                            </td>";  
                        echo "</tr>";  
                    }  
                ?>  
                </tbody> 
            </table>  
        <p>  
            <a href="AddUser.php" class="btn btn-sm btn-success">AddNew User</a>   
        </p>  
 
        </div> 
    </div> 
</body>  
</html> 
