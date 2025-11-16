<?php
class UserModel
{
 private $conn;
 private $table_name = "users";

 public function __construct($db)
 {
  $this->conn = $db;
 }

 public function login($email, $password)
 {
  $query = "SELECT id, name, email, password, role FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $email);
  $stmt->execute();

  if ($stmt->rowCount() > 0) {
   $row = $stmt->fetch(PDO::FETCH_ASSOC);
   if (password_verify($password, $row['password'])) {
    return $row;
   }
  }
  return false;
 }

 public function register($name, $email, $password, $role = 'anggota')
 {
  $query = "INSERT INTO " . $this->table_name . " SET name=:name, email=:email, password=:password, role=:role";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":email", $email);
  $stmt->bindParam(":role", $role);

  $password_hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt->bindParam(":password", $password_hash);

  if ($stmt->execute()) {
   return true;
  }
  return false;
 }

 public function getAllUsers()
 {
  $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
  $stmt = $this->conn->prepare($query);
  $stmt->execute();
  return $stmt;
 }

 public function getUserById($id)
 {
  $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  $stmt->execute();
  return $stmt->fetch(PDO::FETCH_ASSOC);
 }

 public function updateUser($id, $name, $email, $role)
 {
  $query = "UPDATE " . $this->table_name . " SET name=:name, email=:email, role=:role WHERE id=:id";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":email", $email);
  $stmt->bindParam(":role", $role);
  $stmt->bindParam(":id", $id);

  return $stmt->execute();
 }

 public function deleteUser($id)
 {
  $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  return $stmt->execute();
 }
}
