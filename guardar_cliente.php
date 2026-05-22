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
"ok"=>false
]);

exit;

}

$data =
json_decode(
file_get_contents(
"php://input"
),
true
);

$nombre =
trim(
$data["nombre"]
);

$telefono =
trim(
$data["telefono"]
);

$correo =
trim(
$data["correo"]
);

$stmt =
$conn->prepare(

"INSERT INTO datos_clientes
(nombre,telefono,correo)
VALUES (?,?,?)"

);

$stmt->bind_param(

"sss",

$nombre,

$telefono,

$correo

);

if(
$stmt->execute()
){

echo json_encode([
"ok"=>true
]);

}
else{

echo json_encode([

"ok"=>false,

"error"=>
"No fue posible guardar"

]);

}

$stmt->close();

$conn->close();

?>