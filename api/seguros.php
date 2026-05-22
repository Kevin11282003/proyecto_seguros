<?php

header(
"Content-Type: application/json"
);

include "conexion.php";

$input =
json_decode(
file_get_contents(
"php://input"
),
true
);

if(
$_SERVER["REQUEST_METHOD"]
==="GET"
){

$res =
$conn->query(
"SELECT * FROM seguros_card"
);

echo json_encode(
$res->fetch_all(
MYSQLI_ASSOC
)
);

exit;

}

switch(
$input["accion"]
){

case "crear":

$stmt=
$conn->prepare(
"INSERT INTO seguros_card
(titulo,descripcion)
VALUES(?,?)"
);

$stmt->bind_param(
"ss",
$input["titulo"],
$input["descripcion"]
);

$stmt->execute();

break;

case "editar":

$stmt=
$conn->prepare(
"UPDATE seguros_card
SET titulo=?,
descripcion=?
WHERE titulo=?"
);

$stmt->bind_param(
"sss",

$input["nuevoTitulo"],

$input["descripcion"],

$input["titulo"]

);

$stmt->execute();

break;

case "eliminar":

$stmt=
$conn->prepare(
"DELETE
FROM seguros_card
WHERE titulo=?"
);

$stmt->bind_param(
"s",
$input["titulo"]
);

$stmt->execute();

break;

}

echo json_encode(
["ok"=>true]
);