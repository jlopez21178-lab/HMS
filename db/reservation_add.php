<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");

$error = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $hotel_id = $_SESSION["user_workplace"] ?? $_GET["hotel_id"] ?? -1;
  $category_given = $_POST["category_given"] ?? $_GET["category_id"] ?? -1;
  $category_charged = $_POST["category_charged"] ?? $_GET["category_id"] ?? -1;
  $date_out = $_POST["date_in"] ?? $_COOKIE["date_in"];
  $date_out = $_POST["date_out"] ?? $_COOKIE["date_out"];


  if ($category_given == -1 || $category_charged == -1) {
    $error["category"] = "Select a category";
  }

  if (!isset($_SESSION["user_id"])) $error["user_id"] = "To create a reservation you must be login";

  if (empty($error)) {
    $conn = get_connection();
    $customer_id = $_POST["customer_id"] ?? $_SESSION["user_id"];

    // cojer el precio cobrado
    $stmt = $conn->prepare("SELECT price_night FROM `004_category` AS cat WHERE cat.category_id = ?");
    $stmt->bind_param("i", $category_charged);
    $stmt->execute();

    $price_night = $stmt->get_result()->fetch_column(0);

    // preparar el insert
    $stmt = $conn->prepare(
      "INSERT 
      INTO `004_reservation`(hotel_id, 
                            customer_id, 
                            date_in, 
                            date_out,
                            category_given, 
                            category_charged, 
                            price_night,
                            created_at
                            )
      VALUES (?,?,?,?,?,?,?,?);"
    );

    $created_at = (new DateTime("now"))->format("Y-m-d H:m:s");
    // TODO seleccionar el hotel por el hotel_id donde trabaja el que hace la reserva y quitar el default de 1
    $stmt->bind_param(
      "iissiids",
      $hotel_id,
      $customer_id,
      $date_in,
      $date_out,
      $category_given,
      $category_charged,
      $price_night,
      $created_at
    );

    $executed = $stmt->execute();
    $rows = $stmt->affected_rows;

    if ($executed && $rows > 0) { ?>
      <div class="<?= $executed_correct ?>">
        <p>Reservation created succesfully</p>
      </div>
    <?php  } else { ?>
      <div class="<?= $executed_error ?>">
        <p>An error occurred and the reservation was not created</p>
      </div>
<?php }
  }
}
