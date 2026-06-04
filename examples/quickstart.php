<?php

declare(strict_types=1);

/**
 * Ejemplo de uso del SDK Defontana.
 *
 *   1. Copia .env.example a .env y completa las credenciales.
 *   2. composer install
 *   3. php examples/quickstart.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Defontana\Sdk\Client;
use Defontana\Sdk\Config;
use Defontana\Sdk\Exception\ApiException;
use Defontana\Sdk\Exception\AuthException;
use Defontana\Sdk\Exception\NetworkException;

// Cargar .env (opcional, requiere vlucas/phpdotenv)
if (class_exists(\Dotenv\Dotenv::class) && file_exists(__DIR__ . '/../.env')) {
    \Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();
}

$required = ['DEFONTANA_CLIENT', 'DEFONTANA_COMPANY', 'DEFONTANA_USER', 'DEFONTANA_PASSWORD'];
foreach ($required as $key) {
    if (empty($_ENV[$key] ?? getenv($key))) {
        fwrite(STDERR, "Falta variable de entorno: {$key}\n");
        exit(1);
    }
}

$config = new Config(
    client:   (string) ($_ENV['DEFONTANA_CLIENT']   ?? getenv('DEFONTANA_CLIENT')),
    company:  (string) ($_ENV['DEFONTANA_COMPANY']  ?? getenv('DEFONTANA_COMPANY')),
    user:     (string) ($_ENV['DEFONTANA_USER']     ?? getenv('DEFONTANA_USER')),
    password: (string) ($_ENV['DEFONTANA_PASSWORD'] ?? getenv('DEFONTANA_PASSWORD')),
);

$defontana = new Client($config);

try {
    // 1) Login explícito (opcional — el SDK lo hace solo en la primera llamada)
    echo "▶ Autenticando...\n";
    $defontana->auth()->login();
    echo "  Token vigente hasta: " . date('c', (int) $defontana->auth()->getExpiresAt()) . "\n\n";

    // 2) Info de la empresa
    echo "▶ Información de la empresa:\n";
    $empresa = $defontana->company()->list();
    print_r($empresa);
    echo "\n";

    // 3) Primeros 5 clientes activos
    echo "▶ Primeros 5 clientes activos:\n";
    $clientes = $defontana->sale()->getClients(
        status: 1,
        itemsPerPage: 5,
        pageNumber: 1,
    );
    foreach ($clientes['clients'] ?? [] as $c) {
        printf("  %s | %s\n", $c['legalCode'] ?? '?', $c['name'] ?? '?');
    }
    echo "\n";

    // 4) Ventas del mes
    echo "▶ Ventas de los últimos 30 días (primer página):\n";
    $ventas = $defontana->sale()->getSalebyDate(
        initialDate: date('Y-m-d', strtotime('-30 days')),
        endingDate:  date('Y-m-d'),
        itemsPerPage: 10,
        pageNumber: 1,
    );
    printf("  Total documentos en página: %d\n", count($ventas['salesDocuments'] ?? $ventas['documents'] ?? []));

    // 5) (Comentado) Crear una factura usando DTO tipado
    //
    // use Defontana\Sdk\Model\Sale\SaleInputData;
    // use Defontana\Sdk\Model\Sale\SaleInputData_DateInput;
    // use Defontana\Sdk\Model\Sale\SaleInputData_DetailInput;
    //
    // $resp = $defontana->sale()->saveSale(new SaleInputData(
    //     documentType:     '33',
    //     clientFile:       '76123456-7',
    //     sellerFileId:     'V001',
    //     shopId:           '001',
    //     paymentCondition: 'CO',
    //     emissionDate: new SaleInputData_DateInput(day: (int)date('j'), month: (int)date('n'), year: (int)date('Y')),
    //     details: [
    //         new SaleInputData_DetailInput(code: 'PROD001', count: 1, price: 50000),
    //     ],
    // ));
    // echo "Folio asignado: " . ($resp['firstFolio'] ?? '?') . "\n";
} catch (AuthException $e) {
    fwrite(STDERR, "✗ Auth: {$e->getMessage()}\n");
    exit(2);
} catch (NetworkException $e) {
    fwrite(STDERR, "✗ Red: {$e->getMessage()}\n");
    exit(3);
} catch (ApiException $e) {
    fwrite(STDERR, "✗ API ({$e->statusCode}): {$e->getMessage()}\n");
    if ($e->rawBody) {
        fwrite(STDERR, "  Body: " . substr($e->rawBody, 0, 500) . "\n");
    }
    exit(4);
}
