<?php

header(
"Content-Type: application/json"
);

include "conexion.php";

if(
$_SERVER["REQUEST_METHOD"]
==="GET"
){

$estado =
$_GET["estado"]
??
"";

$orden =
$_GET["orden"]
??
"ASC";

$sql=
"SELECT *
FROM datos_clientes";

if(
$estado
){

$sql.=
" WHERE estado='"
.$conn->real_escape_string(
$estado
)
."'";

}

$sql.=
" ORDER BY id ".$orden;

$res=
$conn->query(
$sql
);

echo json_encode(
$res->fetch_all(
MYSQLI_ASSOC
)
);

exit;

}

$data=
json_decode(
file_get_contents(
"php://input"
),
true
);

if(
isset(
$data["accion"]
)
&&
$data["accion"]
==="actualizar"
){

$stmt =
$conn->prepare(

"UPDATE
datos_clientes

SET

estado=?

WHERE

id=?"

);

$stmt->bind_param(

"si",

$data["estado"],

$data["id"]

);

$stmt->execute();

echo json_encode([
"ok"=>true
]);

exit;

}