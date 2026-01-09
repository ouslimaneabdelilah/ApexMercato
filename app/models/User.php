<?php

namespace App\Models;
use App\Core\Database\Attributes\Column;
class User
{
    #[Column(name: 'id', type: 'INT')]
    private ?int $id = null;
    #[Column(name: 'username', type: 'VARCHAR',length: 255)]
    private string $username;
    #[Column(name: 'role', length: 50, type: 'VARCHAR')]
    private string $role;
    #[Column(name: 'password', type: 'VARCHAR',length:255)]
    private string $password;
    #[Column(name: 'email', type: 'VARCHAR',length:255)]
    private string $email;

    public function setId(int $id)
    {
        $this->id = $id;
    }
    public function setUsername(string $username)
    {
        $this->username = $username;
    }
    public function setRole(string $role)
    {
        $this->role = $role;
    }
    public function setPassword(string $password)
    {
        $this->password = $password;
    }
    public function setEmail(string $email)
    {
        $this->email = $email;
    }
    public function getEmail()
    {
        return $this->email ;
    }
    public function getId()
    {
        return $this->id ;
    }
    public function getName()
    {
        return $this->username;
    }
    public function getRole()
    {
       return $this->role;
    }
    public function getPassword()
    {
        return $this->password;
    }
}
