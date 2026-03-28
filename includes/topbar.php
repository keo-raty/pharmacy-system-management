<div class="topbar d-flex justify-content-between">
<h5>Build Bright University</h5>
<?php
session_start();
if(isset($_SESSION['fullname'])){
echo("<div>Welcome, " . $_SESSION['fullname'] . "</div>");
}else{
header("Location:login.php");
}
?>
</div>
