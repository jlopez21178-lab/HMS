<?php
$extras_path = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/log/extras_history/current_price.json";

$extras_list = json_decode(fread(fopen($extras_path, "r"), filesize($extras_path)), true);

function show_extras_list()
{
  global $extras_list;

  foreach ($extras_list as $extra) {
    foreach ($extra as $service => $info) {

      if ($service == "iva") continue; ?>

      <input type="checkbox" name="<?= $service ?>"

        <?php }
    }
  }
