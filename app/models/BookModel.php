<?php
class BookModel
{
 private $conn;
 private $table_name = "tabel_books";

 public function __construct($db)
 {
  $this->conn = $db;
 }

 public function getAllBooks()
 {
  $query = "SELECT b.*, c.name as category_name
                  FROM " . $this->table_name . " b
                  LEFT JOIN tabel_categories c ON b.category_id = c.id
                  ORDER BY b.created_at DESC";
  $stmt = $this->conn->prepare($query);
  $stmt->execute();
  return $stmt;
 }

 public function getBookById($id)
 {
  $query = "SELECT b.*, c.name as category_name
                  FROM " . $this->table_name . " b
                  LEFT JOIN tabel_categories c ON b.category_id = c.id
                  WHERE b.id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  $stmt->execute();
  return $stmt->fetch(PDO::FETCH_ASSOC);
 }

 public function createBook($title, $author, $isbn, $category_id, $stock)
 {
  $query = "INSERT INTO " . $this->table_name . "
                  SET title=:title, author=:author, isbn=:isbn, category_id=:category_id, stock=:stock";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":title", $title);
  $stmt->bindParam(":author", $author);
  $stmt->bindParam(":isbn", $isbn);
  $stmt->bindParam(":category_id", $category_id);
  $stmt->bindParam(":stock", $stock);

  return $stmt->execute();
 }

 public function updateBook($id, $title, $author, $isbn, $category_id, $stock)
 {
  $query = "UPDATE " . $this->table_name . "
                  SET title=:title, author=:author, isbn=:isbn, category_id=:category_id, stock=:stock
                  WHERE id=:id";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":title", $title);
  $stmt->bindParam(":author", $author);
  $stmt->bindParam(":isbn", $isbn);
  $stmt->bindParam(":category_id", $category_id);
  $stmt->bindParam(":stock", $stock);
  $stmt->bindParam(":id", $id);

  return $stmt->execute();
 }

 public function deleteBook($id)
 {
  $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  return $stmt->execute();
 }

 public function searchBooks($keyword)
 {
  $query = "SELECT b.*, c.name as category_name
                  FROM " . $this->table_name . " b
                  LEFT JOIN tabel_categories c ON b.category_id = c.id
                  WHERE b.title LIKE :keyword OR b.author LIKE :keyword OR c.name LIKE :keyword
                  ORDER BY b.title";
  $stmt = $this->conn->prepare($query);

  $keyword = "%{$keyword}%";
  $stmt->bindParam(":keyword", $keyword);
  $stmt->execute();

  return $stmt;
 }

 public function updateStock($id, $stock)
 {
  $query = "UPDATE " . $this->table_name . " SET stock=:stock WHERE id=:id";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(":stock", $stock);
  $stmt->bindParam(":id", $id);
  return $stmt->execute();
 }
}
