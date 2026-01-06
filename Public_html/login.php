<?php
session_start();
require_once 'includes/class_usuario.php';

if (isset($_SESSION['id_usuario'])) {
    header('Location: dashboard.php');
    exit;
}

$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {

        $usuarioObj = new Usuario();
        $usuario = $usuarioObj->login($email, $password);

        if ($usuario) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['rol_usuario'] = $usuario['rol_usuario'];
            $_SESSION['nombre_completo'] = $usuario['nombre_completo'];
            $_SESSION['email_usuario'] = $usuario['email_usuario'];

            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Email o contraseña incorrectos";
            $messageClass = "error";
        }
    } else {
        $message = "Completa todos los campos";
        $messageClass = "error";
    }
}
?>

<!DOCTYPE html> <html lang="es"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Login - La Llama Grill</title> <link rel="stylesheet" href="/assets/css/style.css"> <link rel="icon" href="../assets/img/Imagen1.png" type="image/png"> <style> .login-section { min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: var(--dark-bg); padding: 100px 0; } .login-container { background: var(--wood-bg); padding: 3rem; border-radius: 10px; box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4); width: 100%; max-width: 450px; border: 1px solid var(--primary-color); } .login-title { font-family: var(--font-serif); font-size: 2.5rem; text-align: center; margin-bottom: 2rem; color: var(--text-light); } .login-title span { color: var(--primary-color); } .form-group { margin-bottom: 1.5rem; } .form-group label { display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 500; } .form-group input { width: 100%; padding: 12px; background-color: var(--dark-bg); border: 1px solid var(--wood-bg); border-radius: 5px; color: var(--text-light); font-size: 1rem; font-family: var(--font-sans); transition: all 0.3s ease; } .form-group input:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(236, 82, 33, 0.2); } .btn-login { width: 100%; padding: 14px; background: var(--primary-color); color: var(--text-light); border: none; border-radius: 50px; cursor: pointer; font-size: 1rem; font-weight: 600; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; margin-top: 1rem; } .btn-login:hover { background: transparent; border: 2px solid var(--primary-color); color: var(--primary-color); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); } .login-message { text-align: center; margin-top: 1.5rem; padding: 10px; border-radius: 5px; font-weight: 500; } .login-message.error { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; border: 1px solid #dc3545; } .login-message.success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid #28a745; } .register-link { text-align: center; margin-top: 2rem; color: var(--text-muted); } .register-link a { color: var(--secondary-color); font-weight: 500; } .register-link a:hover { color: var(--primary-color); } @media (max-width: 768px) { .login-container { width: 90%; /* ocupa el 95% del ancho en pantallas pequeñas */ } } </style> </head> <body> <!-- You can include your header here if needed --> <!-- <header>...</header> --> <section class="login-section"> <div class="login-container"> <h1 class="login-title">Iniciar Sesión</h1> <?php if (!empty($message)): ?> <div class="login-message <?php echo $messageClass; ?>"> <?php echo $message; ?> </div> <?php endif; ?> <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> <div class="form-group"> <label for="email">Email</label> <input type="email" id="email" name="email" placeholder="tu@email.com" required> </div> <div class="form-group"> <label for="password">Contraseña</label> <input type="password" id="password" name="password" placeholder="Tu contraseña" required> </div> <button type="submit" class="btn-login">Iniciar Sesión</button> </form> </div> </section> </body> </html>
