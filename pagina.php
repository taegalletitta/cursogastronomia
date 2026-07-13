<?php
// Incluimos nuestro puente de conexión obligatoriamente
require_once 'conexion.php';

$alerta_msg = "";
$alerta_tipo = "";
$abrir_modal_automatico = false; 

// Detectamos si el usuario envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $curso = trim($_POST['nivel']); // Aquí recibimos el curso seleccionado en el formulario
    $abrir_modal_automatico = true; 

    if (!empty($nombre) && !empty($email) && !empty($telefono) && !empty($curso)) {
        
        $stmt = $conexion->prepare("INSERT INTO interesados (nombre, email, telefono, nivel_interes) VALUES (?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("ssss", $nombre, $email, $telefono, $curso);
            
            if ($stmt->execute()) {
                $alerta_msg = "¡Tu cupo está reservado para el " . htmlspecialchars($curso) . "! Nos comunicaremos contigo hoy mismo. 👨‍🍳";
                $alerta_tipo = "success";
            } else {
                if ($conexion->errno == 1062) {
                    $alerta_msg = "Este correo electrónico ya reservó una plaza para este ciclo gastronómico.";
                    $alerta_tipo = "warning";
                } else {
                    $alerta_msg = "Error en la cocina de datos: " . $stmt->error;
                    $alerta_tipo = "error";
                }
            }
            $stmt->close();
        }
    } else {
        $alerta_msg = "Por favor, complete todos los campos requeridos para procesar su matrícula.";
        $alerta_tipo = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oferta Académica Gastronómica | Taegalletita School</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --cafe-negro: #26160F;
            --cafe-oscuro: #3D261C;
            --cafe-chocolate: #5C3D2E;
            --cafe-caramelo: #8B5E3C;
            --cafe-claro: #A47551;
            --crema-suave: #F5EBE6;
            --blanco-hueso: #FAF6F0;
            --dorado: #D4AF37;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: var(--blanco-hueso);
            color: var(--cafe-negro);
        }

        /* BARRA DE NAVEGACIÓN SUPER COOL */
        nav {
            background-color: rgba(61, 38, 28, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .nav-logo {
            font-family: 'Fredoka', sans-serif;
            color: var(--blanco-hueso);
            font-size: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-inscribirse-nav {
            background: linear-gradient(135deg, var(--cafe-claro), var(--cafe-caramelo));
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-family: 'Fredoka', sans-serif;
            box-shadow: 0 4px 15px rgba(139, 94, 60, 0.4);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
        }

        .btn-inscribirse-nav:hover {
            transform: scale(1.05);
            background: var(--blanco-hueso);
            color: var(--cafe-chocolate);
            border: 2px solid var(--cafe-caramelo);
        }

        /* HERO HEADER */
        header {
            background: linear-gradient(rgba(38, 22, 15, 0.7), rgba(61, 38, 28, 0.8)), url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1470&auto=format&fit=crop') no-repeat center/cover;
            color: var(--blanco-hueso);
            padding: 11rem 1rem 8rem 1rem;
            text-align: center;
            margin-top: 50px;
        }

        header h1 {
            font-family: 'Fredoka', sans-serif;
            font-size: 3.8rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
        }

        header p { 
            color: var(--crema-suave); 
            font-size: 1.4rem; 
            max-width: 800px; 
            margin: 0 auto 2rem auto;
        }

        /* SECCIÓN DE CATÁLOGO DE CURSOS */
        .catalog-container {
            max-width: 1200px;
            margin: 5rem auto;
            padding: 0 1.5rem;
        }

        .section-title {
            font-family: 'Fredoka', sans-serif;
            font-size: 2.5rem;
            color: var(--cafe-oscuro);
            text-align: center;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            text-align: center;
            color: var(--cafe-caramelo);
            font-size: 1.2rem;
            margin-bottom: 4rem;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
        }

        @media(min-width: 768px) {
            .courses-grid { grid-template-columns: 1fr 1fr; }
        }

        .course-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(61,38,28,0.05);
            border: 1px solid rgba(208, 180, 159, 0.15);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(61,38,28,0.12);
        }

        .course-badge {
            background-color: var(--cafe-chocolate);
            color: var(--blanco-hueso);
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            align-self: flex-start;
            border-radius: 0 0 12px 0;
        }

        .course-body {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .course-body h3 {
            font-family: 'Fredoka', sans-serif;
            color: var(--cafe-oscuro);
            font-size: 1.6rem;
            margin-bottom: 0.8rem;
        }

        .course-body p {
            color: #554840;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--crema-suave);
            padding-top: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: var(--cafe-caramelo);
            font-weight: 600;
        }

        .btn-card-enroll {
            background-color: var(--blanco-hueso);
            color: var(--cafe-chocolate);
            border: 2px solid var(--cafe-caramelo);
            padding: 0.8rem;
            border-radius: 14px;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .btn-card-enroll:hover {
            background-color: var(--cafe-caramelo);
            color: white;
        }

        /* VENTANA MODAL FLOTANTE (FORMULARIO) */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(38, 22, 15, 0.85);
            backdrop-filter: blur(5px);
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            pointer-events: none;
            transition: all 0.4s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .form-card {
            background: linear-gradient(145deg, #ffffff, var(--crema-suave));
            padding: 3rem 2.5rem;
            border-radius: 28px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            position: relative;
            transform: scale(0.8);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .modal-overlay.active .form-card {
            transform: scale(1);
        }

        .close-modal {
            position: absolute;
            top: 1.2rem;
            right: 1.5rem;
            font-size: 1.8rem;
            color: var(--cafe-claro);
            cursor: pointer;
        }

        .form-card h3 { 
            font-family: 'Fredoka', sans-serif; 
            margin-bottom: 0.5rem; 
            text-align: center;
            font-size: 1.8rem;
        }

        .form-subtitle { text-align: center; color: var(--cafe-caramelo); margin-bottom: 2rem; font-size: 0.95rem; }

        .alerta {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-align: center;
        }
        .alerta-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alerta-warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .alerta-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .input-group { margin-bottom: 1.2rem; }
        .input-group label { display: block; margin-bottom: 0.4rem; font-weight: 600; font-size: 0.9rem; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--cafe-claro); }
        
        .input-group input, .input-group select {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 2px solid rgba(139, 94, 60, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
        }

        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: var(--cafe-caramelo);
        }

        .btn-cookie {
            width: 100%;
            background: linear-gradient(135deg, var(--cafe-caramelo), var(--cafe-chocolate));
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            font-family: 'Fredoka', sans-serif;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(61,38,28,0.3);
            transition: all 0.3s;
        }

        .btn-cookie:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(61,38,28,0.5); }

        footer {
            background-color: var(--cafe-negro);
            color: var(--blanco-hueso);
            text-align: center;
            padding: 3rem 1rem;
            margin-top: 6rem;
        }
    </style>
</head>
<body>

    <!-- MENÚ SUPERIOR DINÁMICO -->
    <nav>
        <a href="#" class="nav-logo">🍪 Taegalletita School</a>
        <button class="btn-inscribirse-nav" onclick="abrirInscripcionGeneral()">¡Inscríbete Ya! 🧁</button>
    </nav>

    <!-- HERO HEADER -->
    <header>
        <h1>Academia de Alta Gastronomía</h1>
        <p>Elige tu especialidad y domina el arte del sabor guiado por chefs instructores de nivel internacional.</p>
        <button class="btn-inscribirse-nav" style="font-size: 1.1rem; padding: 0.9rem 2.2rem;" onclick="abrirInscripcionGeneral()">Ver Formulario de Admisión 🚀</button>
    </header>

    <!-- CATÁLOGO DE CURSOS DISPONIBLES -->
    <main class="catalog-container">
        <h2 class="section-title">Especializaciones Disponibles</h2>
        <p class="section-subtitle">Haz click en tu programa favorito para aplicar directamente a tu plaza.</p>
        
        <div class="courses-grid">
            
            <!-- Curso 1 -->
            <article class="course-card">
                <span class="course-badge">Especialidad</span>
                <div class="course-body">
                    <h3>Gastronomía Fina e Internacional</h3>
                    <p>Domina las técnicas culinarias de vanguardia. Desde caldos madre sofisticados y cocina molecular, hasta técnicas avanzadas de maridaje y emplatado artístico.</p>
                    <div class="course-meta">
                        <span><i class="fa-solid fa-clock"></i> 6 Meses</span>
                        <span><i class="fa-solid fa-star" style="color:var(--dorado)"></i> Avanzado</span>
                    </div>
                    <button class="btn-card-enroll" onclick="inscribirEnCurso('Gastronomía Fina e Internacional')">Inscribirme en este Curso 🍽️</button>
                </div>
            </article>

            <!-- Curso 2 -->
            <article class="course-card">
                <span class="course-badge">Carnes y Brasas</span>
                <div class="course-body">
                    <h3>Maestría en Carnes y Salsas</h3>
                    <p>El curso definitivo para los amantes de la proteína. Conoce a profundidad el desposte, maduración en seco (Dry Aging), control estricto de términos y preparación de salsas emulsionadas clásicas.</p>
                    <div class="course-meta">
                        <span><i class="fa-solid fa-clock"></i> 3 Meses</span>
                        <span><i class="fa-solid fa-fire" style="color:#d9534f"></i> Técnico</span>
                    </div>
                    <button class="btn-card-enroll" onclick="inscribirEnCurso('Maestría en Carnes y Salsas')">Inscribirme en este Curso 🥩</button>
                </div>
            </article>

            <!-- Curso 3 -->
            <article class="course-card">
                <span class="course-badge">Dulces</span>
                <div class="course-body">
                    <h3>Alta Repostería y Chocolatería</h3>
                    <p>Aprende la ciencia detrás del azúcar. Domina el templado de chocolate de origen, macarons perfectos, mousses de texturas estables y el horneo de galletas gourmet de autor.</p>
                    <div class="course-meta">
                        <span><i class="fa-solid fa-clock"></i> 4 Meses</span>
                        <span><i class="fa-solid fa-ice-cream" style="color:#f0ad4e"></i> Creativo</span>
                    </div>
                    <button class="btn-card-enroll" onclick="inscribirEnCurso('Alta Repostería y Chocolatería')">Inscribirme en este Curso 🧁</button>
                </div>
            </article>

            <!-- Curso 4 -->
            <article class="course-card">
                <span class="course-badge">Panadería</span>
                <div class="course-body">
                    <h3>Panadería Artesanal y Masa Madre</h3>
                    <p>Regresa a las raíces del pan. Aprende la gestión de fermentos naturales salvajes, hidratación avanzada de harinas y horneado en piedra para lograr cortezas perfectas y alvéolos aireados.</p>
                    <div class="course-meta">
                        <span><i class="fa-solid fa-clock"></i> 2 Meses</span>
                        <span><i class="fa-solid fa-wheat-awn" style="color:#5cb85c"></i> Fundamental</span>
                    </div>
                    <button class="btn-card-enroll" onclick="inscribirEnCurso('Panadería Artesanal y Masa Madre')">Inscribirme en este Curso 🥖</button>
                </div>
            </article>

        </div>
    </main>

    <!-- VENTANA MODAL FLOTANTE (FORMULARIO ÚNICO) -->
    <div class="modal-overlay" id="modalFormulario">
        <section class="form-card">
            <span class="close-modal" onclick="toggleModal(false)">&times;</span>
            
            <h3>Inscripción Culinaria</h3>
            <p class="form-subtitle">Selecciona tu especialidad e ingresa tus credenciales de Chef.</p>
            
            <?php if (!empty($alerta_msg)): ?>
                <div class="alerta alerta-<?php echo $alerta_tipo; ?>">
                    <?php echo $alerta_msg; ?>
                </div>
            <?php endif; ?>

            <form action="pagina.php" method="POST"> 
                <div class="input-group">
                    <label for="nombre">Nombre del Postulante</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej. Chef Mateo Silva">
                    </div>
                </div>

                <div class="input-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email" required placeholder="tuemail@gourmet.com">
                    </div>
                </div>

                <div class="input-group">
                    <label for="telefono">WhatsApp de Contacto</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone"></i>
                        <input type="tel" id="telefono" name="telefono" required placeholder="Ej. +5939876543">
                    </div>
                </div>

                <div class="input-group">
                    <label for="nivel">Curso de Gastronomía Destino</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-utensils"></i>
                        <!-- ¡Modificado! Ahora el select contiene las opciones de cursos dinámicos -->
                        <select id="nivel" name="nivel" required>
                            <option value="" disabled selected>Selecciona una especialidad...</option>
                            <option value="Gastronomía Fina e Internacional">Gastronomía Fina e Internacional</option>
                            <option value="Maestría en Carnes y Salsas">Maestría en Carnes y Salsas</option>
                            <option value="Alta Repostería y Chocolatería">Alta Repostería y Chocolatería</option>
                            <option value="Panadería Artesanal y Masa Madre">Panadería Artesanal y Masa Madre</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="registrar" class="btn-cookie">Confirmar Mi Inscripción 🚀</button>
            </form>
        </section>
    </div>

    <footer>
        <p>Taegalletita School &copy; 2026 - Escuela Superior de Artes Culinarias</p>
    </footer>

    <!-- INTERACTIVIDAD CON JAVASCRIPT INTELIGENTE -->
    <script>
        const modal = document.getElementById('modalFormulario');
        const selectCurso = document.getElementById('nivel');

        // Abre y cierra de forma básica el modal
        function toggleModal(mostrar) {
            if (mostrar) {
                modal.classList.add('active');
            } else {
                modal.classList.remove('active');
            }
        }

        // Acción al presionar el botón general superior (no autoselecciona curso)
        function abrirInscripcionGeneral() {
            selectCurso.value = ""; // Resetea la selección
            toggleModal(true);
        }

        // ¡ESTA ES LA MAGIA! Recibe el nombre del curso, lo pre-selecciona en el menú desplegable y abre el modal
        function inscribirEnCurso(nombreCurso) {
            selectCurso.value = nombreCurso;
            toggleModal(true);
        }

        // Mantiene el modal abierto si PHP está imprimiendo una alerta tras enviar datos
        <?php if ($abrir_modal_automatico): ?>
            toggleModal(true);
        <?php endif; ?>
    </script>
</body>
</html>