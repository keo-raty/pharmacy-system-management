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
             <h5>Academic List</h5> 
 
            <table class="table table-bordered table-hover mt-3">  
                <thead> 
                <tr>  
                    <th>accid</th>  
                    <th>academic</th> 
                    <th>Options</th>  
                </tr>  
                </thead> 
                <tbody> 
                <?php    
                    require("db.php");  
                    $sql = "SELECT * FROM tblacademic";  
                    $stmt = $conn->prepare($sql);  
                    $stmt->execute();  
                    $result = $stmt->get_result();  
                    while($row = $result->fetch_assoc()){ 
                         echo "<tr>";  
                        echo "<td>" . $row["accid"] . "</td>";  
                        echo "<td>" . $row["academic"] . "</td>";  
                        echo "<td>   
                                <a href='EditAcademic.php?accid=" . $row["accid"] . "' class='btn btn-sm btn-warning'>Edit</a> |   
                               <a href='DeleteAcademic.php?accid=" . $row["accid"] . "' class='btn btn-sm btn-danger'  
                               onclick='return confirm(\"Sure?\");'>Delete</a>  
                            </td>";  
                        echo "</tr>";  
                    }  
                ?>  
                </tbody> 
            </table>  
        <p>  
            <a href="AddAcademic.php" class="btn btn-sm btn-success">AddNew</a>   
        </p>  
 
        </div> 
    </div> 
</body>  
</html> 