<?php

header(
"Content-Type: application/json"
);

include
"conexion.php";

$res=
$conn->query(

"SELECT *
FROM descripcion_seguros"

);

echo json_encode(

$res->fetch_all(
MYSQLI_ASSOC
)

);