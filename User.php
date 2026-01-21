<?php
class User {
    private $name;
    private $email;
    private $password;

    
    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    
    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }

    
    public function login($inputEmail, $inputPassword) {
        if ($inputEmail === $this->email && $inputPassword === $this->password) {
            return "Đăng nhập thành công";
        }
        return "Sai thông tin";
    }
}

// Test
$user = new User("Minh", "minh@gmail.com", "123456");

echo $user->login("minh@gmail.com", "123456");
