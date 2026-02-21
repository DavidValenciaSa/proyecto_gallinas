<?php
require 'conexion.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action == 'load') {

    $stmt = $pdo->query("SELECT * FROM usuarios");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action == 'insert') {

    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nombre, edad, email) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $edad, $email]);

    echo json_encode(['id' => $pdo->lastInsertId()]);
}

if ($action == 'update') {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nombre=?, edad=?, email=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $edad, $email, $id]);

    echo json_encode(['status' => 'ok']);
}

if ($action == 'delete') {

    $id = $_POST['id'];

    $sql = "DELETE FROM usuarios WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    echo json_encode(['status' => 'deleted']);
}
