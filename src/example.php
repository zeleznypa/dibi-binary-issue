<?php

declare(strict_types=1);

use Symfony\Component\Uid\UuidV7;

require __DIR__ . '/../vendor/autoload.php';

$databaseFile = __DIR__.'/sample.db';
unlink($databaseFile);
file_put_contents($databaseFile, '');

$connection = dibi::connect([
    'driver' => 'sqlite',
    'database' => $databaseFile,
]);

$connection->query("CREATE TABLE Person (`id` BLOB PRIMARY KEY, `firstName` TEXT NOT NULL, `lastName` TEXT NOT NULL);");
$connection->query("INSERT INTO Person (`id`, `firstName`, `lastName`) VALUES (x'007f138c2c007ce8849e378f4e374e6a', 'Homer', 'Simpson');");

$uuid = UuidV7::fromString('007f138c-2c00-7ce8-849e-378f4e374e6a')->toBinary();

// Works well
echo "select by %bin\n";
$personBin = $connection->command()->select('[*]')->from('Person')->where('[id] = %bin', $uuid)->fetch();
var_dump($personBin);
echo "OK\n\n";

echo "select by ?\n";
$personNormal = $connection->command()->select('[*]')->from('Person')->where('[id] = ?', $uuid)->fetch();
var_dump($personNormal);
echo "NOK - Should be one\n\n";

echo "select by %in\n";

$personIn = $connection->command()->select('[*]')->from('Person')->where('[id] in %in', [$uuid])->fetchAll();
var_dump($personIn);
echo "NOK - Should contains one\n\n";