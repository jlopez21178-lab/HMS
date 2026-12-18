<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");


$reservation = get_reservation($_GET["reservation_id"])[0];


function display_reservation_invoices(int $reservation_id)
{
  require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");

  // devuelve un array con un array dentro, cojemos solo el primero que es el unico que importa
  $reservation = get_reservation($reservation_id)[0];
  $category = get_category(category_id: $reservation["category_given"])[0];

  // $extras = get_reservation($reservation["reservation_id"], ["extras"])[0];
  $extras = get_reservation_extras($reservation["reservation_id"])[0];

  $date_in = new DateTime($reservation["date_in"]);
  $date_out = new DateTime($reservation["date_out"]);
  $total_days = $date_in->diff($date_out, true)->days;

  $total = 0;
  $iva = 0.21;
  $subtotal["reservation"] = $total_days * $reservation["price_night"];

?>
  <tr>
    <td class="text-left p-2"><?= ucfirst($category["category_name"]) ?> room </td>
    <td><?= $total_days ?> days</td>
    <td><?= $reservation["price_night"] ?>€/night</td>
    <td><?= $iva * 100 ?>%</td>
    <td><?= $subtotal["reservation"] ?>€</td>
  </tr>
  <?php
  $extras = json_decode($extras["extras"], true);

  foreach ($extras as $service => $info) {
    $subtotal[] = $info["subtotal"];
  ?>
    <tr <?= "service='$service'" ?> class="service">
      <td class="text-left p-2" colspan="4"><span class="rotate-90 px-1 inline-block ">^</span><?= ucfirst($service) ?></td>
      <td><?= round($info["subtotal"], 2) ?></td>
    </tr>
    <?php
    foreach ($info["info"] as $details) { ?>
      <tr class="service-detail hidden" <?= "data-service='$service'" ?>>
        <td class="text-left pl-5"><?= normalize($details["product"]) ?></td>
        <td><?= $details["quantity"] ?></td>
        <td><?= $details["unit_price"] ?>€</td>
        <td><?= $iva * 100 ?>%</td>
        <td><?= round($details["unit_price"] * $details["quantity"], 2) ?></td>
      </tr>
<?php }
  }

  foreach ($subtotal as $sub) $total += $sub;

  return round($total * (1 + $iva), 2);
}
