<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");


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
