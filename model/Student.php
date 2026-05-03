<?php
require_once __DIR__ . '/Database.php';

class Student
{
    public static function all()
    {
        $conn = Database::getConnection();
        $stmt = mysqli_prepare($conn, 'SELECT * FROM students');
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $students = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);
        return $students;
    }

    public static function find($id)
    {
        $conn = Database::getConnection();
        $stmt = mysqli_prepare($conn, 'SELECT * FROM students WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $student = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        return $student;
    }

    public static function create(array $data)
    {
        $conn = Database::getConnection();
        $stmt = mysqli_prepare($conn, 'INSERT INTO students (name, email, registration_no, department) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $data['name'], $data['email'], $data['registration_no'], $data['department']);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }

    public static function update($id, array $data)
    {
        $conn = Database::getConnection();
        $stmt = mysqli_prepare($conn, 'UPDATE students SET name = ?, email = ?, registration_no = ?, department = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'ssssi', $data['name'], $data['email'], $data['registration_no'], $data['department'], $id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }

    public static function delete($id)
    {
        $conn = Database::getConnection();
        $stmt = mysqli_prepare($conn, 'DELETE FROM students WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }
}

