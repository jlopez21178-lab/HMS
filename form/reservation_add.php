<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/getter.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/display.php");
/** @var array $category */

$hotel = get_hotel($_SESSION["user_workplace"])[0];
?>
<div class="<?= $form_container ?>">
  <?php include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/db/reservation_add.php"); ?>
  <form id="form-create-reservation" class="<?= $form ?>" method="post">
    <h1 class="text-3xl">Create new reservation</h1>
    <input type="number" name="hotel_id" value="<?= $hotel["hotel_id"] ?>" hidden>

    <section id="date-section" class="<?= $section ?>">
      <h1 class="<?= $title ?>">Room information</h1>
      <div class="flex justify-between">
        <div class="flex gap-5">
          <label>
            <p>Date in:</p>
            <input type="date" name="date_in">
          </label>
          <label>
            <p>Date out:</p>
            <input type="date" name="date_out">
          </label>
        </div>
        <div>
          <p>Location: <?= $hotel["city"] ?></p>
          <p>Work in progress...</p>
          <!-- TODO reservation info, like ubication, type of creation (in reception, phone call...) -->
        </div>
      </div>
    </section>

    <section id="category-section" class="<?= $section ?>">
      <label>
        <p>Category given:</p>
        <select name="category_given" id="category-given">
          <?php
          if (isset($_POST["see_available_category"]) && !empty($_POST["date_in"] ?? "") && !empty($_POST["date_out"] ?? ""))
            display_category_list(get_category(dates: ["date_in" => $_POST["date_in"], "date_out" => $_POST["date_out"]]), show_price: true)
            // print_r(get_category(dates: ["date_in" => $_POST["date_in"], "date_out" => $_POST["date_out"]]));
          ?>
        </select>
        <button name="see_available_category" class="rounded-lg border-1 border-purple-500/40 px-2">Search available category</button>
      </label>
      <label>
        <p>Category charged:</p>
        <select name="category_charged" id="category-charged">
          <option>Select category</option>
          <?php display_category_list(show_price: true) ?>
        </select>
      </label>
    </section>

    <section id="customer-information" class="<?= $section ?>">
      <h1 class="<?= $title ?>">Customer information</h1>
      <label>
        <p>Customer:</p>
        <input list="customer-list" id="customer-searcher" name="customer_id" placeholder="Search customer">
      </label>
      <div>
        <a href="/student004/hotel/form/customer_add.php" class="<?= $btn_accept ?>">New customer</a>
      </div>
    </section>



    <div class="<?= $btn_container ?>">
      <button id="cancel-btn" type="button" class="<?= $btn_cancel ?>">Cancel</button>
      <button id="create-btn" class="<?= $btn_accept ?>"><?= (isset($_POST["customer_id"]) && !empty($_POST["customer_id"]) && empty($errors)) ? "Create" : "Next" ?> </button>
    </div>
  </form>
</div>

<datalist id="customer-list">
</datalist>
<script>
  cancelBtn(document.getElementById("cancel-btn"));

  const customerList = document.getElementById("customer-list");
  const customerSearcher = document.getElementById("customer-searcher");

  customerSearcher.addEventListener("input", (e) => {
    if (customerSearcher.value.length <= 3) {
      customerList.innerHTML = ""; // borrar el datalist
      return;
    }


    loadCustomerList(customerSearcher.value);
  })

  async function loadCustomerList(searchInfo) {
    const url = "/student004/hotel/func/php/search_customer.php";

    const info = {
      customer_info: searchInfo
    };

    try {
      // acceder a serch_customer por post
      const res = await fetch(url, {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(info)
      });

      if (!res.ok) throw new Error(res.status);
      // obtener el json con el listado de customers
      const customers = await res.json();

      // reiniciar el datalist
      customerList.innerHTML = "";

      // TODO que no se vea el customer_id, solo el nombre
      customers.forEach(customer => {
        const option = document.createElement("option");
        option.value = customer.customer_id;
        option.label = `${customer.full_name} - (${customer.email})`
        customerList.append(option);
      });


    } catch (error) {
      console.error(error);
    }
  }
</script>