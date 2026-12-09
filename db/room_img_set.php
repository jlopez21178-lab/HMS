<?php
$error = [];
$hotel = $_POST["hotel_id"] ?? -1;
$category_id = $_POST["category_id"] ?? -1;

echo basename($_SERVER["PHP_SELF"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if ($hotel == -1) $error["hotel_id"] = "You need to select a hotel";

  if ($category_id == -1) $error["category_id"] = "You need to select a category";
  
  $img = $_FILES["category_img"];
  if (empty($error) && !empty($img["name"])) {
    $img_origin = $img["tmp_name"];
    $image_dir = $_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/img/room/hotel-$hotel-category-$category_id." . explode("/", $img["type"])[1];

    // print_r($img);
    // print_r(explode("/", $img["type"]));
    // que tanta calidad la imagen tendra al ser comprimida, mas alto mas compresion
    $quality = 75;

    $ok = false;

    switch ($img["type"]) {
      case "image/jpeg":
        $image = imagecreatefromjpeg($img_origin);
        $ok = imagejpeg($image, $image_dir, $quality);
        break;
      case "image/png":
        $image = imagecreatefrompng($img_origin);
        $ok = imagepng($image, $image_dir, 7);
        break;
      default:
        $error["image"] = "Image type not suported";
    }

?>

    <div class="<?= $execute_container ?>">
      <?php if ($ok) { ?>
        <div class="<?= $execute_correct ?>">
          <p>Image has been succesfully uploaded</p>
        </div>
      <?php } else { ?>
        <div class="<?= $execute_error ?>">
          <p>An error occured and the image has not been uploaded</p>
        </div>
      <?php } ?>
    </div>
<?php
  }
}
