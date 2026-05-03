<?php
$id = $_GET['id'] ?? '';
header('Location: index.php?action=edit&id=' . urlencode($id));
exit;
