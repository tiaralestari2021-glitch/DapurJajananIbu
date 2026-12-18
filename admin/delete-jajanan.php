
<?php

$id = $_GET['id'];

if (!empty($id)) {
    $db->del("jajanan", ['id_jajanan' => $id]);

    echo "<script>
        window.location.assign('./?page=jajanan');
    </script>";
}

?>
