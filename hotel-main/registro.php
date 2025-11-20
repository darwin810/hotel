<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $tipo_doc = $_POST['tipo_doc'];
    $num_doc = $_POST['num_doc'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Registrar cliente
    $stmt = $conn->prepare("INSERT INTO cliente (tipo_doc, num_doc, nombres, apellidos, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $tipo_doc, $num_doc, $nombres, $apellidos, $email);
    $stmt->execute();
    $id_cliente = $stmt->insert_id;

    // Crear usuario asociado
    $stmt2 = $conn->prepare("INSERT INTO usuario (username, password, nombres, apellidos, email, rol, id_cliente) VALUES (?, ?, ?, ?, ?, 'cliente', ?)");
    $stmt2->bind_param("sssssi", $username, $password, $nombres, $apellidos, $email, $id_cliente);
    $stmt2->execute();

    header("Location: login.php?registro=ok");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - <?= NOMBRE_HOSTAL ?></title>
</head>
<body>
<h2>Registro de cliente</h2>
<form method="POST">
    <label>Nombres:</label><br><input type="text" name="nombres" required><br>
    <label>Apellidos:</label><br><input type="text" name="apellidos" required><br>
    <label>Tipo Documento:</label><br>
    <select name="tipo_doc">
        <option>DNI</option><option>CE</option><option>pasaporte</option>
    </select><br>
    <label>N° Documento:</label><br><input type="text" name="num_doc" required><br>
    <label>Email:</label><br><input type="email" name="email"><br>
    <label>Usuario:</label><br><input type="text" name="username" required><br>
    <label>Contraseña:</label><br><input type="password" name="password" required><br><br>
    <button type="submit">Registrar</button>
</form>
    <style>
        body, html {
            font-family: Arial, sans-serif;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #65A192;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body {
            min-height: 100vh;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 1.2em;
            color: #3D3D3D;
            font-size: 2em;
        }

        form {
            background-color: white;
            padding: 40px;
            border-radius: 3px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        label {
            display: block;
            color: #3D3D3D;
            font-weight: 600;
            margin-bottom: 5px;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            border-radius: 1px;
            background-color: #f2f2f2;
            box-shadow: 0px 2px 2px #D6D6D6;
            border: none;
            padding: 10px;
            margin-bottom: 15px;
            width: 100%;
            box-sizing: border-box;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            box-shadow: none;
            outline: 2px solid #33A192;
        }

        button[type="submit"] {
            margin-top: 1.2em;
            display: block;
            width: 100%;
            background-color: #33A192;
            color: white;
            border: none;
            padding: 12px;
            text-transform: uppercase;
            font-weight: 500;
            font-size: 1.1em;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #2a8a7c;
        }

        button[type="submit"]:active {
            transform: scale(0.98);
        }

        br {
            display: none;
        }
    </style>
</body>
</html>
