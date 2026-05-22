<?php

include
"conexion.php";

$id=
$_GET["id"];

$stmt=
$conn->prepare(

"SELECT rutaimg
FROM descripcion_seguros
WHERE id=?"

);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

$res=
$stmt
->get_result()
->fetch_assoc();

if(
$res
){

if(
file_exists(
$res["rutaimg"]
)
){

unlink(
$res["rutaimg"]
);

}

}

$stmt=
$conn->prepare(

"DELETE
FROM descripcion_seguros
WHERE id=?"

);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

echo "ok";