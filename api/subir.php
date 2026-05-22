<?php

ini_set(
"display_errors",
1
);

error_reporting(
E_ALL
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

die(
"Error conexión"
);

}

if(
!isset(
$_FILES["imagen"]
)
){

die(
"No llegó imagen"
);

}

$archivo =
$_FILES["imagen"];

$titulo =
trim(
$_POST["titulo"]
);

$descripcion =
trim(
$_POST["descripcion"]
);

if(
empty(
$titulo
)
){

die(
"Seleccione un título"
);

}

$nombre =
time()
.
"_"
.
basename(
$archivo["name"]
);

$carpeta =
"imagenes/";

if(
!is_dir(
$carpeta
)
){

mkdir(
$carpeta,
0777,
true
);

}

$ruta =
$carpeta
.
$nombre;

if(

move_uploaded_file(

$archivo["tmp_name"],

$ruta

)

){

$stmt =

$conn
->prepare(

"

INSERT INTO

descripcion_seguros(

nombreimg,

rutaimg,

titulo,

descripcion

)

VALUES(

?,?,?,?

)

"

);

$stmt
->bind_param(

"ssss",

$nombre,

$ruta,

$titulo,

$descripcion

);

if(
$stmt
->execute()
){

echo
"Subido correctamente";

}
else{

echo
$conn
->error;

}

}
else{

echo
"No se pudo mover imagen";

}

$conn
->close();

?>