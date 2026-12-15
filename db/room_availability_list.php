<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");

$error = [];
// GET variables
$date_in = $_GET["date_in"];
$date_out = $_GET["date_out"];

setcookie("date_in", $date_in, time() + 60 * 60 * 24, "/");
setcookie("date_out", $date_out, time() + 60 * 60 * 24, "/");

if (empty($error) && $_SERVER["REQUEST_METHOD"] == "GET") {
  $conn = get_connection();

  $type = "ss";
  $param = [$date_out, $date_in];
  // SQL command
  $sql = "SELECT cat.category_id, cat.category_name, cat.price_night, hotel.hotel_id, hotel.city
          FROM `004_room` as room
          INNER JOIN `004_category` AS cat ON cat.category_id = room.category_id
          INNER JOIN `004_hotel` AS hotel ON hotel.hotel_id = room.hotel_id
          WHERE (room.category_id, room.hotel_id) 
          		NOT IN (SELECT category_given, hotel_id 
                          FROM `004_reservation` AS res 
                          WHERE res.date_in < ? AND res.date_out > ? AND (res.status = 'ongoing' || res.status = 'pendent')
                          GROUP BY category_given, hotel_id
                          HAVING COUNT(*) >= `004_category_count`(category_given, hotel_id))";

  // si hotel_id es -1 significa que el usuario no ha introducido ningun hotel para buscar
  if ($_GET["hotel_id"] != -1) {
    $sql .= " AND hotel.hotel_id = ?";
    $type .= "i";
    $param[] = $_GET["hotel_id"];
  }

  $sql .= " GROUP BY cat.category_id, hotel.hotel_id ORDER BY cat.category_id";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param($type, ...$param);
  $stmt->execute();
  $rooms = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

  $conn->close();
}
