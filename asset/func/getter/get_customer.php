<?php

require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");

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
