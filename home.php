<?php
session_start();
require 'conexion.php'; // Asegúrate de que existe

// Seguridad
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Alertas de sesión (Stock insuficiente, etc.)
if (isset($_SESSION['alerta'])) {
    echo "<script>alert('" . $_SESSION['alerta'] . "');</script>";
    unset($_SESSION['alerta']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - UpStore</title>
    <link rel="stylesheet" href="styles/home.css">
</head>
<body>
   <header>
        <picture class="logo-container">
        <source media="(max-width: 768px)" srcset="./assets/images/logo_movil.png">
        
        <img src="./assets/images/logo_upstore_lateral.png" alt="Logo UpStore" class="logo-responsive">
    </picture>   
        
        <div class="user-info">
            <a href="logout.php" class="btn-logout" title="Cerrar Sesión">
                Cerrar Sesión
            </a>
            <h1>Iniciaste sesión como: <br> <?php echo $_SESSION['nombre'];?> (<?php echo $_SESSION['rol']; ?>)</h1>
            
            
        </div>
    </header>

    <main>
        <div id="sec-ventas" class="seccion-contenido activa">
            <div class="pos-container">
                
                <div class="pos-left">
            <h2>Punto de Venta</h2>
            
            <div class="scanner-container" style="display:flex; gap:10px; margin-bottom:10px;">
                <input type="text" id="buscador-pos" placeholder="🔍 Escanear código o escribir nombre..." 
                       onkeyup="filtrarProductosJS()" autofocus style="flex:1; padding:15px; font-size:16px;">
            </div>

            <div class="pos-products-grid" id="grid-productos"></div>

            <?php
            // 1. OBTENER DATOS Y ORDENAR POR VENTAS
            if (isset($conn)) {
                // Hacemos un LEFT JOIN con ventas_detalle y SUMAMOS la cantidad vendida
                // COALESCE pone un 0 si no se ha vendido nunca
                $sql_data = "SELECT p.id, p.codigo, p.nombre, p.precio, p.imagen, e.cantidad as stock, 
                                    COALESCE(SUM(vd.cantidad), 0) as total_vendidos
                             FROM productos p 
                             LEFT JOIN existencias e ON p.id = e.producto_id 
                             LEFT JOIN ventas_detalle vd ON p.id = vd.producto_id
                             WHERE p.activo = 1
                             GROUP BY p.id
                             ORDER BY total_vendidos DESC, p.nombre ASC"; // Más vendidos primero
                
                $res_data = $conn->query($sql_data);
                $productos_array = [];

                while ($row = $res_data->fetch_assoc()) {
                    // Pre-procesamos la imagen para que JS no batalle
                    $row['imagen_final'] = (!empty($row['imagen']) && file_exists($row['imagen'])) 
                                            ? $row['imagen'] 
                                            : './product-images/productos_default.jpg'; // Asegúrate de tener esta imagen o usa la que tenías
                    
                    // Texto stock para mostrar
                    $row['texto_stock'] = ($row['stock'] <= 0) ? '0' : $row['stock'];
                    $row['clase_agotado'] = ($row['stock'] <= 0) ? 'agotado' : '';
                    
                    // Guardamos en el array
                    $productos_array[] = $row;
                }
            }
            ?>

            <script>
                // Guardamos todo el inventario en una variable JS constante
                const INVENTARIO_COMPLETO = <?php echo json_encode($productos_array); ?>;
            </script>
        </div>

                <div class="pos-right">
                    <div class="ticket-preview">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h3>Venta Actual</h3>
                            <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
                                <a href="limpiar_carrito.php" style="color: #e74c3c; font-size: 12px; text-decoration: none;">Vaciar</a>
                            <?php endif; ?>
                        </div>
                        <hr>

                        <div class="cart-items">
                            <?php
                            $total_venta = 0;
                            if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
                                echo "<table style='width:100%; font-size: 13px;'>";
                                echo "<tr><th style='text-align:left;'>Cant.</th><th style='text-align:left;'>Prod.</th><th style='text-align:right;'>$</th></tr>";
                                
                                foreach ($_SESSION['carrito'] as $item) {
                                    $total_venta += $item['importe'];
                            ?>
                                <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px dashed #eee;">
                                        <div class="qty-control-wrapper">
                                            <a href="actualizar_cantidad.php?id=<?php echo $item['id']; ?>&accion=restar" class="btn-qty minus">-</a>
                                            <span class="qty-number"><?php echo $item['cantidad']; ?></span>
                                            <a href="actualizar_cantidad.php?id=<?php echo $item['id']; ?>&accion=sumar" class="btn-qty plus">+</a>
                                        </div>
                                    </td>
                                    <td style="padding: 5px; border-bottom: 1px dashed #eee;">
                                        <?php echo htmlspecialchars(substr($item['nombre'], 0, 15)); ?>...
                                    </td>
                                    <td style="text-align: right; padding: 5px; border-bottom: 1px dashed #eee;">
                                        $<?php echo number_format($item['importe'], 2); ?>
                                    </td>
                                </tr>
                            <?php 
                                }
                                echo "</table>";
                            } else {
                                echo "<p style='text-align:center; color:#ccc; margin-top: 50px;'>Carrito vacío</p>";
                            }
                            ?>
                        </div>
                        
                        <?php 
                            $subtotal = $total_venta / 1.16;
                            $iva = $total_venta - $subtotal;
                        ?>

                        <div class="cart-totals">
                            <div class="total-row">
                                <span>TOTAL:</span>
                                <span>$<?php echo number_format($total_venta, 2); ?></span>
                            </div>
                        </div>

                        <form action="procesar_venta.php" method="POST">
                            <button type="submit" class="btn-checkout" <?php echo ($total_venta == 0) ? 'disabled style="background:#ccc; cursor:not-allowed;"' : ''; ?>>
                                COBRAR
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="sec-inventario" class="seccion-contenido">
            <div class="seccion-header">
                <h2>Gestión de Inventario</h2>
                <?php if ($_SESSION['rol'] == 'admin'): ?>
                    <a class="btn-agregar" href="registrar_producto.php">
                        + Nuevo Producto
                    </a>
                <?php endif; ?>
            </div>

            <form method="GET" class="search-bar" style="display:flex; justify-content:center; gap:10px; margin-bottom:20px;">
                <input type="hidden" name="q_inv" value="1"> 
                <input type="text" name="q" placeholder="Buscar código/nombre..." 
                       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                      >
                <button type="submit" class="btn-buscar">Buscar</button>
                <?php if (isset($_GET['q']) && $_GET['q'] != ''): ?>
                    <a href="home.php?q=&q_inv=1" class="btn-limpiar">Limpiar</a>
                <?php endif; ?>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Img</th>
                            <th>Código</th>
                            <th>Producto</th>
                            <?php if ($_SESSION['rol'] == 'admin'): ?><th>Costo</th><?php endif; ?>
                            <th>Venta</th>
                            <th>Stock</th>
                            <?php if ($_SESSION['rol'] == 'admin'): ?><th>Acciones</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Inicializamos variables por si acaso
                        $total_paginas = 0;
                        $pagina_actual = 1;
                        $param_busqueda = "&q_inv=1";

                        if (isset($conn)) {
                            // --- CONFIGURACIÓN ---
                            $registros_por_pagina = 10; // <--- BAJAMOS A 5 PARA PROBAR
                            $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
                            if ($pagina_actual < 1) $pagina_actual = 1;
                            $offset = ($pagina_actual - 1) * $registros_por_pagina;

                            // 1. Filtros
                            $filtro_sql = " WHERE p.activo = 1 ";
                            
                            if (isset($_GET['q']) && $_GET['q'] != '') {
                                $b = $conn->real_escape_string($_GET['q']);
                                $filtro_sql .= " AND (p.nombre LIKE '%$b%' OR p.codigo LIKE '%$b%') ";
                                $param_busqueda = "&q=" . urlencode($_GET['q']) . "&q_inv=1"; 
                            }

                            // 2. Contar Total (DEPURACIÓN)
                            $sql_count = "SELECT COUNT(*) as total FROM productos p $filtro_sql";
                            $res_count = $conn->query($sql_count);
                            $row_count = $res_count->fetch_assoc();
                            $total_registros = $row_count['total'];
                            
                            // Cálculo de páginas
                            $total_paginas = ceil($total_registros / $registros_por_pagina);

                            // 3. Consulta Paginada
                            $sql = "SELECT p.*, e.cantidad FROM productos p 
                                    LEFT JOIN existencias e ON p.id = e.producto_id 
                                    $filtro_sql 
                                    ORDER BY p.id DESC 
                                    LIMIT $offset, $registros_por_pagina";
                            
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $img = !empty($row['imagen']) ? $row['imagen'] : './product-images/productos_default.jpg';
                                    $stock = $row['cantidad'] ?? 0;
                                    $classStock = $stock < 5 ? 'stock-bajo' : 'stock-ok';
                        ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="product-thumb"></td>
                                <td><?php echo htmlspecialchars($row['codigo']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                                <?php if ($_SESSION['rol'] == 'admin'): ?>
                                    <td style="color:#888;">$<?php echo number_format($row['precio_compra'], 2); ?></td>
                                <?php endif; ?>
                                <td>$<?php echo number_format($row['precio'], 2); ?></td>
                                <td class="<?php echo $classStock; ?>"><?php echo $stock; ?></td>
                                <?php if ($_SESSION['rol'] == 'admin'): ?>
                                <td>
                                    <a href="editar_producto.php?id=<?php echo $row['id']; ?>">Editar</a> | 
                                    <a href="eliminar_producto.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Borrar?')" style="color:red;">Borrar</a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php 
                                }
                            } else {
                                echo "<tr><td colspan='7' style='text-align:center;'>No se encontraron productos.</td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align:center; font-size:10px; color:#aaa; margin-top:5px;">
                Total Productos Activos: <?php echo $total_registros ?? 0; ?> | Páginas: <?php echo $total_paginas; ?>
            </div>

            <?php if ($total_paginas > 1): ?>
            <div class="pagination" >
                
                <?php if ($pagina_actual > 1): ?>
                    <a href="home.php?pagina=<?php echo $pagina_actual - 1; ?><?php echo $param_busqueda; ?>" 
                       class="btn-pag" style="padding:8px 15px; background:#ddd; text-decoration:none; color:#333; border-radius:5px;">
                       ← Anterior
                    </a>
                <?php endif; ?>

                <span style="padding:8px; font-weight:bold; color:#555;">
                    Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?>
                </span>

                <?php if ($pagina_actual < $total_paginas): ?>
                    <a href="home.php?pagina=<?php echo $pagina_actual + 1; ?><?php echo $param_busqueda; ?>" 
                       class="btn-pag" style="padding:8px 15px; background:#333; text-decoration:none; color:white; border-radius:5px;">
                       Siguiente →
                    </a>
                <?php endif; ?>
                
            </div>
            <?php endif; ?>

        </div>
        
        <div id="sec-historial" class="seccion-contenido">
            <div class="titulo-centrado">
                <h2>Historial de Transacciones</h2>
            </div>

            <form method="GET" class="history-form">
                <input type="hidden" name="view" value="historial"> 
                
                <div class="form-group group-search">
                    <label>Buscar (Folio/Cajero):</label>
                    <input type="text" name="busqueda_h" placeholder="Ej: V-2023... o Juan" 
                           value="<?php echo isset($_GET['busqueda_h']) ? htmlspecialchars($_GET['busqueda_h']) : ''; ?>">
                </div>

                <div class="form-group group-date">
                    <label>Desde:</label>
                    <input type="date" name="fecha_inicio" 
                           value="<?php echo isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-d'); ?>">
                </div>

                <div class="form-group group-date">
                    <label>Hasta:</label>
                    <input type="date" name="fecha_fin" 
                           value="<?php echo isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-d'); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-buscar">Filtrar</button>
                    <?php if(isset($_GET['busqueda_h']) || isset($_GET['fecha_inicio'])): ?>
                        <a href="home.php?view=historial" class="btn-limpiar">Limpiar</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha/Hora</th>
                            <th>Cajero</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Inicializar variables
                        $total_paginas_h = 0;
                        $pagina_actual_h = 1;
                        $param_filtros = "&view=historial"; // Base para mantener la pestaña

                        if (isset($conn)) {
                            // --- CONFIGURACIÓN PAGINACIÓN ---
                            $registros_por_pagina = 10;
                            $pagina_actual_h = isset($_GET['pagina_h']) ? (int)$_GET['pagina_h'] : 1;
                            if ($pagina_actual_h < 1) $pagina_actual_h = 1;
                            $offset = ($pagina_actual_h - 1) * $registros_por_pagina;

                            // 1. Construir Filtros SQL y URL
                            $condiciones = " WHERE 1=1 ";
                            
                            // Filtro Fecha
                            if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
                                $inicio = $_GET['fecha_inicio'] . " 00:00:00";
                                $fin = $_GET['fecha_fin'] . " 23:59:59";
                                $condiciones .= " AND v.fecha BETWEEN '$inicio' AND '$fin'";
                                $param_filtros .= "&fecha_inicio=" . $_GET['fecha_inicio'] . "&fecha_fin=" . $_GET['fecha_fin'];
                            }

                            // Filtro Texto
                            if (isset($_GET['busqueda_h']) && $_GET['busqueda_h'] != '') {
                                $b = $conn->real_escape_string($_GET['busqueda_h']);
                                $condiciones .= " AND (v.folio LIKE '%$b%' OR u.nombre_completo LIKE '%$b%')";
                                $param_filtros .= "&busqueda_h=" . urlencode($_GET['busqueda_h']);
                            }

                            // 2. Contar Total de Resultados (Para paginación)
                            $sql_count = "SELECT COUNT(*) as total 
                                          FROM ventas v 
                                          JOIN usuarios u ON v.usuario_id = u.id 
                                          $condiciones";
                            $res_count = $conn->query($sql_count);
                            $row_count = $res_count->fetch_assoc();
                            $total_registros_h = $row_count['total'];
                            $total_paginas_h = ceil($total_registros_h / $registros_por_pagina);

                            // 3. Consulta de Datos (Limitada)
                            $sql_hist = "SELECT v.*, u.nombre_completo as cajero 
                                         FROM ventas v 
                                         JOIN usuarios u ON v.usuario_id = u.id 
                                         $condiciones 
                                         ORDER BY v.fecha DESC 
                                         LIMIT $offset, $registros_por_pagina";

                            $res_hist = $conn->query($sql_hist);

                            if ($res_hist && $res_hist->num_rows > 0) {
                                while ($row = $res_hist->fetch_assoc()) {
                                    $esDevolucion = ($row['estado'] == 'DEVOLUCION');
                                    $esParcial = ($row['estado'] == 'PARCIAL');
                                    
                                    $colorEstado = 'green';
                                    $textoEstado = 'COMPLETADA';
                                    
                                    if ($esDevolucion) {
                                        $colorEstado = 'red';
                                        $textoEstado = 'DEVUELTA';
                                    } elseif ($esParcial) {
                                        $colorEstado = '#f39c12'; // Naranja
                                        $textoEstado = 'PARCIAL';
                                    }
                        ?>
                            <tr style="<?php echo $esDevolucion ? 'background-color:#fff0f0;' : ''; ?>">
                                <td><strong><?php echo $row['folio']; ?></strong></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?></td>
                                <td><?php echo $row['cajero']; ?></td>
                                <td>$<?php echo number_format($row['total'], 2); ?></td>
                                <td style="color: <?php echo $colorEstado; ?>; font-weight:bold; font-size:12px;">
                                    <?php echo $textoEstado; ?>
                                </td>
                                <td>
                                    <a href="ver_venta.php?id=<?php echo $row['id']; ?>" class="action-link">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        <?php 
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding:20px;'>No se encontraron ventas con estos filtros.</td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align:center; font-size:11px; color:#aaa; margin-top:5px;">
                Total Ventas: <?php echo $total_registros_h ?? 0; ?> | Página <?php echo $pagina_actual_h; ?> de <?php echo $total_paginas_h; ?>
            </div>

            <?php if (isset($total_paginas_h) && $total_paginas_h > 1): ?>
            <div class="pagination">
                
                <?php if ($pagina_actual_h > 1): ?>
                    <a href="home.php?pagina_h=<?php echo $pagina_actual_h - 1; ?><?php echo $param_filtros; ?>" 
                       class="btn-pag">← Anterior</a>
                <?php endif; ?>

                <?php if ($pagina_actual_h < $total_paginas_h): ?>
                    <a href="home.php?pagina_h=<?php echo $pagina_actual_h + 1; ?><?php echo $param_filtros; ?>" 
                       class="btn-pag">Siguiente →</a>
                <?php endif; ?>
                
            </div>
            <?php endif; ?>

        </div>

        <div id="sec-usuarios" class="seccion-contenido">
            <div class="seccion-header">
                <h2>Usuarios</h2>
                <a class="btn-agregar" href="registrar_usuario.php">+ Usuario</a>
            </div>
            <div class="users-info">
                <?php
                if (isset($conn)) {
                    $stmt = $conn->query("SELECT * FROM usuarios");
                    while ($usuario = $stmt->fetch_assoc()) { 
                        $ruta_img_user = !empty($usuario['foto']) ? $usuario['foto'] : './user-photo/default.png';
                ?>
                    <div class="user">
                        <img src="<?php echo $ruta_img_user; ?>" class="user-photo">
                        <div class="user-details">
                            <h3><?php echo htmlspecialchars($usuario['nombre_completo']); ?></h3>
                            <p><?php echo htmlspecialchars($usuario['rol']); ?></p>
                        </div>
                        <div class="user-menu-container">
                            <img class="menu-btn" src="./assets/icons/optiondots.svg">
                            <ul class="menu-options">
                                <li><a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>">Editar</a></li>
                                <li><a href="eliminar_usuario.php?id=<?php echo $usuario['id']; ?>" onclick="return confirm('¿Borrar?')" style="color:red;">Eliminar</a></li>
                            </ul>
                        </div>
                    </div>
                <?php } } ?>
            </div>
        </div>
        
        <div id="sec-reportes" class="seccion-contenido">
    <div class="seccion-header">
        <h2>Reportes </h2>
    </div>

    <div class="report-dashboard" style="max-width: 800px; margin: 0 auto;">
        
        <div class="report-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-top: 5px solid #e74c3c;">
            <h3>Generar Nuevo Reporte</h3>
            <p>Selecciona el tipo de información y el formato de salida.</p>
            
            <form action="generar_reporte.php" method="GET" >
                
                <label style="font-weight:bold; display:block; margin-top:10px;">Tipo de Reporte:</label>
                <select name="tipo" id="tipoReporte" style="width:100%; padding:10px; margin-bottom:15px;" onchange="toggleFechas()">
                    <option value="inventario">Inventario Actual y Valoración (Inversión)</option>
                    <option value="ventas">Ventas y Ganancias (Por Fecha)</option>
                    <option value="bajos">Productos Bajos en Stock</option>
                </select>

                <div id="rangoFechas" style="display:none; margin-bottom:15px;">
                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Desde:</label>
                            <input type="date" name="fecha_inicio" value="<?php echo date('Y-m-01'); ?>" style="width:100%; padding:8px;">
                        </div>
                        <div style="flex:1;">
                            <label>Hasta:</label>
                            <input type="date" name="fecha_fin" value="<?php echo date('Y-m-d'); ?>" style="width:100%; padding:8px;">
                        </div>
                    </div>
                </div>

                <label style="font-weight:bold; display:block;">Formato de Salida:</label>
                <div style="display:flex; gap:10px; margin-top:5px;">
                    <button type="submit" name="formato" value="pdf" class="btn-print" style="flex:1; cursor:pointer;">
                         Vista Previa / Imprimir (PDF)
                    </button>
                    <button type="submit" name="formato" value="csv" class="btn-refund" style="flex:1; background:#e74c3c; cursor:pointer; color:white">
                         Exportar a Excel (CSV)
                    </button>
                </div>

            </form>
        </div>

    </div>

    <script>
        function toggleFechas() {
            var tipo = document.getElementById('tipoReporte').value;
            var divFechas = document.getElementById('rangoFechas');
            
            if (tipo === 'ventas') {
                divFechas.style.display = 'block';
            } else {
                divFechas.style.display = 'none';
            }
        }
    </script>
</div>

    </main>

    <?php if ($_SESSION['rol'] == 'admin') { ?>
     <nav>
        <a href="#" class="activa" onclick="mostrarSeccion('sec-ventas', this)">
            <img class="navicon" src="./assets/icons/monedanavbar.svg"> Ventas
        </a>
        <a href="#" onclick="mostrarSeccion('sec-inventario', this)">
            <img class="navicon" src="./assets/icons/inventarionavbar.svg"> Inventario
        </a>
        <a href="#" onclick="mostrarSeccion('sec-historial', this)">
            <img class="navicon" src="./assets/icons/historialnavbar.svg"> Historial
        </a>
        <a href="#" onclick="mostrarSeccion('sec-usuarios', this)">
            <img class="navicon" src="./assets/icons/usuariosnavbar.svg"> Usuarios
        </a>
        <a href="#" onclick="mostrarSeccion('sec-reportes', this)">
            <img class="navicon" src="./assets/icons/reportesnavbar.svg"> Reportes
        </a>
     </nav>
    <?php }else 
    { ?>
    <nav>
        <a href="#" class="activa" onclick="mostrarSeccion('sec-ventas', this)">
            <img class="navicon" src="./assets/icons/monedanavbar.svg"> Ventas
        </a>
        <a href="#" onclick="mostrarSeccion('sec-inventario', this)">
            <img class="navicon" src="./assets/icons/inventarionavbar.svg"> Inventario
        </a>
        <a href="#" onclick="mostrarSeccion('sec-historial', this)">
            <img class="navicon" src="./assets/icons/historialnavbar.svg"> Historial
        </a>
     </nav>
    <?php } ?>

    <script src="./assets/js/scripts.js"></script>
</body>
</html>