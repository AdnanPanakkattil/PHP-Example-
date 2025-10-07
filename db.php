<?php
$conn = new mysqli('localhost','root','','onlineshopdp');
if(!$conn){
    echo "Error!: {$conn->connect_error}";
}
?>