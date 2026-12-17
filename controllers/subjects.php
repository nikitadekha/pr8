<?php

class SubjectsController {
    public $model;

    public function __construct() {
        $this->model = new SubjectsModel();
    }

    public function redirect($url) {
        if ($url) {
            header('Location: ' . $url);
            exit;
        }
    }

    public function index() {
        $subjects = $this->model->getAll();
        include 'views/subjects.php';
    }

    public function add() {
        if (!empty($_POST['name'])) {
            $this->model->add();
        }
        $this->redirect('/pr8/index.php/subjects');
    }

    public function actions() {
        if (!empty($_POST['delete'])) $this->model->delete();
        if (!empty($_POST['update'])) $this->model->update();
        $this->redirect('/pr8/index.php/subjects');
    }
}
?>