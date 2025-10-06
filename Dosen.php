<?php
require_once 'User.php';
require_once 'Notifikasi.php';
require_once 'Login.php';

class Dosen extends User implements Notifikasi
{
    public function __construct($nama)
    {
        parent::__construct($nama);
        $this->role = "Dosen"; 
    }

    public function getRole()
    {
        return $this->role;
    }

    public function kirimNotifikasi($pesan)
    {
        echo "Mengirim notifikasi ke Dosen {$this->username}: {$pesan}<br>";
    }

    public function login($username, $password)
    {
        if ($password === "1234") {
            echo "Login berhasil untuk Dosen " . $username . "<br>";
        } else {
            echo "Login gagal untuk Dosen " . $username . "<br>";
        }
    }
}

