<?php
require_once __DIR__ . '/conexion.php';

class Usuario extends Conexion {

    public function __construct() {
        parent::__construct();
    }

    // LOGIN
    public function login($email, $password) {

        $sql = "SELECT * FROM usuarios WHERE email_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $usuario = $res->fetch_assoc();

            if (password_verify($password, $usuario['password_usuario'])) {
                return $usuario;
            }
        }

        return false;
    }
    public function crear($nombre, $email, $password, $rol) {

    // Verificar si el email ya existe
    $check = $this->db->prepare(
        "SELECT id_usuario FROM usuarios WHERE email_usuario = ?"
    );
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        return "El email ya está registrado.";
    }
    $check->close();

    // Hashear contraseña
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Insertar usuario
    $stmt = $this->db->prepare(
        "INSERT INTO usuarios 
        (nombre_completo, email_usuario, password_usuario, rol_usuario, fecha_creacion) 
        VALUES (?, ?, ?, ?, NOW())"
    );

    if (!$stmt) {
        return "Error al preparar la consulta.";
    }

    $stmt->bind_param("ssss", $nombre, $email, $password_hash, $rol);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error al crear el usuario.";
    }
}


    // OBTENER USUARIO POR ID
    public function obtenerPorId($id) {
        $sql = "SELECT id_usuario, nombre_completo, rol_usuario 
                FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
