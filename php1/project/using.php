#!/usr/bin/env php
<?php include 'user.php';

$users = new User("Solo", 'Upthread', 'upthread@gmail.com', 'dft');

// $users->deleteUser();

$user = new User("Tole", 'Port Sacco', 'portsacco@gmail.com', 'zzz');

$user->deleteUser();

// $user->deleteUser();

$th = new User("Mghendi", "UPtread", "uptread@gmail.com", 'fdd');

$th->updateUser("email", "treadup@gmail.com");

$th->updateUserStatus($th->id, "Member");
?>