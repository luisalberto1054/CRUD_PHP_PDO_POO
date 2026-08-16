<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../models/Inscripcion.php';

$db = (new Database())->connect();
$estudianteModel = new Estudiante($db);
$cursoModel = new Curso($db);
$inscripcionModel = new Inscripcion($db);

$mensaje = '';
$error = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';

        if ($accion === 'crear_estudiante') {
            $estudianteModel->create(
                trim($_POST['nombres']),
                trim($_POST['apellidos']),
                trim($_POST['email'])
            );
            $mensaje = 'Estudiante creado correctamente.';
        }

        if ($accion === 'editar_estudiante') {
            $estudianteModel->update(
                (int)$_POST['id'],
                trim($_POST['nombres']),
                trim($_POST['apellidos']),
                trim($_POST['email'])
            );
            $mensaje = 'Estudiante actualizado correctamente.';
        }

        if ($accion === 'eliminar_estudiante') {
            $estudianteModel->delete((int)$_POST['id']);
            $mensaje = 'Estudiante eliminado correctamente.';
        }

        if ($accion === 'crear_curso') {
            $cursoModel->create(
                trim($_POST['nombre']),
                trim($_POST['descripcion']),
                (int)$_POST['creditos']
            );
            $mensaje = 'Curso creado correctamente.';
        }

        if ($accion === 'editar_curso') {
            $cursoModel->update(
                (int)$_POST['id'],
                trim($_POST['nombre']),
                trim($_POST['descripcion']),
                (int)$_POST['creditos']
            );
            $mensaje = 'Curso actualizado correctamente.';
        }

        if ($accion === 'eliminar_curso') {
            $cursoModel->delete((int)$_POST['id']);
            $mensaje = 'Curso eliminado correctamente.';
        }

        if ($accion === 'crear_inscripcion') {
            $inscripcionModel->create(
                (int)$_POST['estudiante_id'],
                (int)$_POST['curso_id'],
                $_POST['fecha_inscripcion']
            );
            $mensaje = 'Inscripción registrada correctamente.';
        }

        if ($accion === 'eliminar_inscripcion') {
            $inscripcionModel->delete((int)$_POST['id']);
            $mensaje = 'Inscripción eliminada correctamente.';
        }
    }
} catch (PDOException $e) {
    $error = 'No se pudo completar la operación. Verifique que los datos no estén duplicados.';
}

$editarEstudiante = isset($_GET['editar_estudiante'])
    ? $estudianteModel->find((int)$_GET['editar_estudiante']) : null;
$editarCurso = isset($_GET['editar_curso'])
    ? $cursoModel->find((int)$_GET['editar_curso']) : null;

$estudiantes = $estudianteModel->all();
$cursos = $cursoModel->all();
$inscripciones = $inscripcionModel->all();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CRUD Académico - PHP PDO POO</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>CRUD Académico</h1>
    <p>PHP + PDO + Programación Orientada a Objetos</p>
</header>

<main>
<?php if ($mensaje): ?><div class="alert ok"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<section>
<h2><?= $editarEstudiante ? 'Editar estudiante' : 'Nuevo estudiante' ?></h2>
<form method="post">
<input type="hidden" name="accion" value="<?= $editarEstudiante ? 'editar_estudiante' : 'crear_estudiante' ?>">
<?php if ($editarEstudiante): ?><input type="hidden" name="id" value="<?= $editarEstudiante['id'] ?>"><?php endif; ?>
<input name="nombres" placeholder="Nombres" required value="<?= htmlspecialchars($editarEstudiante['nombres'] ?? '') ?>">
<input name="apellidos" placeholder="Apellidos" required value="<?= htmlspecialchars($editarEstudiante['apellidos'] ?? '') ?>">
<input type="email" name="email" placeholder="Correo" required value="<?= htmlspecialchars($editarEstudiante['email'] ?? '') ?>">
<button>Guardar</button>
<?php if ($editarEstudiante): ?><a class="cancel" href="index.php">Cancelar</a><?php endif; ?>
</form>

