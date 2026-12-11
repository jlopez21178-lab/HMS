<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/db_connect.php");


function get_category(int $category_id = null, array $dates = null)
{
  $conn = get_connection();

  $sql = "SELECT * FROM `004_category` WHERE 1 ";
  $type = "";
  $param = [];

  $date_inserted = isset($dates);

  if ($date_inserted) {
    $sql .= ' AND category_id NOT IN (SELECT category_given 
					                          FROM `004_reservation`
                                    WHERE date_in < ? AND date_out > ? AND hotel_id = ?
                                    GROUP BY category_given
                                    HAVING COUNT(*) >= `004_category_count`(category_given))';

    $type = "ssi";
    $param[] = $dates["date_out"];
    $param[] = $dates["date_in"];
    $param[] = $_SESSION["user_workeplace"];
  }

  if (isset($category_id)) {
    $sql .= " AND category_id = ?";
    $type .= "i";
    $param[] = $category_id;
  }


  $stmt = $conn->prepare($sql);

  if (!empty($param)) $stmt->bind_param($type, ...$param);

  $stmt->execute();
  $category_id = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $conn->close();

  if ($date_inserted) {
    header("Content-Type: application/json");
    return json_encode($category_id);
  }

  return $category_id;
}


function display_category_list(int|string|null $category_selected = null, ?bool $show_price = false)
{
  $category_id = get_category();
  $category_selected = $category_selected ?: ($_POST["category_id"] ?? null);

  foreach ($category_id as $cat) { ?>
    <option value="<?= $cat["category_id"] ?>" <?= (($category_selected) && ($category_selected == $cat["category_id"])) ? "selected" : "" ?>><?= $cat["category_code"] . ($show_price ? " - " . $cat["price_night"] . "€ / night" : "") ?></option>
<?php }
}
