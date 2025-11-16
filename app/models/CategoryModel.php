<?php
class CategoryModel
{
 private $conn;
 private $table_name = "tabel_categories";

 public function __construct($db)
 {
  $this->conn = $db;
 }

 public function getAllCategories()
 {
  $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
  $stmt = $this->conn->prepare($query);
  $stmt->execute();
  return $stmt;
 }

 public function getCategoryById($id)
 {
  $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  $stmt->execute();
  return $stmt->fetch(PDO::FETCH_ASSOC);
 }

 public function createCategory($name)
 {
  $query = "INSERT INTO " . $this->table_name . " SET name=:name";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(":name", $name);
  return $stmt->execute();
 }

 public function updateCategory($id, $name)
 {
  $query = "UPDATE " . $this->table_name . " SET name=:name WHERE id=:id";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":id", $id);
  return $stmt->execute();
 }

 public function deleteCategory($id)
 {
  $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  return $stmt->execute();
 }
}
