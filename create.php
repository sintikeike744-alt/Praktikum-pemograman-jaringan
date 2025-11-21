<?php
$password = "223611011"; //password diisi disini

//proses enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);
//menampilka password_hash
echo $password_hash;