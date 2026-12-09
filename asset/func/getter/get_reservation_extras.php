<?php
function get_reservation_extras(int $reservation_id)
{

  require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");

  $conn = get_connection();

  $sql = "SELECT extras FROM `004_reservation` WHERE reservation_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $reservation_id);
  $stmt->execute();
  return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
