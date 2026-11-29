project/
├── composer.json
├── index.php
└── app/
    ├── Models/User.php
    ├── Helpers/Format.php
    └── Services/UserService.php

# ==================================================
namespace digunakan untuk nama lengkap (alamat) class  pada file deklarasi class
# ==================================================
# app/Models/User.php
<?php
namespace App\Models;

class User
{
    public function __construct(
        public string $name,
        public string $email
    ) {}
}

# app/Helpers/Format.php
<?php
namespace App\Helpers;

class Format
{
    public static function title(string $text): string
    {
        return ucwords($text);
    }
}

use digunakan untuk mentioning nama pendek jadi nama lengkap (tidak memuat file) class pada file yang menerapkan class agar bisa dijalankan otomatis dengan autoload saat class digunakan
# ==================================================
# app/Services/UserService.php
<?php
namespace App\Services;

use App\Models\User;
use App\Helpers\Format;

class UserService
{
    public function create(string $name, string $email): User
    {
        return new User(Format::title($name), $email);
    }
}

# ==================================================
autoload digunakan untuk menjalankan otomatis file class yang digunakan (sangat berfungsi terutama ketika file class berlapis, seperti contoh di atas class UserService disusun dengan class User dan Format sehingga saat UserService dijalankan maka class User dan class Format otomatis dijalankan juga)
# ==================================================
# index.php
<?php
require 'vendor/autoload.php';

use App\Services\UserService;

$service = new UserService();
$user = $service->create('budi santoso', 'budi@mail.com');

echo $user->name;   // Budi Santoso
echo $user->email;  // budi@mail.com