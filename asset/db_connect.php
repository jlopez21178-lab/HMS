<?php

//  server:     remotehost.es 
//  hostname:   remotehost.es
//  database:   dweshoteldb
//  user:       student004 
//  password:   DWES20261014jordi129!
// ftp:        


/*

DROP TABLE IF EXISTS `004_reservation`;
DROP TABLE IF EXISTS `004_category_characteristic`;
DROP TABLE IF EXISTS `004_characteristic`;
DROP TABLE IF EXISTS `004_room`;
DROP TABLE IF EXISTS `004_role`;
DROP TABLE IF EXISTS `004_category`;
DROP TABLE IF EXISTS `004_address`;
DROP TABLE IF EXISTS `004_worker`;
DROP TABLE IF EXISTS `004_customer`;
DROP TABLE IF EXISTS `004_hotel`;

*/

function get_connection(): mysqli
{

  // $localhost = false;
  $localhost = true;

  $conn = mysqli_init();


  if ($localhost) {
    $hostname = "localhost";
    $username = "root";
    $password  = "";
    $database = "hms";
    $port = 3307;
  } else {
    $hostname = "remotehost.es";
    $username = "dwesuser1234";
    $password = "DWES20261014ftp33!";
    $database = "dweshoteldb";
    $port = null;
  }

  // flags necesarias para el buen funcionamiento de la conexion
  $flags = MYSQLI_CLIENT_FOUND_ROWS; //  devuelve el numero de filas que coinciden en vez de las filas afectadas en el UPDATE 
  $socket = null;

  $conn->real_connect($hostname, $username, $password, $database, $port, $socket, $flags);

  $conn->set_charset("utf8mb4");

  if (!$conn)
    echo ("Algo ha salido mal");

  return $conn;
}
