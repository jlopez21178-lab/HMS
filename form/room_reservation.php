<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");
include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/reservation_add.php");

$hotel = get_hotel($_GET["hotel_id"])[0];
$category = get_category(category_id: $_GET["category_id"])[0];
?>

<section class="grow flex flex-col md:flex-row justify-center items-center gap-6 md:gap-10 p-4">
  <article class="h-[35vh] md:h-[50vh] w-full md:w-[50vw]">
    <img class="h-full w-full rounded-[20px 0 20px 0]" src="<?= "/student004/hotel/asset/img/room/hotel-$_GET[hotel_id]-category-$_GET[category_id].jpg" ?>" alt="" onerror="this.error = null; this.src='/student004/hotel/asset/img/room/default.jpg'">
  </article>
  <form method="post" class="w-full max-w-80 md:h-40 flex flex-col justify-between gap-4">
    <h2><?= ucfirst($hotel["city"]) . " - " . ucfirst($category["category_name"]) ?></h2>
    <h3><?= "$category[price_night]€/night" ?></h3>
    <button>Reserve now</button>
    <?php if (isset($error["user_id"])) { ?> <p class="<?= $error_text ?>"> <?= $error["user_id"] ?></p> <?php } ?>
  </form>
</section>