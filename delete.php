<?php
$id = $_GET['id'] ?? '';
header('Location: index.php?action=delete&id=' . urlencode($id));
exit;
