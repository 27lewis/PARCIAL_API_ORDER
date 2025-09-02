<?php
// Función para consumir la API
function getApiData($url) {
    $json = file_get_contents($url);
    return json_decode($json, true);
}

// Variables de control
$selectedCustomer = isset($_POST['customer']) ? $_POST['customer'] : null;
$selectedOrder    = isset($_POST['order']) ? $_POST['order'] : null;

// Paso 1: traer todos los clientes
$customers = getApiData("http://localhost/Apipedidos/customers.php");

// Paso 2: si selecciona un cliente, traer sus órdenes
$orders = [];
if ($selectedCustomer) {
    $orders = getApiData("http://localhost/Apipedidos/orderscustomers.php?id=".$selectedCustomer);
}

// Paso 3: si selecciona una orden, traer detalles + info cliente + empleado
$orderDetails = [];
$customerData = [];
$employeeData = [];
$total = 0;
if ($selectedOrder) {
    // Detalles de la orden
    $orderDetails = getApiData("http://localhost/Apipedidos/orders.php?id=".$selectedOrder);

    if (!empty($orderDetails)) {
        $customerId = $orderDetails[0]['customerNumber'];

        // Datos del cliente
        $customerData = getApiData("http://localhost/Apipedidos/customers.php?id=".$customerId);

        // Empleado asociado
        if (!empty($customerData) && isset($customerData[0]['salesRepEmployeeNumber'])) {
            $empId = $customerData[0]['salesRepEmployeeNumber'];
            $employeeData = getApiData("http://localhost/Apipedidos/employees.php?id=".$empId);
        }

        // Calcular total
        foreach ($orderDetails as $item) {
            $total += $item['quantityOrdered'] * $item['priceEach'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>App Pedidos - Parcial</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9fafb;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
        }
        table th {
            background-color: #f1f1f1;
            text-align: center;
        }
        table td {
            text-align: center;
        }
        .order-total {
            font-size: 1.6rem;
            font-weight: bold;
            color: #198754;
            text-align: right;
        }
    </style>
</head>
<body class="container py-4">

    <div class="card p-4">
        <h2>Front-End Consumiendo API</h2>

        <!-- Paso 1: Selección de Cliente -->
        <form method="post" class="mb-3 row g-2 align-items-center">
            <div class="col-auto">
                <label for="customer" class="form-label">Clientes:</label>
            </div>
            <div class="col-auto">
                <select name="customer" id="customer" class="form-select">
                    <option value="">-- Seleccione un Cliente --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['customerNumber'] ?>" <?= ($selectedCustomer == $c['customerNumber']) ? 'selected' : '' ?>>
                            <?= $c['customerName'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" name="ok1" class="btn btn-primary">Ok</button>
            </div>
        </form>

        <!-- Paso 2: Selección de Orden -->
        <?php if ($selectedCustomer && !empty($orders)): ?>
            <form method="post" class="mb-3 row g-2 align-items-center">
                <input type="hidden" name="customer" value="<?= $selectedCustomer ?>">
                <div class="col-auto">
                    <label for="order" class="form-label">Órdenes:</label>
                </div>
                <div class="col-auto">
                    <select name="order" id="order" class="form-select">
                        <option value="">-- Seleccione una Orden --</option>
                        <?php foreach ($orders as $o): ?>
                            <option value="<?= $o['orderNumber'] ?>" <?= ($selectedOrder == $o['orderNumber']) ? 'selected' : '' ?>>
                                Orden #<?= $o['orderNumber'] ?> - <?= $o['orderDate'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" name="ok2" class="btn btn-success">Ok</button>
                </div>
            </form>
        <?php endif; ?>

        <!-- Paso 3: Mostrar detalles -->
        <?php if ($selectedOrder && !empty($orderDetails)): ?>
            <div class="mb-4">
                <h5 class="text-primary">Datos del Cliente</h5>
                <p><strong>Número Cliente:</strong> <?= $customerData[0]['customerNumber'] ?></p>
                <p><strong>Nombre:</strong> <?= $customerData[0]['customerName'] ?></p>
                <p><strong>Teléfono:</strong> <?= $customerData[0]['phone'] ?></p>
            </div>

            <div class="mb-4">
                <h5 class="text-primary">Detalles de la Orden</h5>
                <p><strong>Número de Orden:</strong> <?= $selectedOrder ?></p>
                <p><strong>Fecha:</strong> <?= $orderDetails[0]['orderDate'] ?></p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>productCode</th>
                            <th>productName</th>
                            <th>quantityOrdered</th>
                            <th>priceEach</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderDetails as $item): ?>
                            <tr>
                                <td><?= $item['productCode'] ?></td>
                                <td><?= $item['productName'] ?></td>
                                <td><?= $item['quantityOrdered'] ?></td>
                                <td><?= number_format($item['priceEach'], 0, ',', '.') ?></td>
                                <td><?= number_format($item['quantityOrdered'] * $item['priceEach'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p class="order-total">Total de la Orden: $<?= number_format($total, 0, ',', '.') ?>.00</p>

            <div class="text-center">
                <a href="" class="btn btn-secondary">Back</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
