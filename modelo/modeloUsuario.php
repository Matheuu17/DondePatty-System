<?php
require_once('../modelo/modeloConexion.php');

class ModeloUsuario {
    private $db;  
    public function __construct() {
        $this->db = new claseMantenimiento();
        $this->db->conectar();
    }

    public function autenticar($username, $password) {
        $username = $this->db->escapar($username);
        $sql = "SELECT id, nombre, password, role_id
                FROM usuarios
                WHERE nombre = '$username'";
        $result = $this->db->consultar($sql);
        $user = $result[0] ?? null;

        if ($user && password_verify($password, $user['password'])) {
            $user['username'] = $user['nombre'];
            return $user;
        }
        return false;
    }


    public function registrar($datos) {
        $username = $this->db->escapar($datos['username']);

        $checkSql = "SELECT id FROM usuarios WHERE nombre = '$username'";
        if (!empty($this->db->consultar($checkSql))) {
            return false;
        }

        // hash seguro
        $hash = password_hash($datos['password'], PASSWORD_DEFAULT); // no lo escapes

        $role_id = (int)$datos['role_id'];
        $hashEscapado = $this->db->escapar($hash);

        $sql = "INSERT INTO usuarios (nombre, password, role_id)
                VALUES ('$username', '$hashEscapado', $role_id)";

        return $this->db->ejecutar($sql);
    }


    // CRUD USER - Para el administrador

    public function createUser($nombre, $password, $role_id) {
        $nombre = $this->db->escapar($nombre);
        $hash   = password_hash($password, PASSWORD_DEFAULT);
        $hash   = $this->db->escapar($hash);
        $role_id = (int)$role_id;

        $sql = "INSERT INTO usuarios (nombre, password, role_id)
                VALUES ('$nombre', '$hash', $role_id)";
        return $this->db->ejecutar($sql);
    }


    public function readUser() {
        $sql = "SELECT id, nombre, password, role_id FROM usuarios";
        return $this->db->consultar($sql);
    }

    public function updateUser($id, $nombre, $password, $role_id){
        $id = (int)$id;
        $role_id = (int)$role_id;
        $nombre = $this->db->escapar($nombre);

        $set = "nombre='$nombre', role_id=$role_id";

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $hash = $this->db->escapar($hash);
            $set .= ", password='$hash'";
        }

