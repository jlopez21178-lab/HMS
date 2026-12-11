<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");


function get_room(int $room_id)
{

  $conn = get_connection();

  $stmt = $conn->prepare("SELECT room.*, hotel.city, cat.category_code 
                        FROM `004_room` AS room
                        INNER JOIN `004_hotel` AS hotel
                          ON room.hotel_id = hotel.hotel_id
                        INNER JOIN `004_category` AS cat
                          ON room.category_id = cat.category_id
                        WHERE room_id = ?");

  $stmt->bind_param("i", $room_id);
  $stmt->execute();
  $room = $stmt->get_result()->fetch_assoc();
  $conn->close();

  return $room;
}
