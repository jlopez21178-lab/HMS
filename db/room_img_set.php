<?php
$error = [];
$hotel = $_POST["hotel_id"] ?? -1;
$category_id = $_POST["category_id"] ?? -1;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if ($hotel == -1) {
    $error["hotel_id"] = "You need to select a hotel";
  }

  if ($category_id == -1) {
    $error["category_id"] = "You need to select a category";
  }

  $img = $_FILES["category_img"];
  if (empty($error) && !empty($img["name"])) {
    $img_origin = $img["tmp_name"];
    $image_dir = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/img/room/hotel-$hotel-category-$category_id." . explode("/", $img["type"])[1];
    // que tanta calidad la imagen tendra al ser comprimida, mas alto mas compresion
    $quality = 75;
    print_r($img);


    switch ($img["type"]) {
      case "image/jpeg":
        $image = imagecreatefromjpeg($img_origin);
        imagejpeg($image, $image_dir, $quality);
        break;
      case "image/png":
        $image = imagecreatefrompng($img_origin);
        imagepng($image, $image_dir, 7);
        break;
      default:
        $error["image"] = "Image type not suported";
    }
  }
}
