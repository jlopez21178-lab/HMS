<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/reservation_list.php");
include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");
include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");

/** @var array $category */
/** @var array $reservation */
/** @var array $category_given */

?>


<div class="p-5 grow">
  <form method="post" class="<?= $filter ?> flex-col" action="">
    <div class="flex justify-between">
      <div class="flex gap-5">
        <button name="quick_btn" value="checkin" class="<?= $btn ?> bg-fuchsia-500/30 hover:bg-fuchsia-500/40">Check In</button>
        <button name="quick_btn" value="ongoing" class="<?= $btn ?> bg-green-500/30 hover:bg-green-500/40">Ongoing</button>
        <button name="quick_btn" value="checkout" class="<?= $btn ?> bg-red-500/30 hover:bg-red-500/40">Check Out</button>
      </div>
      <button id="advanced-filters-btn" type="button">Show advanced filters</button>
    </div>

    <div id="advanced-filters">
      <div class="flex justify-between">
        <div class="flex gap-5">
          <label>
            <p>Check in:</p>
            <input type="date" name="date_in" value="<?= $date_in ?>">
          </label>

          <label>
            <p>Check out:</p>
            <input type="date" name="date_out" value="<?= $date_out  ?>">
          </label>
          <label>
            <p>Category given</p>
            <select name="category_given">
              <option value="-1">Select a category</option>
              <?php display_category_list(category_selected: $category_given)
              ?>
            </select>
          </label>
          <label>
            <p>Category charged</p>
            <select name="category_charged">
              <option value="-1">Select a category</option>
              <?php display_category_list(category_selected: $category_charged)
              ?>
            </select>
          </label>

          <section class="flex flex-col">
            <label>
              <input type="checkbox" name="status[]" value="pendent" <?= check_selected_status("pendent") ?>>
              Pendent
            </label>
            <label>
              <input type="checkbox" name="status[]" value="ongoing" <?= check_selected_status("ongoing") ?>>
              Ongoing
            </label>
            <label>
              <input type="checkbox" name="status[]" value="finished" <?= check_selected_status("finished") ?>>
              Finished
            </label>
            <label>
              <input type="checkbox" name="status[]" value="eliminated" <?= check_selected_status("eliminated") ?>>
              Eliminated
            </label>
          </section>
          <label>
            Hotel
            <select name="hotel[]">
              <option value="no_selected">Select a hotel</option>
              <?php display_hotel_list(get_hotel()) ?>
            </select>
          </label>
        </div>
        <input type="submit" value="Filter" class="<?= $btn ?>">
      </div>
    </div>
  </form>

  <table class="<?= $table ?>">
    <thead>
      <tr class="<?= $table_row_head ?>">
        <th>Reservation</th>
        <th>Customer</th>
        <th>Room id</th>
        <th>Room number</th>
        <th>Date in</th>
        <th>Date out</th>
        <th>Days</th>
        <th>Category</th>
        <!-- <th>Cost</th> -->
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($reservation) > 0) {
        foreach ($reservation as $res)
          display_reservation_list($res);
      } else { ?>
        <tr>
          <td rowspan='5' colspan='10'>No reservation founded</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<script>
  const showFilters = document.getElementById("advanced-filters-btn");
  const filters = document.getElementById("advanced-filters");

  filters.hidden = true;

  showFilters.addEventListener("click", () => {
    filters.hidden = !filters.hidden;
  });
</script>

<!-- <?php require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/footer.php"); ?> -->