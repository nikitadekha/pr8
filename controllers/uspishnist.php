<?php

class UspishnistController {
    public $model;

    public function __construct() {
        $this->model = new UspishnistModel();
    }

    public function redirect($url) {
        if ($url) {
            header('Location: ' . $url);
            exit;
        }
    }

    public function index() {
        $records = $this->model->getAll();
        $students = $this->model->getStudents();
        $subjects = $this->model->getSubjects();
        include 'views/uspishnist.php';
    }

    public function add() {
        if (!empty($_POST['student_id']) && !empty($_POST['subject_id']) && !empty($_POST['mark'])) {
            $this->model->add();
        }
        $this->redirect('/pr8/index.php/uspishnist');
    }

    public function actions() {
        if (!empty($_POST['delete'])) $this->model->delete();
        if (!empty($_POST['update'])) $this->model->update();
        $this->redirect('/pr8/index.php/uspishnist');
    }
}
?>