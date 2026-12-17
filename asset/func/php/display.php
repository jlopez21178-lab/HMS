<?php
function display_category_list(array|null $category_list = null, int|null $category_selected = null, bool $show_price = false)
{
  require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");

  $category_list = $category_list ??  get_category();
  $category_selected = $category_selected ?: ($_POST["category_id"] ?? null);

  foreach ($category_list as $cat) { ?>
    <option value="<?= $cat["category_id"] ?>" <?= (($category_selected) && ($category_selected == $cat["category_id"])) ? "selected" : "" ?>><?= $cat["category_code"] . ($show_price ? " - $cat[price_night]€ / night" : "") ?></option>
  <?php }
}

function display_hotel_list(array $hotel)
{
  foreach ($hotel as $hot) { ?>
    <option value="<?= $hot["hotel_id"] ?>" <?= (isset($_POST["hotel_id"]) && $_POST["hotel_id"] == $hot["hotel_id"] ? "selected" : "") ?>><?= $hot["city"] ?></option>
  <?php }
}

function display_countries_list(string|null $country = null)
{
  $country = $country ?? $_POST["nationality"] ?? $_GET["nationality"] ?? "";

  $list_path = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/countries.json";
  $file = fopen($list_path, "r");
  $country_list = json_decode(fread($file, filesize($list_path) - 1), true);
  foreach ($country_list as $option) { ?>
    <option value="<?= $option["name"] ?>" <?= ($country == $option["name"]) ? "selected" : "" ?>> <?= $option["name"] ?></option>
  <?php }
}

function display_customer_list(array $customer)
{
  global $table_row_data;
  global $form_path; ?>

  <tr class="<?= $table_row_data ?>">
    <td><?= $customer["customer_id"] ?></td>
    <td><?= $customer["full_name"] ?></td>
    <td><?= $customer["phone"] ?></td>
    <td><?= $customer["email"] ?></td>
    <td><a href="<?= $form_path . "/customer_modify.php?customer_id=" . $customer["customer_id"] ?>">Modify</a></td>
  </tr>

  <?php
}

function display_extras_list(int $reservation_id, int $days)
{
  require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");
  $reservation_extras = json_decode(get_reservation_extras($reservation_id)[0]["extras"], true);
  $extras_path = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/log/extras_history/current_price.json";

  $extras_list = json_decode(fread(fopen($extras_path, "r"), filesize($extras_path)), true);

  $i = 0;

  foreach ($extras_list as $service => $extra) {
    foreach ($extra as $product => $info) {
      if ($product == "iva") continue;
      $exists = false;
      $quantity = $reservation_extras[$service][$product]["quantity"] ?? 1;
      $price = ($reservation_extras[$service][$product]["price"] ?? $info);
      if (isset($reservation_extras[$service])) {
        foreach ($reservation_extras[$service]["info"] as $res_product) {
          if ($res_product["product"] == $product) $exists = true;
        }
      }


      if ($service == "room" && $product == "superior_category") $quantity = $days;

  ?>
      <div class="list-extra grid grid-cols-[50%_25%_25%] place-items-start py-5">
        <label class="flex items-center">
          <input type="checkbox" data-exists="<?= $exists ? "true" : "false" ?>" name="<?= "extras_list[$i][service]" ?>" value="<?= "$service/$product" ?>" />
          <p><?= ucfirst($service) . " - " . normalize($product) ?></p>
        </label>

        <section class="w auto">
          <input class="text-right w-[50px]" type="number" name="<?= "extras_list[$i][quantity]" ?>" value="<?= $quantity ?>" min="<?= $quantity ?>">
        </section>

        <section class="flex items-center w-[50px]">
          <input class="text-right w-[100px]" type="number" name="<?= "extras_list[$i][price]" ?>" value="<?= $price ?>" min="<?= $quantity ?>">
          <p>€</p>
        </section>
      </div>
  <?php
      $i++;
    }
  }
}

