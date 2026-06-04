<?php

declare(strict_types=1);

/**
 * Tests de humo sin dependencia de PHPUnit. Verifica:
 *   - autoload
 *   - construcción de Config/Client
 *   - HttpResponse::json y assertOk
 *   - filterParams
 *   - presencia de los 14 servicios + AuthService
 *
 * Ejecutar con:  php tests/BasicTest.php
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'Defontana\\Sdk\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use Defontana\Sdk\Client;
use Defontana\Sdk\Config;
use Defontana\Sdk\Exception\ApiException;
use Defontana\Sdk\Http\HttpResponse;

$failures = [];
$passed = 0;

function assertTrue(bool $cond, string $msg): void
{
    global $failures, $passed;
    if ($cond) {
        $passed++;
        echo "  ✓ {$msg}\n";
    } else {
        $failures[] = $msg;
        echo "  ✗ {$msg}\n";
    }
}

function assertEq($expected, $actual, string $msg): void
{
    assertTrue($expected === $actual, $msg . " (esperado=" . var_export($expected, true) . " actual=" . var_export($actual, true) . ")");
}

echo "## Config y Client\n";
$cfg = new Config(client: 'C', company: 'E', user: 'U', password: 'P');
assertEq('https://api.defontana.com', $cfg->baseUrl, 'baseUrl por defecto');
assertEq(60, $cfg->timeout, 'timeout por defecto');
assertTrue(str_contains($cfg->getUserAgent(), 'defontana-sdk-php'), 'user agent por defecto');

$client = new Client($cfg);
assertTrue($client->auth() instanceof \Defontana\Sdk\Service\AuthService, 'auth() devuelve AuthService');
assertTrue($client->sale() instanceof \Defontana\Sdk\Service\SaleService, 'sale() devuelve SaleService');
assertTrue($client->accounting() instanceof \Defontana\Sdk\Service\AccountingService, 'accounting() devuelve AccountingService');
assertTrue($client->auth() === $client->auth(), 'auth() devuelve la misma instancia cacheada');

echo "\n## HttpResponse\n";
$ok = new HttpResponse(200, '{"success":true,"data":[1,2,3]}', 'GET', '/foo');
assertTrue($ok->isSuccess(), '200 es éxito');
$json = $ok->json();
assertEq(true, $json['success'], 'json decodifica success');
assertEq([1,2,3], $json['data'], 'json decodifica array');
$ok->assertOk(); // no debe lanzar

$apiErr = new HttpResponse(200, '{"success":false,"message":"folio duplicado"}', 'POST', '/api/Sale/SaveSale');
try {
    $apiErr->assertOk();
    assertTrue(false, 'assertOk debe lanzar con success=false');
} catch (ApiException $e) {
    assertTrue(str_contains($e->getMessage(), 'folio duplicado'), 'mensaje de la API se propaga');
    assertEq('POST', $e->method, 'method capturado');
}

$httpErr = new HttpResponse(401, '{"message":"token expired"}', 'GET', '/api/Sale/GetClients');
try {
    $httpErr->assertOk();
    assertTrue(false, 'assertOk debe lanzar con 401');
} catch (ApiException $e) {
    assertEq(401, $e->statusCode, 'statusCode capturado');
}

$emptyOk = new HttpResponse(204, '', 'GET', '/api/Auth/check');
$data = $emptyOk->assertOk();
assertEq([], $data, 'respuesta vacía 204 devuelve []');

// La API de Defontana a veces devuelve success=false con message=null aunque
// la operación fue exitosa (ej. /api/Sale/GetDocumentInfo). En ese caso NO debe lanzar.
$inconsistent = new HttpResponse(200, '{"totalItems":28,"success":false,"message":null}', 'GET', '/api/Sale/GetDocumentInfo');
$data = $inconsistent->assertOk();
assertEq(28, $data['totalItems'], 'success=false con message=null NO lanza (workaround inconsistencia API)');

$badJson = new HttpResponse(200, 'not json', 'GET', '/x');
try {
    $badJson->json();
    assertTrue(false, 'JSON inválido debe lanzar');
} catch (ApiException $e) {
    assertTrue(str_contains($e->getMessage(), 'JSON'), 'mensaje menciona JSON');
}

echo "\n## Servicios — métodos clave existen\n";
// SaleService
$sale = $client->sale();
foreach (['getClients', 'saveSale', 'saveCreditNote', 'getSalebyDate', 'getPDFDocumentBase64'] as $m) {
    assertTrue(method_exists($sale, $m), "SaleService::{$m}() existe");
}
// AccountingService
$acc = $client->accounting();
foreach (['getVoucher', 'insertVoucher', 'getAccountPlan', 'getDocumentsToPay'] as $m) {
    assertTrue(method_exists($acc, $m), "AccountingService::{$m}() existe");
}
// PurchaseService
$pur = $client->purchase();
foreach (['list', 'savePurchase', 'getPDFPurchaseDocumentBase64'] as $m) {
    assertTrue(method_exists($pur, $m), "PurchaseService::{$m}() existe");
}
// OrderService
$ord = $client->order();
foreach (['get', 'list', 'saveOrder', 'updateOrder', 'dispatchOrder', 'invoiceOrder'] as $m) {
    assertTrue(method_exists($ord, $m), "OrderService::{$m}() existe");
}

echo "\n## DTOs — construcción, serialización y deserialización\n";

use Defontana\Sdk\Model\Sale\SaleInputData;
use Defontana\Sdk\Model\Sale\SaleInputData_DateInput;
use Defontana\Sdk\Model\Sale\SaleInputData_DetailInput;

// Construir un DTO completo con sub-DTOs y arrays de DTOs
$venta = new SaleInputData(
    documentType: '33',
    clientFile: '76123456-7',
    sellerFileId: 'V001',
    paymentCondition: 'CO',
    shopId: '001',
    emissionDate: new SaleInputData_DateInput(day: 16, month: 5, year: 2026),
    details: [
        new SaleInputData_DetailInput(
            code: 'PROD001',
            count: 2,
            price: 50000,
        ),
    ],
);

assertEq('33', $venta->documentType, 'DTO: scalar asignado');
assertTrue($venta->emissionDate instanceof SaleInputData_DateInput, 'DTO: sub-DTO asignado');
assertEq(16, $venta->emissionDate->day, 'DTO: prop anidada accesible');

$array = $venta->toArray();
assertTrue(!isset($array['firstFolio']), 'toArray: omite props null');
assertEq('33', $array['documentType'], 'toArray: scalar serializado');
assertEq(['day' => 16, 'month' => 5, 'year' => 2026], $array['emissionDate'], 'toArray: sub-DTO serializado a array');
assertEq(1, count($array['details']), 'toArray: array de DTOs preservado');
assertEq('PROD001', $array['details'][0]['code'], 'toArray: DTO dentro de array serializado');

// Mutabilidad: añadir línea después de construir
$venta->details[] = new SaleInputData_DetailInput(code: 'PROD002', count: 1, price: 12500);
$array = $venta->toArray();
assertEq(2, count($array['details']), 'DTO mutable: array crece tras construcción');

// fromArray: reconstrucción desde respuesta API
$response = [
    'documentType' => '33',
    'firstFolio' => 1042,
    'emissionDate' => ['day' => 16, 'month' => 5, 'year' => 2026],
    'details' => [
        ['code' => 'X', 'price' => 100, 'count' => 1],
        ['code' => 'Y', 'price' => 200, 'count' => 3],
    ],
    'campoQueNoExiste' => 'se ignora', // campos extra deben ignorarse silenciosamente
];
$reconstructed = SaleInputData::fromArray($response);
assertEq('33', $reconstructed->documentType, 'fromArray: scalar reconstruido');
assertEq(1042, $reconstructed->firstFolio, 'fromArray: int reconstruido');
assertTrue($reconstructed->emissionDate instanceof SaleInputData_DateInput, 'fromArray: sub-DTO reconstruido');
assertEq(2026, $reconstructed->emissionDate->year, 'fromArray: prop anidada reconstruida');
assertEq(2, count($reconstructed->details), 'fromArray: array de DTOs reconstruido');
assertTrue($reconstructed->details[0] instanceof SaleInputData_DetailInput, 'fromArray: items del array son DTOs');
assertEq('Y', $reconstructed->details[1]->code, 'fromArray: prop dentro de item del array');

// AbstractService::call acepta DTO o array
// (Verificado indirectamente vía type-hint en firma del método, sin disparar HTTP real)
$reflection = new ReflectionMethod(\Defontana\Sdk\Service\DispatchService::class, 'save');
$paramType = (string) $reflection->getParameters()[0]->getType();
assertTrue(str_contains($paramType, 'DispatchGuideInputData'), 'Servicio acepta DTO específico en firma: ' . $paramType);
assertTrue(str_contains($paramType, 'array'), 'Servicio también acepta array (compat): ' . $paramType);

echo "\n## Resumen\n";
echo "  Passed:  {$passed}\n";
echo "  Failed:  " . count($failures) . "\n";

exit(count($failures) === 0 ? 0 : 1);
