<?php 
$Server = "localhost";
$Username = "root";
$Password ="";

$con = mysqli_connect($Server,$Username,$Password);
if(!$con)
{
    die("Connection to this database failed due to ",mysqli_connect_error());

}
 echo "success connected database";
?>