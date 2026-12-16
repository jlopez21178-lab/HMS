<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/room_availability_list.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");

require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");

/** @var array $rooms */
?>

<div class="flex flex-col [&>form>label]:flex [&>form>label]:items-center grow ">
  <form action="" method="get" class="search-bar flex w-full justify-center">
    <label>
      <p>Date in: </p> <input type="date" name="date_in" value="<?= $_COOKIE["date_in"] ?>" min="<?= date("Y-m-d") ?>">
    </label>
    <label>
      <p>Date out: </p><input type="date" name="date_out" value="<?= $_COOKIE["date_out"] ?>" min="<?= date("Y-m-d") ?>">
    </label>
    <label>
      <p>Hotel:</p>
      <select name="hotel_id">
        <option value="-1">Select a hotel</option>
        <?php display_hotel_list(get_hotel()) ?>
      </select>
    </label>
    <input type="submit" value="Search" class="<?= $btn ?>">
  </form>

  <section class='grow m-5 flex flex-col justify-center items-center gap-10'>
    <?php if (count($rooms) > 0) {
      foreach ($rooms as $room)  display_room($room);
    } else {
      echo "No rooms available";
    } ?>
  </section>
</div>

<?php

require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/footer.php");
