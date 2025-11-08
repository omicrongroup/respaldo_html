<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_dali = "localhost";
$database_dali = "tdali";
$username_dali = "root";
$password_dali = "webzero";
$dali = mysql_pconnect($hostname_dali, $username_dali, $password_dali) or trigger_error(mysql_error(),E_USER_ERROR); 
?>