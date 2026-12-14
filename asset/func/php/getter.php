<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");

function get_available_room(int $category_id, string $date_in, string $date_out, int|string $room_id)
{
  $conn = get_connection();

  $stmt = $conn->prepare(
    "SELECT room.room_id, room.room_number FROM `004_room` AS room 
     WHERE room.room_id NOT IN (SELECT res.room_id
                                FROM `004_reservation` AS res
                                WHERE  res.date_in < ? AND res.date_out > ?  AND res.room_id IS NOT null AND res.room_id != ? )
      AND room.hotel_id = ? AND room.category_id = ?
    ORDER BY CAST(room.room_number AS unsigned)"
  );

  $stmt->bind_param("ssiii", $date_out, $date_in, $room_id, $_SESSION["user_workplace"], $category_id);
  $stmt->execute();
  $room = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

  $conn->close();

  return $room;
}

function get_category(int $category_id = null, array $dates = null)
{
  $conn = get_connection();

  $sql = "SELECT * FROM `004_category` WHERE 1 ";
  $type = "";
  $param = [];

  $date_inserted = isset($dates);

  if ($date_inserted) {
    $sql .= ' AND category_id NOT IN (SELECT category_given 
					                          FROM `004_reservation`
                                    WHERE date_in < ? AND date_out > ? AND hotel_id = ?
                                    GROUP BY category_given
                                    HAVING COUNT(*) >= `004_category_count`(category_given))';

    $type = "ssi";
    $param[] = $dates["date_out"];
    $param[] = $dates["date_in"];
    $param[] = $_POST["hotel_id"] ?? $_SESSION["user_workplace"];
  }

  if (isset($category_id)) {
    $sql .= " AND category_id = ?";
    $type .= "i";
    $param[] = $category_id;
  }
/* SELECT * FROM `004_category` 
WHERE 1 AND category_id NOT IN (
    					SELECT category_given 
					    FROM `004_reservation`
                        WHERE date_in < '2026-10-11' AND date_out > '2026-12-11' AND hotel_id = 1
                        GROUP BY category_given
                        HAVING COUNT(*) < `004_category_count`(category_given, 1)); */
  $stmt = $conn->prepare($sql);

  if (!empty($param)) $stmt->bind_param($type, ...$param);

  $stmt->execute();
  $category = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $conn->close();
  return $category;
}

function get_customer(int $customer_id = null)
{
  $conn = get_connection();

  $sql = "SELECT * FROM `004_customer`";
  if (isset($customer_id)) $sql .= " WHERE customer_id = ?";
  $stmt = $conn->prepare($sql);

  if (isset($customer_id)) $stmt->bind_param("i", $customer_id);
  $stmt->execute();
  $customer = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

  $conn->close();
  return $customer;
}

function get_hotel(int $hotel_id = null)
{
  $conn = get_connection();

  $sql = "SELECT * from `004_hotel`";

  if (isset($hotel_id)) $sql .= " WHERE hotel_id = ?";

  $stmt = $conn->prepare($sql);
  if (isset($hotel_id)) $stmt->bind_param("i", $hotel_id);

  $stmt->execute();
  $hotel = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $conn->close();
  return $hotel;
}

function get_reservation(int|string $reservation_id = null, array $selectors = null)
{
  $conn = get_connection();
  $type = "";
  $data = [];

  if (isset($selectors)) {
    $sql = "SELECT " . str_repeat("?", 1);
    $type .= str_repeat("s", 1);
    $data = [...$selectors];
  } else {
    $sql = "SELECT *";
  }

  $sql .= " FROM `004_reservation`";
  if (isset($reservation_id)) {
    $sql .= " WHERE reservation_id = ?";
    $type .= "i";
    $data[] = $reservation_id;
  }

  $stmt = $conn->prepare($sql);
  if (isset($reservation_id) || isset($selectors)) $stmt->bind_param($type, ...$data);
  $stmt->execute();
  $reservation = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $conn->close();

  return $reservation;
}

// TODO !!deprecated!!
function get_reservation_extras(int|string $reservation_id)
{
  $conn = get_connection();

  $sql = "SELECT extras FROM `004_reservation` WHERE reservation_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $reservation_id);
  $stmt->execute();
  $reservation = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $conn->close();
  return $reservation;
}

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
