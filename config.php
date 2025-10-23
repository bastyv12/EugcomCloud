<?php
//$con = mysqli_connect("localhost","root","","eugcomcloud");
$con = mysqli_connect("190.151.107.22","eugbiometrico","admin2510","EugVentas");
//$con = mysqli_connect("192.168.0.10","root","admin1025","gisystem");
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error() ." | Seems like you haven't created the DATABASE with an exact name";
  }
?>