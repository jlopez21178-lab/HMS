<?php
require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/getter/get_reservation.php");

/** @var array $reservation */

$category = $reservation["category_given"];

require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/getter/get_category.php");
// devuelve un array con un array dentro, cojemos solo el primero que es el unico que importa
$category = $category[0];


$date_in = new DateTime($reservation["date_in"]);
$date_out = new DateTime($reservation["date_out"]);

$total_days = $date_in->diff($date_out, true)->days;

$iva = 0.21;
$subtotal["reservation"] = $total_days * $reservation["price_night"] * (1 + $iva);

$total = 0;
foreach ($subtotal as $sub) {
  $total += $sub;
}
?>

<div class="grow flex  justify-center mt-10">
  <article class=" w-[70vw]">
    <section>
      <h1>Invoice - <?= floor(rand(0, 100) * time() / 10000) ?></h1>
      <h4>Reservation - <?= $reservation["reservation_number"] ?></h4>
      <h4>Date - <?= date("d/m/Y H:m:s") ?></h4>
    </section>

    <table class="<?= $table ?>">
      <thead class="border-b-1 border-purple-500/30">
        <tr>
          <th>Item</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>IVA</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?= ucfirst($category["category_name"]) ?> room </td>
          <td><?= $total_days ?> days</td>
          <td><?= $reservation["price_night"] ?>€/night</td>
          <td><?= $iva * 100 ?>%</td>
          <td><?= $subtotal["reservation"] ?>€</td>
        </tr>
      </tbody>
      <tfoot class="border-t-1 border-purple-500/30">
        <tr>
          <td colspan="4" class="text-left"><b>Total</b></td>
          <td><?= $total ?>€</td>
        </tr>
      </tfoot>
    </table>


  </article>
</div>