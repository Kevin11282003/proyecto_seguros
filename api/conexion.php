<?php

$conn =
new mysqli(
"sql211.infinityfree.com",
"if0_41987551",
"Zq3lprV713S42G",
"if0_41987551_db_seguros"
);

if(
$conn->connect_error
){

die(
"Error BD"
);

}

$conn->set_charset(
"utf8"
);