<?php

	$hostname = 'localhost';
	$database = 'student';
	$username = 'root';
	$password = '';
    function connect(){
		global $hostname, $database, $username, $password;
		$connection = new MySQLi($hostname,$username,$password,$database);

		if($connection->connect_error){
			echo "Something went wrong, not connected to db";
		}else{
            echo "connected";
			return $connection;
		}
		
	}
    connect();


?>
