<?php

error_reporting(E_ALL);
ini_set("display_errors",1);

header("Content-Type: application/json; charset=UTF-8");

$conn =
new mysqli(
"sql211.infinityfree.com",
"if0_41987551",
"Zq3lprV713S42G",
"if0_41987551_db_seguros"
);

$conn->set_charset(
"utf8mb4"
);

$sql =
"SELECT titulo, descripcion
FROM seguros_card";

$resultado =
$conn->query($sql);

if(!$resultado){

die(
json_encode([
"sql"=>$conn->error
])
);

}

$seguros=[];

while(
$fila=
$resultado->fetch_assoc()
){

foreach(
$fila as $k=>$v
){

$fila[$k]=
mb_convert_encoding(
$v,
"UTF-8",
"UTF-8"
);

}

$seguros[]=
$fila;

}

$json =
json_encode(
$seguros,
JSON_UNESCAPED_UNICODE
);

if(
$json===false
){

die(
json_encode([
"json_error"=>
json_last_error_msg()
])
);

}

echo $json;

$conn->close();