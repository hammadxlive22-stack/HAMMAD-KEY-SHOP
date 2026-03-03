<?php

$servername = "localhost";
$username = "hammadmy_HAMMAD";
$password = "hammadmy_HAMMAD";
$dbname = "hammadmy_HAMMAD";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>