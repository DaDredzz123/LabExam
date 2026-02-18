<?php

function calculateUsage(float $currentReading, float $previousReading): float
{
    return $currentReading - $previousReading;
}

function validateReadings(float $currentReading, float $previousReading): ?string
{
    if ($currentReading < $previousReading) {
        return "Invalid Reading: Current reading cannot be lower than previous.";
    }
    return null;
}

function getRatePerKwh(float $usage): float
{
    return ($usage <= 200) ? 10.00 : 15.00;
}

function getCustomerSurcharge(string $customerType): float
{
    return (strtolower($customerType) === 'commercial') ? 500.00 : 0.00;
}

function calculateTotalBill(float $usage, float $ratePerKwh, string $customerType): float
{
    $baseBill  = $usage * $ratePerKwh;
    $surcharge = getCustomerSurcharge($customerType);
    return $baseBill + $surcharge;
}

function runCalculation(array $data): array
{
    $name            = trim($data['name'] ?? '');
    $previousReading = floatval($data['previous_reading'] ?? 0);
    $currentReading  = floatval($data['current_reading']  ?? 0);
    $customerType    = trim($data['customer_type'] ?? 'Residential');

    $validationError = validateReadings($currentReading, $previousReading);
    if ($validationError !== null) {
        return [
            'success' => false,
            'error'   => $validationError,
        ];
    }

    $usage     = calculateUsage($currentReading, $previousReading);
    $rate      = getRatePerKwh($usage);
    $surcharge = getCustomerSurcharge($customerType);
    $totalBill = calculateTotalBill($usage, $rate, $customerType);

    return [
        'success'      => true,
        'name'         => htmlspecialchars($name),
        'customerType' => htmlspecialchars($customerType),
        'usage'        => $usage,
        'rate'         => $rate,
        'surcharge'    => $surcharge,
        'totalBill'    => $totalBill,
    ];
}

function handlePOST(array $postData): array
{
    return runCalculation($postData);
}

function handleGET(array $getData): ?array
{
    if (isset($getData['reset']) && $getData['reset'] === '1') {
        return null;
    }

    if (
        isset($getData['view']) && $getData['view'] === 'result' &&
        isset($getData['name'], $getData['previous_reading'],
              $getData['current_reading'], $getData['customer_type'])
    ) {
        return runCalculation($getData);
    }

    return null;
}

function buildResultURL(array $data): string
{
    return '?' . http_build_query([
        'view'             => 'result',
        'name'             => trim($data['name']             ?? ''),
        'previous_reading' => trim($data['previous_reading'] ?? ''),
        'current_reading'  => trim($data['current_reading']  ?? ''),
        'customer_type'    => trim($data['customer_type']    ?? 'Residential'),
    ]);
}