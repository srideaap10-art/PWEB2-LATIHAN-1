<?php 

require_once 'Mahasiswa.php';
require_once 'Dosen.php';
require_once 'Staff.php'; 

$mahasiswa = new Mahasiswa('Budi');
$dosen = new Dosen('Dr.Siti');
$staff = new Staff('Rina', 'Keuangan'); 

echo "Info User:<br>";
echo $mahasiswa->getUsername() . " adalah seorang " . $mahasiswa->getRole() . "<br>";
echo $dosen->getUsername() . " adalah seorang " . $dosen->getRole() . "<br>";
echo $staff->getUsername() . " adalah seorang " . $staff->getRole() . 
     " dari departemen " . $staff->getDepartemen() . "<br>"; 

echo "<hr>";

function tampilkanInfoUser(User $user)
{
    echo "Polymorphism: " . $user->getUsername() . 
         " memiliki peran sebagai " . $user->getRole() . "<br>";
}

tampilkanInfoUser($mahasiswa);
tampilkanInfoUser($dosen);
tampilkanInfoUser($staff); 

echo "<hr>";

$dosen->kirimNotifikasi("Jadwal kuliah besok dibatalkan");

echo "<hr>";
echo "=== TEST LOGIN ===<br>";

$mahasiswa->login("Budi", "1234");
$dosen->login("Dr.Siti", "9999");

echo "<hr>";

echo "<h3>=== LATIHAN 3: Polymorphism Lebih Kompleks ===</h3>";

$users = [$mahasiswa, $dosen, $staff]; 

foreach ($users as $user) {
    
    echo $user->getUsername() . " adalah seorang " . $user->getRole();

    if (method_exists($user, 'getDepartemen')) {
        echo " dari departemen " . $user->getDepartemen();
    }

    echo "<br>";

    if ($user instanceof Login) {
        $user->login($user->getUsername(), "1234");
    }

    echo "<hr>";
}

// kirim notifikasi oleh dosen
$dosen->kirimNotifikasi("Tugas dikumpulkan minggu depan!");

?>
