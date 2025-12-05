<?php
    class Load {
        public function view($name_view, $data = null) {
            if (is_array($data)) {
                extract($data);
            }
            
            $view_path = 'views/' . $name_view;
            
            if (file_exists($view_path)) {
                include $view_path;
            } else {
                die("View not found: $view_path");
            }
        }
    }