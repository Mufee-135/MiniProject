<?php
$ServerName="localhost";
$UserName="root";
$DBPassword="";
$DBName="db_hennahub";

$Con=mysqli_connect($ServerName,$UserName,$DBPassword,$DBName);
if(!$Con)
{
	echo "Connection Failed";
}

?>