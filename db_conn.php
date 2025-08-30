<?php

$db_host = "localhost";
$db_name = "contact_management_system";
$db_user = "cms";
$db_pass = "9t5tA-LzxI/Cz(Yy";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (mysqli_connect_error()) {
	echo mysqli_connect_error();
	exit;
}
