<?php

$host = "localhost";
$port = "5432";
$dbname = "shadowticketsupport";
$user = "postgres";
$pass = "3310904323";
 
try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
    exit;
}
 
$method = $_SERVER ['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

switch($method){
    case'GET': 
        if (isset($_GET['correo']) && isset($_GET['pass'])) { // Cambiado: ahora busca 'correo' y 'pass'
            $correo = $_GET['correo'];
            $pass = $_GET['pass'];

            // Consulta que selecciona todos los datos del usuario y el nombre del rol
            $stmt = $conn->prepare("
                SELECT u.*, r.Nombre_Rol 
                FROM usuarios u 
                JOIN roles r ON u.Id_rol = r.Id_Rol
                WHERE u.Correo = :correo AND u.Pass = :pass
            ");
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':pass', $pass); // Nota: Tu Pass es texto plano, por lo que se compara directamente.
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                // Retorna la información completa del usuario, incluyendo el Nombre_Rol
                echo json_encode(["success" => true, "user" => $data], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(["success" => false, "message" => "Credenciales inválidas"]);
            }
        }
    
    elseif (isset($_GET['id'])) {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = :id");
        $stmt->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    else {
        $stmt = $conn->query("SELECT * FROM usuarios ORDER BY id_usuario ASC");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    break;

    case 'POST':
        if (!isset($input['nombre']) || !isset($input['correo'])) {
            echo json_encode(["error" => "Datos incompletos"]);
            exit;
        }
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo) VALUES (:nombre, :correo)");
        $stmt->bindParam(':nombre', $input['nombre']);
        $stmt->bindParam(':correo', $input['correo']);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuario creado correctamente"]);
        } else {
            echo json_encode(["error" => "Error al insertar"]);
        }
    break;

    case 'PUT':
        if (!isset($_GET['id'])) {
            echo json_encode(["error" => "ID requerido"]);
            exit;
        }
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id_usuario = :id");
        $stmt->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $input['nombre']);
        $stmt->bindParam(':correo', $input['correo']);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuario actualizado"]);
        } else {
            echo json_encode(["error" => "Error al actualizar"]);
        }
    break;

    case 'DELETE':
        if (!isset($_GET['id'])) {
            echo json_encode(["error" => "ID requerido"]);
            exit;
        }
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
        $stmt->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuario eliminado"]);
        } else {
            echo json_encode(["error" => "Error al eliminar"]);
        }
    break;

    default:
        echo json_encode(["error" => "Método no permitido"]);
    break;

}
?>