<table><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
<?php foreach ($estudiantes as $e): ?>
<tr><td><?= $e['id'] ?></td><td><?= htmlspecialchars($e['nombres'].' '.$e['apellidos']) ?></td><td><?= htmlspecialchars($e['email']) ?></td>
<td><a href="?editar_estudiante=<?= $e['id'] ?>">Editar</a>
<form class="inline" method="post"><input type="hidden" name="accion" value="eliminar_estudiante"><input type="hidden" name="id" value="<?= $e['id'] ?>"><button class="danger" onclick="return confirm('¿Eliminar estudiante?')">Eliminar</button></form></td></tr>
<?php endforeach; ?></table>
</section>

<section>
<h2><?= $editarCurso ? 'Editar curso' : 'Nuevo curso' ?></h2>
<form method="post">
<input type="hidden" name="accion" value="<?= $editarCurso ? 'editar_curso' : 'crear_curso' ?>">
<?php if ($editarCurso): ?><input type="hidden" name="id" value="<?= $editarCurso['id'] ?>"><?php endif; ?>
<input name="nombre" placeholder="Nombre del curso" required value="<?= htmlspecialchars($editarCurso['nombre'] ?? '') ?>">
<input name="descripcion" placeholder="Descripción" value="<?= htmlspecialchars($editarCurso['descripcion'] ?? '') ?>">
<input type="number" name="creditos" min="1" max="20" required value="<?= htmlspecialchars($editarCurso['creditos'] ?? 1) ?>">
<button>Guardar</button>
<?php if ($editarCurso): ?><a class="cancel" href="index.php">Cancelar</a><?php endif; ?>
</form>

<table><tr><th>ID</th><th>Curso</th><th>Descripción</th><th>Créditos</th><th>Acciones</th></tr>
<?php foreach ($cursos as $c): ?>
<tr><td><?= $c['id'] ?></td><td><?= htmlspecialchars($c['nombre']) ?></td><td><?= htmlspecialchars($c['descripcion']) ?></td><td><?= $c['creditos'] ?></td>
<td><a href="?editar_curso=<?= $c['id'] ?>">Editar</a>
<form class="inline" method="post"><input type="hidden" name="accion" value="eliminar_curso"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="danger" onclick="return confirm('¿Eliminar curso?')">Eliminar</button></form></td></tr>
<?php endforeach; ?></table>
</section>

<section>
<h2>Nueva inscripción</h2>
<form method="post">
<input type="hidden" name="accion" value="crear_inscripcion">
<select name="estudiante_id" required><option value="">Seleccione estudiante</option>
<?php foreach ($estudiantes as $e): ?><option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombres'].' '.$e['apellidos']) ?></option><?php endforeach; ?>
</select>
<select name="curso_id" required><option value="">Seleccione curso</option>
<?php foreach ($cursos as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
</select>
<input type="date" name="fecha_inscripcion" value="<?= date('Y-m-d') ?>" required>
<button>Registrar</button>
</form>

<table><tr><th>ID</th><th>Estudiante</th><th>Curso</th><th>Fecha</th><th>Acción</th></tr>
<?php foreach ($inscripciones as $i): ?>
<tr><td><?= $i['id'] ?></td><td><?= htmlspecialchars($i['estudiante']) ?></td><td><?= htmlspecialchars($i['curso']) ?></td><td><?= $i['fecha_inscripcion'] ?></td>
<td><form class="inline" method="post"><input type="hidden" name="accion" value="eliminar_inscripcion"><input type="hidden" name="id" value="<?= $i['id'] ?>"><button class="danger" onclick="return confirm('¿Eliminar inscripción?')">Eliminar</button></form></td></tr>
<?php endforeach; ?></table>
</section>
</main>
</body>
</html>
