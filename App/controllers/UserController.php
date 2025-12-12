<?php

namespace App\controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;

class UserController
{

  protected $db;

  public function __construct()
  {
    $config = require basePath('config/db.php');
    $this->db = new Database($config);
  } 
    /**
     * Show the login page
     * 
     * @return void
     */

    public function login()
    {
        loadView('users/login');
    }

    /**
     * Show the register/create page
     * 
     * @return void
     */

    public function create()
    {
        loadView('users/create');
    }

    /**
     * Store a new user
     * 
     * @return void
     */

    public function store()
     {
       // inspectAndDie('store');
       $name = htmlspecialchars($_POST['name']);
       $email = htmlspecialchars($_POST['email']);
       $city = htmlspecialchars($_POST['city']);
       $state = htmlspecialchars($_POST['state']);
       $password =htmlspecialchars( $_POST['password']);
       $password_confirmation =htmlspecialchars( $_POST['password_confirmation']);

       $errors = [];

     // Validation

        if (!Validation::email($email)) {
        $errors[] = "Invalid email address.";   
        }

        if (!Validation::string($name, 2, 50)) {
        $errors[] = "Name must be between 3 and 50 characters.";
        }

        if (!Validation::string($password, 6, 50)) {
        $errors[] = "Password must be at least 6 characters.";  
        }
        
        if (!Validation::match($password, $password_confirmation)) {
        $errors['password_confirmation'] = "Passwords do not match.";  
        }

        if (!empty($errors)) {
            loadView('users/create', [
                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'city' => $city,
                    'state' => $state,
                ],
            ]);
            exit;
        }

        //check if email already exists
        $user = $this->db->query('SELECT * FROM users WHERE email = :email', ['email' => $email])->fetch();

        if($user){
            $errors['email'] = "Email already exists.";
            loadView('users/create', [
                'errors' => $errors,
            ]);
            exit;
        }

        //create user Account
        $params = [
            'name' => $name,
            'email' => $email,
            'city' => $city,
            'state' => $state,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $this->db->query('INSERT INTO users (name, email, city, state, password) VALUES (:name, :email, :city, :state, :password)', $params);

        //get the user ID
        $userId = $this->db->conn->lastInsertId();

        Session::set('user',[
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'city' => $city,
            'state' => $state,
        ]) ;

        //inspectAndDie($userId);

        redirect('/');
    }

    /**
     * Logout the user
     * 
     * @return void
     */

    public function logout()
    {
        Session::clearAll();

        $params = session_get_cookie_params();
        setcookie('PHPSESSED', '', time() - 86400, $params['domain']);

        redirect('/auth/login');
    }

    /**
     * Authenticate user with email and password
     * 
     * @return void
     */

    public function authenticate()
    {
        $email = htmlspecialchars($_POST['email']);
        $password =htmlspecialchars( $_POST['password']);

        $errors = [];

        // Validation

        if (!Validation::email($email)) {
        $errors['email'] = "please enter a valid email address.";   
        }

        if (!Validation::string($password, 6, 50)) {
        $errors[] = "Password must be at least 6 characters.";  
        }

        if (!empty($errors)) {
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //check for Email
        $params = [
            'email' => $email,
        ];

        $user = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();

        if(!$user){
            $errors['email'] = "Invalid credentials.";
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //check if password is correct
        if(!password_verify($password, $user->password)){
            $errors['email'] = "Invalid credentials.";
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //set session
        Session::set('user',[
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'city' => $user->city,
            'state' => $user->state,
        ]) ;

        redirect('/');

    }


}