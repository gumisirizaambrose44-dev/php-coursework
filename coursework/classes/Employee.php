<?php
require_once 'Database.php';

class Employee {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO employees (first_name, last_name, gender, position, email, section) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $data['first_name'], $data['last_name'], $data['gender'], $data['position'], $data['email'], $data['section']);
        return $stmt->execute();
    }

    public function readAll() {
        $result = $this->conn->query("SELECT * FROM employees ORDER BY id DESC");
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE employees SET first_name=?, last_name=?, gender=?, position=?, email=?, section=? WHERE id=?");
        $stmt->bind_param("ssssssi", $data['first_name'], $data['last_name'], $data['gender'], $data['position'], $data['email'], $data['section'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>