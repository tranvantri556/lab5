<?php
	$db = mysqli_connect('localhost', 'root', '', 'my_guitar_shop1');
	if (!$db) {
	    die("Kết nối thất bại: " . mysqli_connect_error());
	}
	mysqli_set_charset($db, 'utf8');
?>
