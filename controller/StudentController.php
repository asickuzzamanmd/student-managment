<?php
require_once __DIR__ . '/../model/Student.php';

class StudentController
{
    public function index()
    {
        $students = Student::all();
        $title = 'Student Management';
        $message = $_GET['message'] ?? '';
        require __DIR__ . '/../views/list.php';
    }

    public function create()
    {
        $student = [
            'id' => null,
            'name' => '',
            'email' => '',
            'registration_no' => '',
            'department' => '',
        ];
        $title = 'Add Student';
        $formAction = 'add';
        $buttonText = 'Add Student';
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'registration_no' => trim($_POST['registration_no'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
            ];

            if (Student::create($student)) {
                $message = 'Student added successfully!';
                $student = [
                    'id' => null,
                    'name' => '',
                    'email' => '',
                    'registration_no' => '',
                    'department' => '',
                ];
            } else {
                $message = 'Unable to add student. Please try again.';
            }
        }

        require __DIR__ . '/../views/form.php';
    }

    public function edit()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $student = Student::find($id);

        if (!$student) {
            header('Location: index.php');
            exit;
        }

        $title = 'Edit Student';
        $formAction = 'edit&id=' . $id;
        $buttonText = 'Update Student';
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'registration_no' => trim($_POST['registration_no'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
            ];

            if (Student::update($id, $data)) {
                $message = 'Student updated successfully!';
                $student = Student::find($id);
            } else {
                $message = 'Unable to update student. Please try again.';
            }
        }

        require __DIR__ . '/../views/form.php';
    }

    public function delete()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id) {
            Student::delete($id);
        }

        header('Location: index.php');
        exit;
    }
}
