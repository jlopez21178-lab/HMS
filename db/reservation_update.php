<?php

use BcMath\Number;

use function PHPSTORM_META\type;

require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/move_to.php");
/** @var array $reservation */

$error = [];
$customer_id = $_POST["customer_id"] ??  $reservation["customer_id"] ?? "";
$room_id = $_POST["room_id"] ?? $reservation["room_id"] ?? -1;
$reservation_id = $_POST["reservation_id"] ?? $reservation["reservation_id"] ?? "";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = get_connection();
    $executed = false;
    $affected_rows = 0;

    if (!$customer_id) $error["customer_id"] = "A reservation can't have no customer associated";

    if ($room_id == -1) $error["room_number"] = "Select a room number";

    if (empty($error) && isset($_POST["reservation_modified"])) {

        $modified = $_POST["reservation_modified"];

        if (isset($modified["reservation_info"])) {

            $stmt = $conn->prepare("UPDATE `004_reservation`
                        SET customer_id = ?, 
                            room_id = ?
                        WHERE reservation_id = ?");

            $stmt->bind_param("iii", $customer_id, $room_id, $reservation_id);
            $executed = $stmt->execute();
            $affected_rows = $stmt->affected_rows;
            if (isset($_POST["save_exit"])) move_to($form_path . "/reservation_list.php");
        }

        if (isset($modified["extras_info"])) {
            $file = $_FILES["extras_json"];
            $json_added = !empty($file["tmp_name"]);

            foreach ($_POST["extras_list"] as $extra) {
                if (isset($extra["service"])) {
                    [$service, $product] = explode("/", $extra["service"]);
                    $quantity = intval($extra["quantity"], 10);
                    $price = doubleval($extra["price"]);

                    init_service($service);

                    $json = json_encode(["product" => $product, "quantity" => $quantity, "unit_price" => $price, "date" => date("Y-m-d")]);
                    print_r($json);
                    $subtotal = $quantity * $price;

                    $json_path = "$.$service.info";
                    $subtotal_path = "$.$service.subtotal";

                    echo $json_path . " - " . $subtotal_path; 
                    $sql = "UPDATE `004_reservation`
                            SET extras = JSON_SET(extras, 
                                            ?, JSON_EXTRACT(extras, ?) + ?,
                                            ?, JSON_ARRAY_APPEND(extras, ?, JSON_EXTRACT(?, '$'))
                                            )
                            WHERE reservation_id = ?;";

                    $type = "ssdsssi";
                    $data = [$subtotal_path, $subtotal_path, $subtotal, $json_path, $json_path, $json, $reservation_id];
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param($type, ...$data);
                    $executed = $stmt->execute();
                    $affected_rows += $stmt->affected_rows;
                }
            }

            if ($json_added) {
            }
        }
?>

        <div class="<?= $execute_container ?>">
            <?php if ($executed && $affected_rows > 0) { ?>
                <div class="<?= $execute_correct ?>">
                    <p>Reservation has been succesfully updated</p>
                </div>
            <?php } else { ?>
                <div class="<?= $execute_error ?>">
                    <p>An error occured and the reservation has not been updated</p>
                </div>
            <?php } ?>
        </div>
<?php
    }
    $conn->close();
}

function init_service(string $service)
{
    global $reservation_id;
    $conn = get_connection();
    $service_path = "$.$service";
    $stmt = $conn->prepare("CALL `004_init_service`(?, ?)");
    $stmt->bind_param("si", $service_path, $reservation_id);
    $stmt->execute();
    $conn->close();
}
