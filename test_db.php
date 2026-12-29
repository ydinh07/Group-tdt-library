<?php
require_once 'configs/configs.php';
require_once 'app/Core/Database.php';

echo '<meta charset="utf-8">';

$db = Database::get();
echo 'Kết nối thành công!<br><br>';

$result = $db->query('SELECT * FROM categories');
foreach ($result as $row) {
    echo htmlspecialchars($row['category_name']) . '<br>';
}

?>