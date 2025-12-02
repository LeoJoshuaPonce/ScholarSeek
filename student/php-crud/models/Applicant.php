<?php
namespace Models;

use Config\Database;
use PDO;

require_once __DIR__ . '/../config/Database.php';

class Applicant
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // CREATE
    public function register($firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email, $password)
    {
        $sql = "INSERT INTO applicants (firstName, lastName, age, address, academicBackground, financialStatus, educationalLevel, email, password) 
                VALUES (:firstName, :lastName, :age, :address, :academicBackground, :financialStatus, :educationalLevel, :email, :password)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':academicBackground', $academicBackground);
        $stmt->bindParam(':financialStatus', $financialStatus);
        $stmt->bindParam(':educationalLevel', $educationalLevel);
        $stmt->bindParam(':email', $email);

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bindParam(':password', $hashedPassword);
        
        if($this->hasDuplicateEmail($email)) {
            return false; 
        }
       
        return $stmt->execute();
    }
    
    // READ
    public function getApplicant()
    {
        $sql = "SELECT * FROM applicants";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getApplicantById($id)
    {
        $sql = "SELECT * FROM applicants WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // UPDATE
    public function editApplicant($id, $firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email)
    {
        $sql = "UPDATE applicants 
                SET firstName = :firstName, 
                    lastName = :lastName, 
                    age = :age, 
                    address = :address, 
                    academicBackground = :academicBackground, 
                    financialStatus = :financialStatus, 
                    educationalLevel = :educationalLevel, 
                    email = :email 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':academicBackground', $academicBackground);
        $stmt->bindParam(':financialStatus', $financialStatus);
        $stmt->bindParam(':educationalLevel', $educationalLevel);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // DELETE
    public function deleteApplicant($id)
    {
        $sql = "DELETE FROM applicants WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function login($email, $password)
    {
        $sql = "SELECT * FROM applicants WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $applicant = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($applicant && password_verify($password, $applicant['password'])) {
            return $applicant; // Return applicant data for session storage
        }
        return false; 
    }
    
    public function hasDuplicateEmail($email)
    {
        $sql = "SELECT COUNT(*) FROM applicants WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $count = $stmt->fetchColumn();
        return $count > 0;
    }
}