function display_reservation_list(array $reservation)
{
  global $table_row_data;
  global $action_button;
  global $form_path;

  // calcular total dias
  $date_in = new DateTime($reservation["date_in"]);
  $date_out = new DateTime($reservation["date_out"]);
  $days = $date_in->diff($date_out)->days;

  $statusStyle = "rounded-full px-3 text-sm w-fit mx-auto mt-1 ";
  $statusStyle .= match ($reservation["status"]) {
    'pendent' => "bg-slate-500/25 text-slate-200",
    'ongoing' => "bg-green-500/15 text-green-300",
    'finished' => "bg-violet-500/20 text-violet-200",
    'eliminated' => "bg-red-500/15 text-red-300"
  };
  ?>

  <tr class="<?= $table_row_data ?>">
    <td><?= $reservation["reservation_number"] ?>
      <div class="<?= $statusStyle ?>">
        <?= $reservation["status"] ?>
      </div>
    </td>
    <td><?= $reservation["full_name"]  ?></td>
    <td><?= ($reservation["room_id"] ?? "") ?></td>
    <td><?= ($reservation["room_number"] ?? "") ?></td>
    <td><?= $reservation["date_in"] ?></td>
    <td><?= $reservation["date_out"] ?></td>
    <td><?= $days ?></td>
    <td><?= $reservation["cat_code_given"] . " / " . $reservation["cat_code_charged"] ?></td>
    <!-- <td></td> -->
    <td>
      <div class="flex text-center align-center <?= $action_button ?>">
        <details class="[&>a]:block open:[&>a]:border-t-1 open:[&>a]:border-purple-500/90">
          <summary class="marker:text-purple-600">
            <a href="<?= "$form_path/reservation_modify.php?reservation_id=$reservation[reservation_id]" ?>">Edit</a>
          </summary>
          <a href="<?= "$form_path/invoice.php?reservation_id=$reservation[reservation_id]" ?>">Invoice</a>
        </details>
      </div>
    </td>
  </tr>
<?php
}

function display_room_list(array $room)
{
  global $table_row_data;
  global $action_button; ?>
  <tr class='<?= $table_row_data ?>'>
    <td><?= $room["room_id"] ?></td>
    <td><?= $room["city"] ?></td>
    <td><?= $room["room_number"] ?></td>
    <td><?= $room["category_code"] ?></td>
    <td class='p-2 m-2'>
      <a href="/student004/hotel/form/room_modify.php?room_id=<?= $room["room_id"] ?>" class="<?= $action_button ?> " onclick="openModifyForm(<?= json_encode($room) ?> )">Modify</a>
    </td>
  </tr>
<?php }

function display_room(array $room)
{
  $room_default =  "this.onerror=null; this.src='/student004/hotel/asset/img/room/default.jpg'";
  $room_img = "/student004/hotel/asset/img/room/hotel-" . $room["hotel_id"] . "-category-" . $room["category_id"]; ?>
  <article class="w-full max-w-5xl grid md:grid-cols-[2fr_1fr] overflow-hidden rounded-2xl border border-[var(--line)] bg-[var(--surface)]">
    <img class="w-full h-full aspect-3/2 object-cover" src="<?= $room_img ?>" alt="Room in <?= $room["city"] ?>"
      onerror="<?= $room_default ?>">
    <div class="flex flex-col gap-3 p-6">
      <h1 class="text-3xl"><?= $room["city"] ?></h1>
      <p class="text-[var(--muted)]">Category: <?= $room["category_name"] ?></p>
      <p class="mt-auto"><span class="text-3xl font-bold text-[var(--accent-soft)]"><?= $room["price_night"] ?>€</span> / night</p>
      <a href="<?= "/student004/hotel/form/room_reservation.php?category_id=$room[category_id]&hotel_id=$room[hotel_id]" ?>" class="rounded-lg bg-[var(--accent)] py-3 text-center text-white hover:brightness-110">Reserve</a>
    </div>
  </article>
<?php
}

function normalize(string $text)
{
  return ucfirst(str_replace("_", " ", $text));
}