        $sql = "UPDATE usuarios SET $set WHERE id=$id";
        return $this->db->ejecutar($sql);
    }

    public function deleteUser($id){
            $id = (int)$id;
            $sqlUser = "DELETE FROM usuarios WHERE id=$id";
            return $this->db->ejecutar($sqlUser);
    }

    // CRUD USER - Para el cocinero

    public function createProducto($nombre, $descripcion, $precio, $categoria, $activo) {
        $nombre = $this->db->escapar($nombre);
        $descripcion = $this->db->escapar($descripcion);
        $precio = (float)$precio; // DECIMAL
        $categoria = $this->db->escapar($categoria);
        $activo = (int)$activo;
        $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, activo)
                VALUES ('$nombre', '$descripcion', $precio, '$categoria', $activo)";
        return $this->db->ejecutar($sql);
    }

    public function readProducto() {
        $sql = "SELECT id_producto, nombre, descripcion, precio, categoria, activo FROM productos";
        return $this->db->consultar($sql);
    }

    public function updateProducto($id_producto, $nombre, $descripcion, $precio, $categoria, $activo){
        $id_producto = (int)$id_producto;
        $precio = (float)$precio;
        $nombre = $this->db->escapar($nombre);
        $descripcion = $this->db->escapar($descripcion);
        $categoria = $this->db->escapar($categoria);
        $activo = (int)$activo;

        $sql = "UPDATE productos 
                SET nombre='$nombre',
                    descripcion='$descripcion',
                    precio=$precio,
                    categoria='$categoria',
                    activo=$activo
                WHERE id_producto=$id_producto";
        return $this->db->ejecutar($sql);
    }

    public function deleteProducto($id_producto){
            $id_producto = (int)$id_producto;
            $sqlProducto = "DELETE FROM productos WHERE id_producto=$id_producto";
            return $this->db->ejecutar($sqlProducto);
    }

    // Mesero

    public function getClientes() {
        $sql = "SELECT id AS id_cliente, nombre 
                FROM usuarios
                WHERE role_id = 6";
        return $this->db->consultar($sql);
    }

   public function getPedidosMesero($id_mesero) {
        $id_mesero = (int)$id_mesero;
        $sql = "SELECT 
                    p.id_pedido,    
                    m.nombre_mesa,
                    p.fecha_hora,
                    p.estado,
                    p.total,
                    u.nombre AS nombre_cliente
                FROM pedidos p
                JOIN mesas m ON m.id_mesa = p.id_mesa
                LEFT JOIN usuarios u ON u.id = p.id_cliente
                WHERE p.id_mesero = $id_mesero
                AND p.estado IN ('pendiente','en_preparacion','listo','entregado','para_cobrar','cobrado')";
        return $this->db->consultar($sql);
    }

   public function getDetallePedidoMesero($id_pedido) {
        $id_pedido = (int)$id_pedido;
        
        $sql = "SELECT 
                    dp.cantidad, 
                    dp.nota, 
                    p.nombre, 
                    p.precio as precio_unitario
                FROM detalle_pedido dp
                JOIN productos p ON dp  .id_producto = p.id_producto
                WHERE dp.id_pedido = $id_pedido";
        
        $result = $this->db->ejecutar($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

     /* MESAS */
    public function getMesas() {
        $sql = "SELECT id_mesa, nombre_mesa, estado FROM mesas ORDER BY id_mesa";
        return $this->db->consultar($sql);
    }

    public function getMesaById($id_mesa) {
        $id_mesa = (int)$id_mesa;
        $sql = "SELECT id_mesa, nombre_mesa, estado FROM mesas WHERE id_mesa = $id_mesa";
        $res = $this->db->consultar($sql);
        return $res ? $res[0] : null;
    }

    /* PEDIDOS */
    public function getPedidoAbiertoPorMesa($id_mesa) {
        $id_mesa = (int)$id_mesa;
        $sql = "SELECT * FROM pedidos
                WHERE id_mesa = $id_mesa
                AND estado IN ('pendiente','en_preparacion','listo', 'entregado', 'para_cobrar', 'cobrado')
                ORDER BY id_pedido DESC
                LIMIT 1";
        $res = $this->db->consultar($sql);
        return $res ? $res[0] : null;
    }

    public function abrirPedido($id_mesa, $id_mesero) {
        $id_mesa   = (int)$id_mesa;
        $id_mesero = (int)$id_mesero;
        $sql = "INSERT INTO pedidos (id_cliente, id_mesa, id_mesero, fecha_hora, estado, total)
                VALUES (NULL, $id_mesa, $id_mesero, NOW(), 'pendiente', 0)";
        $this->db->ejecutar($sql);
        return $this->db->ultimoId();
    }


    public function actualizarEstadoPedido($id_pedido, $estado) {
        $id_pedido = (int)$id_pedido;
        $estado = $this->db->escapar($estado);
        $sql = "UPDATE pedidos SET estado = '$estado' WHERE id_pedido = $id_pedido";
        return $this->db->ejecutar($sql);
    }

    public function actualizarTotalPedido($id_pedido) {
        $id_pedido = (int)$id_pedido;
        $sql = "UPDATE pedidos p
                SET total = (
                    SELECT IFNULL(SUM(cantidad * precio_unitario),0)
                    FROM detalle_pedido
                    WHERE id_pedido = $id_pedido
                )
                WHERE p.id_pedido = $id_pedido";
        return $this->db->ejecutar($sql);
    }

    /* DETALLE */
    public function getDetallePedido($id_pedido) {
        $id_pedido = (int)$id_pedido;
        $sql = "SELECT d.id_detalle,
                       d.id_pedido,
                       d.id_producto,
                       d.cantidad,
                       d.precio_unitario,
                       d.nota,
                       p.nombre AS nombre_producto
                FROM detalle_pedido d
                JOIN productos p ON p.id_producto = d.id_producto
                WHERE d.id_pedido = $id_pedido";
        return $this->db->consultar($sql);
    }

    public function agregarItemPedido($id_pedido, $id_producto, $cantidad, $nota = '') {
        $id_pedido   = (int)$id_pedido;
        $id_producto = (int)$id_producto;
        $cantidad    = (int)$cantidad;
        $nota        = $this->db->escapar($nota);

        $sqlP = "SELECT precio FROM productos WHERE id_producto = $id_producto";
        $res  = $this->db->consultar($sqlP);
        if (!$res) return false;
        $precio = (float)$res[0]['precio'];

        $sql = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, nota, estado_item)
                VALUES ($id_pedido, $id_producto, $cantidad, $precio, '$nota', 'pendiente')";
        return $this->db->ejecutar($sql);
    }

    public function eliminarItemPedido($id_detalle) {
        $id_detalle = (int)$id_detalle;
        $sql = "DELETE FROM detalle_pedido WHERE id_detalle = $id_detalle";
        return $this->db->ejecutar($sql);
    }

    public function getIdPedidoPorDetalle($id_detalle) {
        $id_detalle = (int)$id_detalle;
        $sql = "SELECT id_pedido FROM detalle_pedido WHERE id_detalle = $id_detalle";
        $res = $this->db->consultar($sql);
        return $res ? (int)$res[0]['id_pedido'] : 0;
    }

    /* PRODUCTOS */
    public function getProductosActivos($busqueda = '') {
        $busqueda = $this->db->escapar("%$busqueda%");
        $sql = "SELECT id_producto, nombre, precio, categoria
                FROM productos
                WHERE activo = 1
                  AND nombre LIKE '$busqueda'
                ORDER BY categoria, nombre";
        return $this->db->consultar($sql);
    }
        // Crear pedido desde la vista del mesero
    public function crearPedidoMesero($id_mesa, $id_mesero, $id_cliente, $total) {
        $id_mesa   = (int)$id_mesa;
        $id_mesero = (int)$id_mesero;
        $total     = (float)$total;

        if ($id_cliente) {
            $id_cliente = (int)$id_cliente;
            // id_cliente, id_mesa, id_mesero, fecha_hora, estado, total
            $sql = "INSERT INTO pedidos (id_cliente, id_mesa, id_mesero, fecha_hora, estado, total)
                    VALUES ($id_cliente, $id_mesa, $id_mesero, NOW(), 'pendiente', $total)";
        } else {
            // sin cliente: pon NULL en id_cliente explícitamente
            $sql = "INSERT INTO pedidos (id_cliente, id_mesa, id_mesero, fecha_hora, estado, total)
                    VALUES (NULL, $id_mesa, $id_mesero, NOW(), 'pendiente', $total)";
        }

        $this->db->ejecutar($sql);
        return $this->db->ultimoId();
    }


    // Insertar líneas de detalle
    public function insertarDetallePedidoMesero($id_pedido, $id_producto, $cantidad, $precio_unitario, $nota = '') {
        $id_pedido   = (int)$id_pedido;
        $id_producto = (int)$id_producto;
        $cantidad    = (int)$cantidad;
        $precio      = (float)$precio_unitario;
        $nota        = $this->db->escapar($nota);

        $sql = "INSERT INTO detalle_pedido
                (id_pedido, id_producto, cantidad, precio_unitario, nota, estado_item)
                VALUES ($id_pedido, $id_producto, $cantidad, $precio, '$nota', 'pendiente')";
        return $this->db->ejecutar($sql);
    }

    // Marcar mesa ocupada
    public function marcarMesaOcupada($id_mesa) {
        $id_mesa = (int)$id_mesa;
        $sql = "UPDATE mesas SET estado = 'ocupada' WHERE id_mesa = $id_mesa";
        return $this->db->ejecutar($sql);
    }

    public function getComandasCocina() {
        $sql = "SELECT 
                    p.id_pedido,
                    m.nombre_mesa,
                    p.fecha_hora,
                    p.estado,
                    SUM(d.cantidad * d.precio_unitario) AS total,
                    u.nombre AS nombre_cliente
                FROM pedidos p
                JOIN mesas m        ON m.id_mesa = p.id_mesa
                JOIN detalle_pedido d ON d.id_pedido = p.id_pedido
                LEFT JOIN usuarios u ON u.id = p.id_cliente
                GROUP BY p.id_pedido, m.nombre_mesa, p.fecha_hora, p.estado, u.nombre
                ORDER BY p.fecha_hora ASC";
        return $this->db->consultar($sql);
}


    // Detalle de una comanda (para mostrar productos en la card)
    public function getDetalleComanda($id_pedido) {
        $id_pedido = (int)$id_pedido;
        $sql = "SELECT d.cantidad,
                    d.nota,
                    pr.nombre,
                    d.estado_item
                FROM detalle_pedido d
                JOIN productos pr ON pr.id_producto = d.id_producto
                WHERE d.id_pedido = $id_pedido";
        return $this->db->consultar($sql);
    }

    // Cambiar estado del pedido
    public function actualizarEstadoPedidoCocina($id_pedido, $nuevoEstado) {
        $id_pedido   = (int)$id_pedido;
        $nuevoEstado = $this->db->escapar($nuevoEstado);
        $sql = "UPDATE pedidos SET estado = '$nuevoEstado' WHERE id_pedido = $id_pedido";
        return $this->db->ejecutar($sql);
    }

    // Pedidos en estado "para_cobrar" para el cajero
    public function getPedidosParaCobrar() {
        $sql = "SELECT 
                    p.id_pedido,
                    m.nombre_mesa,
                    p.fecha_hora,
                    p.total,
                    p.estado,
                    u.nombre AS nombre_cliente
                FROM pedidos p
                JOIN mesas m ON m.id_mesa = p.id_mesa
                LEFT JOIN usuarios u ON u.id = p.id_cliente
                WHERE p.estado = 'para_cobrar'
                ORDER BY p.fecha_hora ASC";
        return $this->db->consultar($sql);
    }

    // Detalle de un pedido (puedes reutilizar si ya tienes algo igual)
    public function getDetallePedidoCajero($id_pedido) {
        $id_pedido = (int)$id_pedido;
        $sql = "SELECT d.cantidad,
                    d.precio_unitario,
                    d.nota,
                    pr.nombre
                FROM detalle_pedido d
                JOIN productos pr ON pr.id_producto = d.id_producto
                WHERE d.id_pedido = $id_pedido";
        return $this->db->consultar($sql);
    }

    // Marcar pedido pagado y liberar mesa
    public function cobrarPedidoYLiberarMesa($id_pedido) {
        $id_pedido = (int)$id_pedido;

        // Obtener id_mesa del pedido
        $sqlMesa = "SELECT id_mesa FROM pedidos WHERE id_pedido = $id_pedido";
        $res = $this->db->consultar($sqlMesa);
        if (!$res) return false;
        $id_mesa = (int)$res[0]['id_mesa'];

        // Marcar pedido pagado
        $sqlPedido = "UPDATE pedidos SET estado = 'cobrado' WHERE id_pedido = $id_pedido";
        $this->db->ejecutar($sqlPedido);

        // Liberar mesa
        $sqlMesaUpd = "UPDATE mesas SET estado = 'libre' WHERE id_mesa = $id_mesa";
        return $this->db->ejecutar($sqlMesaUpd);
    }

    // CAJERO

    public function getPedidosCobrados() {
        $sql = "SELECT 
                    p.id_pedido, 
                    p.total, 
                    p.fecha_hora, 
                    m.nombre_mesa,
                    u.nombre AS nombre_cliente
                FROM pedidos p 
                JOIN mesas m ON p.id_mesa = m.id_mesa 
                LEFT JOIN usuarios u ON u.id = p.id_cliente
                WHERE p.estado = 'cobrado' 
                LIMIT 50";
        $result = $this->db->ejecutar($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getPedidosCliente($id_cliente) {
        $id_cliente = (int)$id_cliente;
        $sql = "SELECT 
                    p.id_pedido,
                    p.fecha_hora,
                    p.estado,
                    p.total
                FROM pedidos p
                WHERE p.id_cliente = $id_cliente
                ORDER BY p.fecha_hora DESC";
        return $this->db->consultar($sql);
    }

    // ALMACENERO

   public function getInsumos() {
        $sql = "SELECT id_insumo, nombre, unidad, stock_actual, stock_minimo
                FROM insumos
                ORDER BY nombre";
        return $this->db->consultar($sql);
    }

    public function actualizarInsumo($id_insumo, $stock_actual, $stock_minimo) {
        $id_insumo    = (int)$id_insumo;
        $stock_actual = (float)$stock_actual;
        $stock_minimo = (float)$stock_minimo;

        $sql = "UPDATE insumos
                SET stock_actual = $stock_actual,
                    stock_minimo = $stock_minimo
                WHERE id_insumo = $id_insumo";
        return $this->db->ejecutar($sql);
    }
    public function crearInsumo($nombre, $unidad, $stock_actual, $stock_minimo) {
        $nombre       = $this->db->escapar($nombre);
        $unidad       = $this->db->escapar($unidad);
        $stock_actual = (float)$stock_actual;
        $stock_minimo = (float)$stock_minimo;

        $sql = "INSERT INTO insumos (nombre, unidad, stock_actual, stock_minimo)
                VALUES ('$nombre', '$unidad', $stock_actual, $stock_minimo)";
        return $this->db->ejecutar($sql);
    }

        // 1) Ventas y tickets (hoy)
    public function getResumenHoy() {
        $sql = "SELECT 
                    IFNULL(SUM(total),0)   AS total_vendido,
                    COUNT(*)               AS total_pedidos
                FROM pedidos
                WHERE estado = 'cobrado'
                AND DATE(fecha_hora) = CURDATE()";
        $res = $this->db->consultar($sql);
        $row = $res[0] ?? ['total_vendido'=>0,'total_pedidos'=>0];
        $row['ticket_promedio'] = $row['total_pedidos'] > 0
            ? $row['total_vendido'] / $row['total_pedidos']
            : 0;
        return $row;
    }

    // 2) Plato más vendido
    public function getPlatoMasVendido() {
        $sql = "SELECT pr.id_producto,
                    pr.nombre AS nombre,
                    SUM(d.cantidad) AS total_vendidos
                FROM detalle_pedido d
                JOIN productos pr ON pr.id_producto = d.id_producto
                GROUP BY pr.id_producto, pr.nombre
                ORDER BY total_vendidos DESC
                LIMIT 1";
        $res = $this->db->consultar($sql);
        return $res[0] ?? [];
    }

    // 3) Cliente más frecuente
    public function getClienteTop() {
        $sql = "SELECT u.id,
                    u.nombre AS nombre,
                    COUNT(p.id_pedido) AS total_pedidos
                FROM pedidos p
                JOIN usuarios u ON u.id = p.id_cliente
                GROUP BY u.id, u.nombre
                ORDER BY total_pedidos DESC
                LIMIT 1";
        $res = $this->db->consultar($sql);
        return $res[0] ?? [];
    }

    // 4) Mesero con más comandas
    public function getMeseroTop() {
        $sql = "SELECT u.id,
                    u.nombre AS nombre,
                    COUNT(p.id_pedido) AS total_comandas
                FROM pedidos p
                JOIN usuarios u ON u.id = p.id_mesero
                GROUP BY u.id, u.nombre
                ORDER BY total_comandas DESC
                LIMIT 1";
        $res = $this->db->consultar($sql);
        return $res[0] ?? [];
    }

    // 5) Ventas por día (últimos 7 días, solo cobrados)
    public function getVentasPorDia() {
        $sql = "SELECT DATE(p.fecha_hora) AS fecha,
                    SUM(p.total) AS ventas_dia
                FROM pedidos p
                WHERE p.estado = 'cobrado'
                GROUP BY DATE(p.fecha_hora)
                ORDER BY fecha DESC
                LIMIT 7";
        return $this->db->consultar($sql);
    }

    // 6) Top 5 platos
    public function getTopPlatos() {
        $sql = "SELECT pr.nombre AS nombre,
                    SUM(d.cantidad) AS total_vendidos,
                    SUM(d.cantidad * d.precio_unitario) AS total_ingresos
                FROM detalle_pedido d
                JOIN productos pr ON pr.id_producto = d.id_producto
                GROUP BY pr.id_producto, pr.nombre
                ORDER BY total_vendidos DESC
                LIMIT 5";
        return $this->db->consultar($sql);
    }



}
?>
