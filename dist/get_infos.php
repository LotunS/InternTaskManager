<?php
$infos_data = $pdo->prepare("SELECT * FROM info WHERE info_name = ?");
$infos_data->execute(["Website name"]);
$website_name = $infos_data->fetch(PDO::FETCH_ASSOC)['info_content'];
?>