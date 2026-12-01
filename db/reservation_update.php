<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/move_to.php");
/** @var array $reservation */

$conn = get_connection();
$error = [];
$customer_id = $_POST["customer_id"] ??  $reservation["customer_id"] ?? "";
$room_id = $_POST["room_id"] ?? $reservation["room_id"] ?? -1;
$reservation_id = $_POST["reservation_id"] ?? $reservation["reservation_id"] ?? "";



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $executed = false;
    $affected_rows = 0;

    if (!$customer_id) {
        $error["customer_id"] = "A reservation can't have no customer associated";
    }

    if ($room_id == -1) {
        $error["room_number"] = "Select a room number";
    }

    if (empty($error) && isset($_POST["reservation_modified"])) {

        $modified = $_POST["reservation_modified"];

        if (isset($modified["reservation_info"])) {

            $stmt = $conn->prepare("UPDATE `004_reservation`
                        SET customer_id = ?, 
                            room_id = ?
                        WHERE reservation_id = ?");

            $stmt->bind_param("iii", $customer_id, $room_id, $reservation_id);
            $executed = $stmt->execute();
            $affected_rows += $stmt->affected_rows;
            if (isset($_POST["save_exit"])) move_to($form_path . "/reservation_list.php");
        }

        if (isset($modified["extras_info"])) {
            $json_added = isset($_FILES["extras_json"]);
            $extra_added = isset($_POST["extras_list"]);

            $data = [];
            $type = [];

            $stmt = $conn->prepare("INSERT INTO `004_reservation_extra`(reservation_id, service_id, service_info) VALUES (?,?,?)");
            if ($json_added) {
                // $json = json_decode($_FILES["extras_json"]);
            }

            if ($extra_added) {
                foreach ($_POST["extras_list"] as $service => $info) {
                    [$service_id, $cost] = explode("/", $info);
                    print_r(json_encode([$service => $cost]));
                    $data[] = [$reservation_id, $service_id, json_encode('{$service: $cost}')];
                }
            }

            // for ($i = 0; $i < count($data); $i++) {
            //     $stmt->bind_param($type[$i], ...$data[$i]);
            //     // si ya se executo correctamente una vez se guarda el true para que muestre que se ha ejecutado correctamente. no quedara sobreescrito si devuelve false
            //     $executed = $executed || $stmt->execute();
            //     $affected_rows += $stmt->affected_rows;
            // }
        }
?>

        <!-- <div class="<?= $execute_container ?>">
            <?php if ($executed && $affected_rows > 0) { ?>
                <div class="<?= $execute_correct ?>">
                    <p>Reservation has been succesfully updated</p>
                </div>
            <?php } else { ?>
                <div class="<?= $execute_error ?>">
                    <p>An error occured and the reservation has not been updated</p>
                </div>
            <?php } ?>
        </div> -->
<?php
    }
}
