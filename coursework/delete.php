<?php
require_once 'classes/Database.php';
require_once 'classes/Employee.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$employee = new Employee($db->getConnection());
$id = $_GET['id'];
$employee->delete($id);
header('Location: index.php');
exit;
?>