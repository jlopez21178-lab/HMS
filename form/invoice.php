<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/invoice.php");

/** @var array $reservation */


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
        <?php $total = display_reservation_invoices($reservation["reservation_id"]); ?>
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