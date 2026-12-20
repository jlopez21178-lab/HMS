<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");

$type = "";
$param = [];
$sql = "SELECT *, 
        (SELECT category_code FROM `004_category` WHERE category_id = res.category_given) AS 'cat_code_given', 
        (SELECT category_code FROM `004_category` WHERE category_id = res.category_charged) AS 'cat_code_charged'
        FROM `004_reservation` AS res
        LEFT JOIN `004_customer` AS cus
          ON res.customer_id = cus.customer_id
        LEFT JOIN `004_room` AS room
          ON res.room_id = room.room_id
        WHERE 1";

$date_in = $_POST["date_in"] ?? "";
$date_out = $_POST["date_out"] ?? "";
$category_given = $_POST["category_given"] ?? -1;
$category_charged = $_POST["category_charged"] ?? -1;
$conn = get_connection();


switch ($_POST["quick_btn"] ?? "") {
  case "checkin":
    $sql .= " AND res.status = 'pendent' AND res.date_in = ?";
    $type .= "s";
    $param[] = date("Y-m-d");
    break;
  case "ongoing":
    $sql .= " AND res.status = 'ongoing'";
    break;
  case "checkout":
    $sql .= " AND res.status = 'ongoing' AND res.date_out = ?";
    $type .= "s";
    $param[] = date("Y-m-d");
    break;
  default:
    if ($date_in) {
      $sql .= ' AND res.date_in = ?';
      $type .= "s";
      $param[] = $date_in;
    }

    if ($date_out) {
      $sql .= ' AND res.date_out = ?';
      $type .= "s";
      $param[] = $date_out;
    }

    if ($category_given != -1) {
      $sql .= ' AND res.category_given = ?';
      $type .= "i";
      $param[] = $_POST["category_given"];
    }

    if ($category_charged != -1) {
      $sql .= ' AND res.category_charged = ?';
      $type .= "i";
      $param[] =  $_POST["category_charged"];
    }

    if (isset($_POST["status"])) {
      $status = $_POST["status"];

      $sql .= " AND (res.status = ?";
      for ($i = 0; $i < count($status); $i++) {
        if ($i != 0) $sql .= " OR res.status = ?";
        $type .= "s";
        $param[] = $status[$i];
      }
      $sql .= ")";
    }

    if(isset($_POST["hotel"])){
      $hotel = $_POST["hotel"];
      $sql .= " AND (hotel_id = ?";

      for($i = 0; $i < count($hotel); $i++){
        if($i != 0) $sql .= " OR hotel_id ?";
        $type .= "i";
        $param[] = $hotel[$i];
      }
      $sql .= ")";
    }
    break;
}

// el trabajador solo podra ver las reservas del hotel en el que trabaja
if ($_SESSION["user_role"] != "admin") {
  $sql .= " AND res.hotel_id = ?";
  $type .= "i";
  $param[] = $_SESSION["user_workplace"];
}

$stmt = $conn->prepare($sql);

if (!empty($param)) $stmt->bind_param($type, ...$param);

$stmt->execute();
$reservation = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$conn->close();

function check_selected_status(string $status): string
{
if(!isset($_POST["status"])) return "";

  $selected = array_any($_POST["status"], function ($value) use ($status) {
    return $value == $status;
  });

  $selected = ($selected || (empty($_POST["status"]) && $status == "ongoing"));

  return $selected ? "checked" : "";
}
