<?php

class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('auth/login', ['title' => 'Iniciar sesion']);
    }

    public function register(): void
    {
        $this->view('auth/register', ['title' => 'Crear cuenta']);
    }

    public function store(): void
    {
        (new User())->create($_POST['name'], $_POST['email'], $_POST['password']);
        $this->redirect('/login');
    }

    public function authenticate(): void
    {
        $user = (new User())->findByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password_hash'])) {
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
            $this->redirect('/dashboard');
        }

        $this->view('auth/login', ['title' => 'Iniciar sesion', 'error' => 'Credenciales invalidas']);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }
}

