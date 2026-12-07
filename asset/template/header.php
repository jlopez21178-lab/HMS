<?php
session_start();
// iniciar el rol del usuario a guest si no esta inciado
if (!isset($_SESSION["user_role"])) $_SESSION["user_role"] = "guest";
if (!isset($_SESSION["user_role_level"])) $_SESSION["user_role_level"] = 0;
require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/role_check.php");

$lenguages = ["ES", "CAT", "EN", "DE"];

if (isset($_POST["lenguage"])) {
  setcookie("lang", $_POST["lenguage"], time() + (7 * 86400), '/');
  header("Location: " . $_SERVER["REQUEST_URI"]);
}
$selected_lenguage = $_COOKIE["lang"] ?? $lenguages[0];

include($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/styles.php");
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aurelia Grand Hotel</title>
<<<<<<< HEAD
  <link rel="icon" href="/student004/hotel/asset/img/aurelia-grand-hotel-logo.svg" type="image/svg" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">
  </script>
=======
  <link rel="icon" href="/student004/hotel/asset/img/aurelia-grand-hotel-logo.svg" type="image/png" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link
    rel="stylesheet"
    type="text/css"
    href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
>>>>>>> 941ea0fd7b91bf549bb0bfe0743b2dabfcb7109d
</head>

<body class="bg-purple-100 flex flex-col min-h-screen">
  <header class="sticky top-0 z-30">
    <nav class="bg-black flex justify-between items-center p-5  shadow-lg shadow-purple-400 z-3">
      <div class="flex">
        <img src="/student004/hotel/asset/img/aurelia-grand-hotel-logo.svg" type="image/svg" alt="logo web" class="max-w-15 text-shadow-purple-300 text-shadow-lg" />
        <form action="" method="POST">
          <select name="lenguage" id="lenguage" class="text-white bg-black" onchange="this.form.submit()">
            <?php foreach ($lenguages as $leng) { ?>
              <option value="<?= $leng ?>" <?= ($selected_lenguage === $leng) ? "selected" : ""  ?>><?= $leng ?> </option>
            <?php } ?>
          </select>
        </form>
      </div>
      <a href="<?= $homePath ?>" class="text-white">Aurelia Grand Hotel</a>
      <?php if ($_SESSION["user_role"] == "guest" || $_SESSION["user_role"] == "customer") { ?>
        <div class="text-white ">
          <a href="/student004/hotel/form/login.php" class="cursor-pointer rounded-lg ring-1 p-2 ring-purple-600 hover:ring-purple-500">Log In</a>
          <a href="/student004/hotel/form/signup.php" class="cursor-pointer bg-purple-600 p-2 rounded-lg hover:bg-purple-500">Sign up</a>
        </div>
      <?php } else { ?>
        <div class="flex gap-2">
          <a href="/student004/hotel/form/account.php" class="text-white flex items-center"><i class="ph-thin ph-user-circle text-white text-2xl"></i>Account - <?= $_SESSION["user_role"] ?></a>
          <a href="/student004/hotel/db/logout.php" class="text-white flex items-center"><i class="ph-thin ph-sign-out text-red-300 text-2xl"></i>Log Out</a>
        </div>
      <?php } ?>
    </nav>
  </header>
  <main class="grow flex">


    <?php
    if ($_SESSION["user_role"] != "guest" && $_SESSION["user_role"] != "customer") {
      require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/func/php/role_check.php");
      require($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/bo_menu.php");
    }
