<?php

header(
"Content-Type: application/json"
);

$host =
"sqlXXX.infinityfree.com";

$user =
"USUARIO_DB";

$pass =
"PASSWORD_DB";

$db =
"NOMBRE_DB";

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

die(
json_encode([])
);

}

$sql = "

SELECT
s.titulo

FROM seguros_card s

LEFT JOIN
descripcion_seguros d

ON
s.titulo =
d.titulo

WHERE
d.titulo
IS NULL

ORDER BY
s.titulo

";

$result =
$conn
->query(
$sql
);

$lista =
[];

while(
$fila =
$result
->fetch_assoc()
){

$lista[] =
$fila;

}

echo json_encode(
$lista
);

$conn->close();

?>