<?php 
$con=mysqli_connect("localhost","root","","databaseee");

if($con){
    echo"connection is created";
}

else{
    echo"connection is not created";
}
?>  