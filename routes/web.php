<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Docente;
use App\Models\Horario;

Route::get('/', function () {
    return view('examen');
});

// Ruta para mostrar datos de ejemplo
Route::get('/datos', function () {
    $usuarios = User::with('rol')->get();
    $docentes = Docente::with('user')->get();
    $horarios = Horario::with(['docente.user', 'materia', 'aula', 'grupo'])->get();

    return response()->json([
        'usuarios' => $usuarios,
        'docentes' => $docentes,
        'horarios' => $horarios,
        'total_usuarios' => $usuarios->count(),
        'total_docentes' => $docentes->count(),
        'total_horarios' => $horarios->count()
    ]);
});

// Ruta de login de demostración
Route::get('/login-demo', function () {
    return response()->json([
        'mensaje' => 'Sistema de autenticación funcionando',
        'usuarios_disponibles' => [
            [
                'email' => 'admin@ficct.edu.bo',
                'password' => 'admin123',
                'rol' => 'Administrador'
            ],
            [
                'email' => 'juan.perez@ficct.edu.bo', 
                'password' => 'docente123',
                'rol' => 'Docente'
            ],
            [
                'email' => 'maria.lopez@ficct.edu.bo',
                'password' => 'docente123', 
                'rol' => 'Docente'
            ]
        ]
    ]);
});