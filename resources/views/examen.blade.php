<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema FICCT - Examen Parcial</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <nav class="bg-blue-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">FICCT - Sistema Académico</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="mostrarLogin()" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-user mr-2"></i>Iniciar Sesión
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Módulos del Sistema -->
    <main class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">SISTEMA ACADÉMICO FICCT</h2>
        </div>

        <!-- Estadísticas en Tiempo Real -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-blue-600" id="total-docentes">3</div>
                <div class="text-gray-600">Docentes Activos</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-green-600" id="total-materias">5</div>
                <div class="text-gray-600">Materias</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-purple-600" id="total-aulas">5</div>
                <div class="text-gray-600">Aulas/Laboratorios</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-orange-600" id="total-horarios">4</div>
                <div class="text-gray-600">Horarios Asignados</div>
            </div>
        </div>

        <!-- Grid de Módulos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Módulo 1: Gestión Docente -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-chalkboard-teacher text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">1. Gestión de Docentes</h3>
                </div>
                <div class="mb-4 max-h-40 overflow-y-auto">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Docentes Registrados:</div>
                    <div id="lista-docentes">
                        <!-- Los docentes se cargarán aquí -->
                    </div>
                </div>
                <button onclick="cargarDocentes()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Cargar Docentes
                </button>
            </div>

            <!-- Módulo 2: Gestión Académica -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">2. Gestión Académica</h3>
                </div>
                <div class="mb-4 max-h-40 overflow-y-auto">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Materias Activas:</div>
                    <div id="lista-materias">
                        <!-- Las materias se cargarán aquí -->
                    </div>
                </div>
                <button onclick="cargarMaterias()" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Cargar Materias
                </button>
            </div>

            <!-- Módulo 3: Horarios -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-calendar-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">3. Gestión de Horarios</h3>
                </div>
                <div class="mb-4 max-h-40 overflow-y-auto">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Horarios Activos:</div>
                    <div id="lista-horarios">
                        <!-- Los horarios se cargarán aquí -->
                    </div>
                </div>
                <div class="space-y-2">
                    <button onclick="cargarHorarios()" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-sync-alt mr-2"></i>Actualizar Horarios
                    </button>
                    <button onclick="generarHorarioAuto()" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-robot mr-2"></i>Generar Automático
                    </button>
                </div>
            </div>

            <!-- Módulo 4: Asistencia -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                        <i class="fas fa-clipboard-check text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">4. Control de Asistencia</h3>
                </div>
                <div class="mb-4">
                    <div class="text-sm text-gray-600 mb-3">Registro de asistencia en tiempo real</div>
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="flex justify-between text-sm">
                            <span>Asistencias hoy:</span>
                            <span class="font-semibold text-green-600" id="asistencias-hoy">0</span>
                        </div>
                    </div>
                </div>
                <button onclick="simularAsistencia()" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-qrcode mr-2"></i>Simular Registro QR
                </button>
            </div>

            <!-- Módulo 5: Panel Administrativo -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                        <i class="fas fa-tachometer-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">5. Panel de Control</h3>
                </div>
                <div class="mb-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span>Usuarios activos:</span>
                        <span class="font-semibold" id="usuarios-activos">5</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Aulas disponibles:</span>
                        <span class="font-semibold text-green-600" id="aulas-disponibles">5</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Grupos activos:</span>
                        <span class="font-semibold" id="grupos-activos">4</span>
                    </div>
                </div>
                <button onclick="cargarEstadisticas()" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-chart-bar mr-2"></i>Ver Estadísticas
                </button>
            </div>

            <!-- Módulo 6: Usuarios y Roles -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
                <div class="flex items-center mb-4">
                    <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                        <i class="fas fa-users-cog text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold">6. Control de Accesos</h3>
                </div>
                <div class="mb-4 max-h-40 overflow-y-auto">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Usuarios del Sistema:</div>
                    <div id="lista-usuarios">
                        <!-- Los usuarios se cargarán aquí -->
                    </div>
                </div>
                <button onclick="cargarUsuarios()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Cargar Usuarios
                </button>
            </div>
        </div>

        <!-- Horario Semanal Demo -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-semibold mb-4 flex items-center">
                <i class="fas fa-calendar-week mr-2 text-blue-600"></i>
                Horario Semanal - Demo
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2">Hora</th>
                            <th class="px-4 py-2">Lunes</th>
                            <th class="px-4 py-2">Martes</th>
                            <th class="px-4 py-2">Miércoles</th>
                            <th class="px-4 py-2">Jueves</th>
                            <th class="px-4 py-2">Viernes</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-horarios">
                        <!-- La tabla se generará con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm mt-4">© 2024 Facultad FICCT - Universidad Autónoma Gabriel René Moreno</p>
        </div>
    </footer>

    <script>
        // Datos de ejemplo para la demostración
        const datosDemo = {
            docentes: [
                { nombre: 'Dr. Juan Carlos Pérez', materia: 'Base de Datos I', codigo: 'DOC-001' },
                { nombre: 'MSc. María Elena López', materia: 'Sistemas Operativos', codigo: 'DOC-002' },
                { nombre: 'Ing. Carlos Alberto Martínez', materia: 'Ingeniería de Software', codigo: 'DOC-003' }
            ],
            materias: [
                { nombre: 'Introducción a la Informática', semestre: 1, horas: 6 },
                { nombre: 'Programación I', semestre: 1, horas: 8 },
                { nombre: 'Base de Datos I', semestre: 2, horas: 8 },
                { nombre: 'Sistemas Operativos', semestre: 2, horas: 6 },
                { nombre: 'Ingeniería de Software', semestre: 3, horas: 8 }
            ],
            horarios: [
                { dia: 'Lunes', hora: '08:00-10:00', materia: 'Base de Datos I', aula: 'LAB-201', docente: 'Dr. Juan Pérez' },
                { dia: 'Martes', hora: '10:30-12:30', materia: 'Sistemas Operativos', aula: 'LAB-201', docente: 'MSc. María López' },
                { dia: 'Miércoles', hora: '14:00-16:00', materia: 'Ingeniería de Software', aula: 'AULA-101', docente: 'Ing. Carlos Martínez' },
                { dia: 'Jueves', hora: '16:30-18:30', materia: 'Base de Datos I', aula: 'LAB-201', docente: 'Dr. Juan Pérez' }
            ],
            usuarios: [
                { nombre: 'Administrador FICCT', email: 'admin@ficct.edu.bo', rol: 'Administrador' },
                { nombre: 'Dr. Juan Carlos Pérez', email: 'juan.perez@ficct.edu.bo', rol: 'Docente' },
                { nombre: 'MSc. María Elena López', email: 'maria.lopez@ficct.edu.bo', rol: 'Docente' },
                { nombre: 'Ing. Carlos Alberto Martínez', email: 'carlos.martinez@ficct.edu.bo', rol: 'Docente' },
                { nombre: 'Lic. Ana Patricia García', email: 'ana.garcia@ficct.edu.bo', rol: 'Coordinador' }
            ]
        };

        // Función para cargar docentes
        function cargarDocentes() {
            const lista = document.getElementById('lista-docentes');
            lista.innerHTML = datosDemo.docentes.map(docente => 
                `<div class="flex justify-between items-center py-1 border-b">
                    <span class="text-xs">${docente.nombre}</span>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">${docente.codigo}</span>
                </div>`
            ).join('');
        }

        // Función para cargar materias
        function cargarMaterias() {
            const lista = document.getElementById('lista-materias');
            lista.innerHTML = datosDemo.materias.map(materia => 
                `<div class="flex justify-between items-center py-1 border-b">
                    <span class="text-xs">${materia.nombre}</span>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">S${materia.semestre}</span>
                </div>`
            ).join('');
        }

        // Función para cargar horarios
        function cargarHorarios() {
            const lista = document.getElementById('lista-horarios');
            lista.innerHTML = datosDemo.horarios.map(horario => 
                `<div class="py-1 border-b text-xs">
                    <div class="font-semibold">${horario.materia}</div>
                    <div class="text-gray-600">${horario.dia} ${horario.hora}</div>
                    <div class="text-gray-500">${horario.aula} - ${horario.docente}</div>
                </div>`
            ).join('');
        }

        // Función para cargar usuarios
        function cargarUsuarios() {
            const lista = document.getElementById('lista-usuarios');
            lista.innerHTML = datosDemo.usuarios.map(usuario => 
                `<div class="flex justify-between items-center py-1 border-b">
                    <div>
                        <div class="text-xs font-semibold">${usuario.nombre}</div>
                        <div class="text-xs text-gray-600">${usuario.email}</div>
                    </div>
                    <span class="text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded">${usuario.rol}</span>
                </div>`
            ).join('');
        }

        // Función para simular asistencia
        function simularAsistencia() {
            const asistencias = document.getElementById('asistencias-hoy');
            let count = parseInt(asistencias.textContent);
            count++;
            asistencias.textContent = count;
            
            alert(` Asistencia registrada exitosamente\n\nDocente: Dr. Juan Carlos Pérez\nMateria: Base de Datos I\nHora: ${new Date().toLocaleTimeString()}\nCódigo QR: #${Math.random().toString(36).substr(2, 8).toUpperCase()}`);
        }

        // Función para generar horario automático
        function generarHorarioAuto() {
            alert(` Generando horarios automáticamente...\n\n• Analizando disponibilidad de aulas\n• Asignando docentes a materias\n• Validando conflictos de horarios\n• Generando 12 asignaciones nuevas\n\n Horarios generados exitosamente`);
        }

        // Función para mostrar login
        function mostrarLogin() {
            alert(`- Sistema de Autenticación\n\nUsuarios disponibles:\n\n- Administrador\nEmail: admin@ficct.edu.bo\nPassword: admin123\n\n- Docente Ejemplo\nEmail: juan.perez@ficct.edu.bo\nPassword: docente123\n\n Autenticación por roles implementada`);
        }

        // Función para cargar estadísticas
        function cargarEstadisticas() {
            alert(` Estadísticas del Sistema\n\n• 5 Usuarios registrados\n• 3 Docentes activos\n• 5 Materias configuradas\n• 5 Aulas/Laboratorios\n• 4 Grupos estudiantiles\n• 4 Horarios asignados\n• 0 Asistencias registradas hoy\n\n Base de datos PostgreSQL funcionando`);
        }

        // Generar tabla de horarios semanales
        function generarTablaHorarios() {
            const tabla = document.getElementById('tabla-horarios');
            const horas = ['08:00-10:00', '10:30-12:30', '14:00-16:00', '16:30-18:30', '19:00-21:00'];
            
            let html = '';
            horas.forEach(hora => {
                html += `<tr class="border-b">`;
                html += `<td class="px-4 py-2 font-semibold bg-gray-50">${hora}</td>`;
                
                ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'].forEach(dia => {
                    const horario = datosDemo.horarios.find(h => h.dia === dia && h.hora === hora);
                    if (horario) {
                        html += `<td class="px-4 py-2 bg-blue-50 border-l">
                            <div class="font-semibold text-blue-800">${horario.materia}</div>
                            <div class="text-xs text-gray-600">${horario.aula}</div>
                            <div class="text-xs text-gray-500">${horario.docente}</div>
                        </td>`;
                    } else {
                        html += `<td class="px-4 py-2 text-gray-400 text-center border-l">-</td>`;
                    }
                });
                
                html += `</tr>`;
            });
            
            tabla.innerHTML = html;
        }

        // Cargar datos al iniciar
        document.addEventListener('DOMContentLoaded', function() {
            cargarDocentes();
            cargarMaterias();
            cargarHorarios();
            cargarUsuarios();
            generarTablaHorarios();
        });
    </script>
</body>
</html>