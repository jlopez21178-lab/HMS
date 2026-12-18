<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/invoice.php");

/** @var array $reservation */


?>

<div class="grow flex justify-center mt-6 md:mt-10 px-4">
  <article class="w-full md:w-[70vw]">
    <section>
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
      <tbody class="!p-5">
        <?php $total = display_reservation_invoices($reservation["reservation_id"]); ?>
      </tbody>
      <tfoot class="border-t-1 border-purple-500/30">
        <tr>
          <td colspan="4" class="text-left p-3"><b>Total</b></td>
          <td><?= $total ?>€</td>
        </tr>
      </tfoot>
    </table>


  </article>
</div>

<script>
  const services = document.querySelectorAll(".service");
  const details = document.querySelectorAll(".service-detail")

  function showServiceDetails(e) {
    const service = e.target.closest(".service").getAttribute("service");
    const span = e.target.children[0];
    
    span.classList.toggle("rotate-180");

    details.forEach(detail => {
      if (detail.dataset.service === service) detail.classList.toggle("hidden");
    })
  }


  services.forEach(service => service.addEventListener("click", showServiceDetails));
</script>