<?php

require_once 'modelo/moto.php';
require_once 'modelo/auto.php';

$a= new Auto();
$a->Marca='Fiat';
$a->Modelo= 'Uno';
$a->Color= 'Rosa';

$a->MostrarAuto();

$as= new Auto();
$as->Marca='Corsa';
$as->Modelo= 'Uno';
$as->Color= 'Azul';

$as->MostrarAuto();

$m= new Moto();
$m->Marca='Corven';
$m->Cilindrada='2000';
$m->Color='Gris';
$m->MostrarMoto();