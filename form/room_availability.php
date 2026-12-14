<?php
$today = new DateTimeImmutable("today");
$expire = time() + 60 * 60 * 24 * 3;

$date_in = $_COOKIE["date_in"] ?? "";
$date_out = $_COOKIE["date_out"] ?? "";

if ($date_in < $today->format("Y-m-d")) {
  $date_in = $today->modify("+4 days")->format("Y-m-d");
  setcookie("date_in", $date_in, $expire, "/");
}
if ($date_out <= $date_in) {
  $date_out = (new DateTimeImmutable($date_in))->modify("+4 days")->format("Y-m-d");
  setcookie("date_out", $date_out, $expire, "/");
}

require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");
?>
<section class="landscape grow flex justify-center p-20">
  <form action="/student004/hotel/form/room_availability_list.php" method="get" class="<?= $cus_form ?> ">
    <label class="flex justify-center ">
      <p class="pr-5">Entrada al hotel: </p>
      <input type="date" name="date_in" id="date_in" min="<?= date("Y-m-d") ?>" value="<?= $date_in ?>" required />
    </label>

    <label class="flex justify-center">
      <p class="pr-5">Salida del hotel:</p>
      <input type="date" name="date_out" id="date_out" min="<?= date("Y-m-d") ?>" value="<?= $date_out ?>" required />
    </label>

    <label>
      <p>Hotel:</p>
      <select name="hotel_id" class="[&>option]:bg-black">
        <option value="-1">Select hotel or view all hotels</option>
        <?php display_hotel_list(get_hotel()) ?>
      </select>
    </label>
    <input type="submit" value="Reservar" class="<?= $cus_action_button ?>">
  </form>
</section>

<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/footer.php");
