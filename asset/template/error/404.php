<?php
http_response_code(404);
require_once($_SERVER["DOCUMENT_ROOT"] . "/student004/hotel/asset/template/header.php");
?>

<div class="flex items-center grow justify-center">
  <div class="flex flex-col gap-5">
    <div class="flex items-center gap-2">
      Upss... The page is currently under construction, come back later
      <i class="ph ph-spinner animate-spin"></i>
    </div>
    <button id="cancel-btn" class="<?= $cus_action_button ?> self-center bg-purple-500 ">Go back to home page</button>
  </div>
</div>

<script>
  cancelBtn(document.getElementById("cancel-btn"));
</script>