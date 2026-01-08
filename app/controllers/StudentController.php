<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    protected $student;
    protected $view;

    public function __construct($student, $view)
    {
        $this->student = $student;
        $this->view = $view; // Illuminate\View\Factory
    }

    public function index()
    {
        $students = $this->student->all();
        echo $this->view->make('students.index', ['students' => $students])->render();
    }

    public function create()
    {
        echo $this->view->make('students.create')->render();
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $course = $_POST['course'] ?? '';
        $this->student->create($name, $email, $course);
        header('Location: ?page=index');
        exit;
    }

    public function edit($id)
    {
        $student = $this->student->find((int)$id);
        echo $this->view->make('students.edit', ['student' => $student])->render();
    }

    public function update($id)
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $course = $_POST['course'] ?? '';
        $this->student->update((int)$id, $name, $email, $course);
        header('Location: ?page=index');
        exit;
    }

    public function delete($id)
    {
        $this->student->delete((int)$id);
        header('Location: ?page=index');
        exit;
    }
}
