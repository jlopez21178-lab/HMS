<?php

include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/getter/get_reservation_extras.php");
function show_extras_list()
{
  $reservation_extras =json_decode(get_reservation_extras(13)[0]["extras"], true);
  $extras_path = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/log/extras_history/current_price.json";

  $extras_list = json_decode(fread(fopen($extras_path, "r"), filesize($extras_path)), true);

  $i = 0;


  foreach ($extras_list as $service => $extra) {
    foreach ($extra as $product => $info) {
      if ($product == "iva") continue;
      $exists = false;

      if (isset($reservation_extras[$service])) {
        foreach ($reservation_extras[$service]["info"] as $res_product) {
          if ($res_product["product"] == $product) $exists = true;
        }
      }
?>
      <div class="grid grid-cols-[50%_25%_25%] place-items-start py-5">
        <label class="flex items-center">
          <input type="checkbox" data-exists="<?= $exists ? "true" : "false" ?>" name="<?= "extras_list[$i][service]" ?>" value="<?= "$service/$product" ?>" />
          <p><?= ucfirst($service) . " - " . ucfirst($product) ?></p>
        </label>

        <section class="w auto">
          <input class="text-right w-[50px]" type="number" name="<?= "extras_list[$i][quantity]" ?>" value="<?= $reservation_extras[$service][$product]["quantity"] ?? 1 ?>" min="1">
        </section>

        <section class="flex items-center w-[50px]">
          <input class="text-right w-[100px]" type="number" name="<?= "extras_list[$i][price]" ?>" value="<?= $reservation_extras[$service][$product]["price"] ?? $info ?>" min="1">
          <p>€</p>
        </section>
      </div>
<?php
      $i++;
    }
  }
} ?>