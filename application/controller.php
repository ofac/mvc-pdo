<?php
    class Controller {
        public $load;
        public $model;
        
        public function __construct() {
            $this->load = new Load();
            $this->model = new Model();
            $this->handleRequest();
        }
        
        private function handleRequest() {
            $method = $_GET['method'] ?? 'index';
            $id = $_GET['id'] ?? $_POST['id'] ?? null;
            
            switch ($method) {
                case 'show':
                    $this->show($id);
                    break;
                case 'add':
                    $this->add();
                    break;
                case 'edit':
                    $this->edit($id);
                    break;
                case 'store':
                    $this->store();
                    break;
                case 'update':
                    $this->update();
                    break;
                case 'delete':
                    $this->delete($id);
                    break;
                default:
                    $this->index();
                    break;
            }
        }
        
        private function index() {
            $pokemons = $this->model->listPokemons();
            $this->load->view('welcome.php', ['pokemons' => $pokemons]);
        }
        
        private function show($id) {
            $pokemon = $this->model->showPokemon($id);
            $this->load->view('show.php', ['pokemon' => $pokemon]);
        }
        
        private function add() {
            $this->load->view('add.php');
        }
        
        private function store() {
            $name = trim($_POST['name'] ?? '');
            $type = trim($_POST['type'] ?? '');
            
            if (!empty($name) && !empty($type)) {
                $this->model->addPokemon($name, $type);
            }
            
            header('Location: ' . url());
            exit();
        }
        
        private function edit($id) {
            $pokemon = $this->model->showPokemon($id);
            $this->load->view('edit.php', ['pokemon' => $pokemon]);
        }
        
        private function update() {
            $id = $_POST['id'] ?? 0;
            $name = trim($_POST['name'] ?? '');
            $type = trim($_POST['type'] ?? '');
            
            if ($id > 0 && !empty($name) && !empty($type)) {
                $this->model->updatePokemon($id, $name, $type);
            }
            
            header('Location: ' . url());
            exit();
        }
        
        private function delete($id) {
            if ($id > 0) {
                $this->model->deletePokemon($id);
            }
            
            header('Location: ' . url());
            exit();
        }
    }