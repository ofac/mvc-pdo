<?php
    function parseFriendlyURL() {
        $request_uri = $_SERVER['REQUEST_URI'];
        $script_name = $_SERVER['SCRIPT_NAME'];
        
        $request_uri = strtok($request_uri, '?');
        
        if ($script_name === '/index.php' || $script_name === 'index.php') {
            $base_path = '';
            $path = substr($request_uri, 1);
        } else {
            $base_path = dirname($script_name);
            $path = substr($request_uri, strlen($base_path) + 1);
        }
        
        if (empty($path) || $path === '/') {
            return ['method' => 'index'];
        }
        

        $path     = rtrim($path, '/');
        $segments = explode('/', $path);
        $method   = $segments[0];
        $id       = isset($segments[1]) ? $segments[1] : null;
        
        return [
            'method' => $method,
            'id' => $id
        ];
    }

    $url_data = parseFriendlyURL();

    if (isset($url_data['method'])) {
        $_GET['method'] = $url_data['method'];
    }
    if (isset($url_data['id'])) {
        $_GET['id'] = $url_data['id'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['method'])) {
        $_GET['method'] = $_POST['method'];
    }

    function url($path = '') {
        $base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base_url === '\\' || $base_url === '.') {
            $base_url = '';
        }
        
        if (empty($path)) {
            return $base_url . '/';
        }
        
        return $base_url . '/' . ltrim($path, '/');
    }

    require 'application/mvc.php';