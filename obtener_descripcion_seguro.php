<?php

header(
"Content-Type: application/json"
);

$host =
"sql211.infinityfree.com";

$user =
"if0_41987551";

$pass =
"Zq3lprV713S42G";

$db =
"if0_41987551_db_seguros";

$conn =
new mysqli(
$host,
$user,
$pass,
$db
);

if(
$conn->connect_error
){

echo json_encode([
"error"=>
"conexion"
]);

exit;

}

$titulo =
$_GET[
"titulo"
]
?? "";

$stmt =

$conn->prepare(

"

SELECT

titulo,

rutaimg,

descripcion

FROM descripcion_seguros

WHERE titulo=?

LIMIT 1

"

);

$stmt->bind_param(
"s",
$titulo
);

$stmt->execute();

$res =
$stmt
->get_result();

if(
$res->num_rows
===0
){

echo json_encode([
"error"=>
"no encontrado"
]);

exit;

}

echo json_encode(

$res
->fetch_assoc()

);

$stmt->close();

$conn->close();

?>