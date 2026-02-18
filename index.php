<?php
require_once 'bill.php';

$view = ['result' => null, 'formData' => [], 'shareURL' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handlePOST($_POST);
    if ($result['success']) {
        header('Location: index.php' . buildResultURL($_POST));
        exit;
    }
    $view['result']   = $result;
    $view['formData'] = $_POST;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = handleGET($_GET);
    if ($result !== null) {
        $view['result']   = $result;
        $view['formData'] = $_GET;
        $view['shareURL'] = buildResultURL($_GET);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="bill.css">
    <title>WEB-DEV MINIQUEST</title>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h4 fw-bold mt-2" style="color: black; text-align: center;">Electro Bill App</h2>
                        <form method="POST" action="index.php">
                            <label for="Name" class="form-label">Customer Name</label>
                            <input id="Name" type="text" class="form-control" name="name"
                            placeholder="Type name here...">
                            <label for="PRating" class="form-label">Previous Rating (kW)</label>
                            <input id="PRating" type="number" class="form-control" name="previous_reading"
                            placeholder="Enter previous rating...">
                            <label for="CRating" class="form-label">Current Rating (kW)</label>
                            <input id="CRating" type="number" class="form-control" name="current_reading"
                            placeholder="Enter current rating...">
                            <label for="Customer" class="form-label mt-2">Customer Type:</label>
                            <select id="Customer" class="form-select" name="customer_type">
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                            <button id="submitBtn" class="btn btn-outline-primary w-100 mt-2">
                                CALCULATE BILL
                            </button>
                        </form>

                        <?php if ($view['result'] !== null): ?>
                            <?php if (!$view['result']['success']): ?>
                                <div class="alert alert-danger mt-3">
                                    <?= $view['result']['error'] ?>
                                </div>
                            <?php else: ?>
                                <div class="mt-3">
                                    <p><strong>Consumer Name:</strong> <?= $view['result']['name'] ?></p>
                                    <p><strong>Customer Type:</strong> <?= $view['result']['customerType'] ?></p>
                                    <p><strong>Usage:</strong> <?= number_format($view['result']['usage'], 2) ?> kWh</p>
                                    <p><strong>Rate per kWh:</strong> ₱ <?= number_format($view['result']['rate'], 2) ?></p>
                                    <?php if ($view['result']['surcharge'] > 0): ?>
                                    <p><strong>Service Surcharge:</strong> ₱ <?= number_format($view['result']['surcharge'], 2) ?></p>
                                    <?php endif; ?>
                                    <p><strong>Total Bill:</strong> ₱ <?= number_format($view['result']['totalBill'], 2) ?></p>
                                </div>
                                <a href="index.php?reset=1" class="btn btn-outline-secondary w-100 mt-2">New Calculation</a>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>