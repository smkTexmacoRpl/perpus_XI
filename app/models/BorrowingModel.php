<?php
class BorrowingModel
{
 private $conn;
 private $table_name = "tabel_borrowings";

 public function __construct($db)
 {
  $this->conn = $db;
 }

 public function getAllBorrowings()
 {
  $query = "SELECT br.*, u.name as user_name, b.title as book_title
                  FROM " . $this->table_name . " br
                  JOIN tabel_users u ON br.user_id = u.id
                  JOIN tabel_books b ON br.book_id = b.id
                  ORDER BY br.borrow_date DESC";
  $stmt = $this->conn->prepare($query);
  $stmt->execute();
  return $stmt;
 }

 public function getBorrowingById($id)
 {
  $query = "SELECT br.*, u.name as user_name, b.title as book_title, b.isbn
                  FROM " . $this->table_name . " br
                  JOIN tabel_users u ON br.user_id = u.id
                  JOIN tabel_books b ON br.book_id = b.id
                  WHERE br.id = ?";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $id);
  $stmt->execute();
  return $stmt->fetch(PDO::FETCH_ASSOC);
 }

 public function getUserBorrowings($user_id)
 {
  $query = "SELECT br.*, b.title, b.author, b.isbn
                  FROM " . $this->table_name . " br
                  JOIN tabel_books b ON br.book_id = b.id
                  WHERE br.user_id = ?
                  ORDER BY br.borrow_date DESC";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $user_id);
  $stmt->execute();
  return $stmt;
 }

 public function createBorrowing($user_id, $book_id, $borrow_date, $return_due_date)
 {
  $query = "INSERT INTO " . $this->table_name . "
                  SET user_id=:user_id, book_id=:book_id, borrow_date=:borrow_date, return_due_date=:return_due_date";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":user_id", $user_id);
  $stmt->bindParam(":book_id", $book_id);
  $stmt->bindParam(":borrow_date", $borrow_date);
  $stmt->bindParam(":return_due_date", $return_due_date);

  return $stmt->execute();
 }

 public function returnBook($id, $return_date, $fine = 0)
 {
  $query = "UPDATE " . $this->table_name . "
                  SET return_date=:return_date, fine=:fine, status='returned'
                  WHERE id=:id";
  $stmt = $this->conn->prepare($query);

  $stmt->bindParam(":return_date", $return_date);
  $stmt->bindParam(":fine", $fine);
  $stmt->bindParam(":id", $id);

  return $stmt->execute();
 }

 public function isBookBorrowed($book_id)
 {
  $query = "SELECT COUNT(*) as count FROM " . $this->table_name . "
                  WHERE book_id = ? AND status = 'borrowed'";
  $stmt = $this->conn->prepare($query);
  $stmt->bindParam(1, $book_id);
  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  return $result['count'] > 0;
 }

 public function getOverdueBorrowings()
 {
  $query = "SELECT br.*, u.name as user_name, b.title as book_title
                  FROM " . $this->table_name . " br
                  JOIN tabel_users u ON br.user_id = u.id
                  JOIN tabel_books b ON br.book_id = b.id
                  WHERE br.return_due_date < CURDATE() AND br.status = 'borrowed'";
  $stmt = $this->conn->prepare($query);
  $stmt->execute();
  return $stmt;
 }
}
