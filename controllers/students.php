<?php

class StudentsController {
    public $model;

    public function __construct() {
        $this->model = new StudentsModel();
    }

    public function redirect($url) {
        if ($url) {
            header('Location: ' . $url);
            exit;
        }
    }

    public function index() {
        $students = $this->model->getAll();
        $groups = $this->model->getGroups();
        include 'views/students.php';
    }

    public function add() {
        if (!empty($_POST['name']) && !empty($_POST['group_id'])) {
            $this->model->add();
        }
        $this->redirect('/pr8/index.php/students');
    }

    public function actions() {
        if (!empty($_POST['delete'])) $this->model->delete();
        if (!empty($_POST['update'])) $this->model->update();
        $this->redirect('/pr8/index.php/students');
    }
}
?>