<?php

include 'db.php';

remove(check_get("id"));

?>
<script>
    alert("Deleted");
    location.href = "../index.php";
</script>
