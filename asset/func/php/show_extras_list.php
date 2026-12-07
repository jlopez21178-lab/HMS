<?php

include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/getter/get_reservation_extras.php");
function show_extras_list()
{
  $reservation_extras = get_reservation_extras();

  $extras_path = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/log/extras_history/current_price.json";

  $extras_list = json_decode(fread(fopen($extras_path, "r"), filesize($extras_path)), true);

  $i = 0;
  foreach ($extras_list as $service => $extra) {
    foreach ($extra as $product => $info) {

      if ($product == "iva") continue;

      $exists = isset($reservation_extras[$service][$product]);
?>

      <input type="checkbox" <?= $exists ? "existing" : "" ?> name="<?= "extras_list[$i][service]" ?>" value="<?= "$service/$product" ?>" />
      <p><?= $service . " - " . $product ?></p>
      <input type="number" name="<?= "extras_list[$i][quantity]" ?>" value="<?= $reservation_extras[$service][$product]["quantity"] ?? 1 ?>" min="1">
      <input type="number" name="<?= "extras_list[$i][price]" ?>" value="<?= $reservation_extras[$service][$product]["price"] ?? $info ?>" min="1">
      
<?php
      $i++;
    }
  }
}

echo "<div class='flex flex-col'>";
show_extras_list();

echo "</div>";

