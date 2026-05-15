<?php

require_once 'modelo/alumno.php';
$a= new Alumno();
$a->Nombre = 'Pamela';
$a->Apellido = 'Canelo';
$a->Curso = 'Segundo';
$a->Division = 'Analista';

$a->MostrarAlumno();