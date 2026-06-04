<?php

declare(strict_types=1);

/**
 * Prueba funcional contra el API real de Defontana.
 *
 * Credenciales por variables de entorno:
 *   DEFONTANA_CLIENT, DEFONTANA_COMPANY, DEFONTANA_USER, DEFONTANA_PASSWORD
 *
 * Sólo ejecuta operaciones de LECTURA. No crea, modifica ni elimina nada.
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
use Defontana\Sdk\Exception\AuthException;
use Defontana\Sdk\Exception\NetworkException;

function env(string $key): string
{
    $v = getenv($key) ?: ($_ENV[$key] ?? '');
    if ($v === '') {
        fwrite(STDERR, "Falta variable de entorno: {$key}\n");
        exit(1);
    }
    return (string) $v;
}

function step(string $title, callable $fn): void
{
    echo "\n▶ {$title}\n";
    $t0 = microtime(true);
    try {
        $fn();
        $ms = (int) round((microtime(true) - $t0) * 1000);
        echo "  ✓ OK ({$ms}ms)\n";
    } catch (Throwable $e) {
        $ms = (int) round((microtime(true) - $t0) * 1000);
        $class = $e::class;
        echo "  ✗ FALLÓ ({$ms}ms): [{$class}] {$e->getMessage()}\n";
        if ($e instanceof ApiException) {
            echo "    HTTP {$e->statusCode}\n";
            if ($e->rawBody) {
                echo "    Body: " . substr($e->rawBody, 0, 500) . "\n";
            }
        }
    }
}

function dump(string $label, mixed $value, int $maxLines = 8): void
{
    $rendered = print_r($value, true);
    $lines = explode("\n", $rendered);
    if (count($lines) > $maxLines) {
        $lines = array_slice($lines, 0, $maxLines);
        $lines[] = '  ... (truncado)';
    }
    echo "  [{$label}] " . implode("\n  ", $lines) . "\n";
}

$config = new Config(
    client:   env('DEFONTANA_CLIENT'),
    company:  env('DEFONTANA_COMPANY'),
    user:     env('DEFONTANA_USER'),
    password: env('DEFONTANA_PASSWORD'),
);

echo "Defontana SDK PHP — prueba funcional (READ-ONLY)\n";
echo "Base URL: {$config->baseUrl}\n";
echo "Client:   {$config->client}\n";
echo "Company:  {$config->company}\n";
echo "User:     {$config->user}\n";
echo str_repeat('─', 60) . "\n";

$df = new Client($config);

// ── 1. Login explícito ────────────────────────────────────────────────────
step('Login (GET /api/Auth)', function () use ($df) {
    $df->auth()->login();
    $token = $df->auth()->getAccessToken();
    $exp   = $df->auth()->getExpiresAt();
    echo "  Token (primeros 32 chars): " . substr((string) $token, 0, 32) . "...\n";
    echo "  Expira: " . date('c', (int) $exp) . " (" . max(0, $exp - time()) . "s)\n";
});

// ── 2. Validar sesión ─────────────────────────────────────────────────────
step('Validar sesión (GET /api/Auth/check)', function () use ($df) {
    $res = $df->auth()->check();
    dump('respuesta', $res);
});

// ── 3. Info de la empresa ─────────────────────────────────────────────────
step('Info de la empresa (GET /api/Company)', function () use ($df) {
    $res = $df->company()->list();
    $data = $res['data'] ?? [];
    echo "  Empresa:  " . ($data['name'] ?? '?') . "\n";
    echo "  RUT:      " . ($data['legalCode'] ?? '?') . "\n";
    echo "  Email:    " . ($data['email'] ?? '?') . "\n";
    echo "  Giro:     " . substr($data['giro'] ?? '?', 0, 60) . "\n";
});

// ── 4. Listar clientes (primera página) ───────────────────────────────────
step('Listar clientes activos (GET /api/Sale/GetClients)', function () use ($df) {
    $res = $df->sale()->getClients(status: 1, itemsPerPage: 5, pageNumber: 1);
    echo "  Total clientes activos: " . ($res['totalItems'] ?? 0) . "\n";
    echo "  Clientes en página:     " . count($res['clientList'] ?? []) . "\n";
    foreach (array_slice($res['clientList'] ?? [], 0, 3) as $c) {
        echo "    · " . ($c['legalCode'] ?? '?') . "  " . ($c['name'] ?? '?') . "\n";
    }
});

// ── 5. Plan de cuentas ────────────────────────────────────────────────────
step('Plan de cuentas (GET /api/Accounting/GetAccountPlan)', function () use ($df) {
    $res = $df->accounting()->getAccountPlan();
    $items = $res['items'] ?? [];
    echo "  Cuentas raíz: " . count($items) . "\n";
    foreach (array_slice($items, 0, 5) as $a) {
        echo "    · {$a['code']} - {$a['description']}\n";
    }
});

// ── 6. Ventas últimos 365 días ────────────────────────────────────────────
step('Ventas últimos 365 días (GET /api/Sale/GetSalebyDate)', function () use ($df) {
    $res = $df->sale()->getSalebyDate(
        initialDate: date('Y-m-d', strtotime('-365 days')),
        endingDate:  date('Y-m-d'),
        itemsPerPage: 5,
        pageNumber: 1,
    );
    echo "  Total documentos: " . ($res['totalItems'] ?? 0) . "\n";
    echo "  En página:        " . count($res['saleList'] ?? []) . "\n";
    foreach (array_slice($res['saleList'] ?? [], 0, 3) as $d) {
        echo "    · " . ($d['documentType'] ?? '?') . " #" . ($d['firstFolio'] ?? '?') . "  $" . number_format((float) ($d['total'] ?? 0), 0, ',', '.') . "\n";
    }
});

// ── 7. Tipos de documento ─────────────────────────────────────────────────
step('Tipos de documento (GET /api/Sale/GetDocumentInfo)', function () use ($df) {
    $res = $df->sale()->getDocumentInfo(itemsPerPage: 5, pageNumber: 1);
    echo "  Total tipos: " . ($res['totalItems'] ?? 0) . "\n";
    foreach (array_slice($res['documentList'] ?? [], 0, 3) as $d) {
        echo "    · [{$d['code']}] {$d['name']}\n";
    }
});

// ── 8. Productos ──────────────────────────────────────────────────────────
step('Productos activos (GET /api/Sale/Getproducts)', function () use ($df) {
    $res = $df->sale()->getproducts(status: 1, itemsPerPage: 5, pageNumber: 1);
    echo "  Total productos: " . ($res['totalItems'] ?? 0) . "\n";
    foreach (array_slice($res['productList'] ?? [], 0, 3) as $p) {
        echo "    · {$p['code']} - " . ($p['name'] ?? '?') . "  precio=$" . number_format((float) ($p['sellPrice'] ?? 0), 0, ',', '.') . "\n";
    }
});

// ── 9. Vendedores, bodegas, locales ───────────────────────────────────────
step('Vendedores (GET /api/Sale/GetSellers)', function () use ($df) {
    $res = $df->sale()->getSellers(itemsPerPage: 10, pageNumber: 1);
    echo "  Total: " . ($res['totalItems'] ?? 0) . "\n";
    foreach ($res['sellerList'] ?? [] as $s) {
        echo "    · {$s['code']}  " . ($s['name'] ?? '?') . "\n";
    }
});

step('Bodegas (GET /api/Sale/GetStorages)', function () use ($df) {
    $res = $df->sale()->getStorages(itemsPerPage: 10, pageNumber: 1);
    echo "  Total: " . ($res['totalItems'] ?? 0) . "\n";
    foreach ($res['storageList'] ?? [] as $s) {
        echo "    · {$s['code']}  {$s['description']}\n";
    }
});

step('Locales (GET /api/Sale/GetShops)', function () use ($df) {
    $res = $df->sale()->getShops(itemsPerPage: 10, pageNumber: 1);
    echo "  Total: " . ($res['totalItems'] ?? 0) . "\n";
    foreach ($res['shopList'] ?? [] as $s) {
        echo "    · {$s['code']}  {$s['description']}\n";
    }
});

// ── 10. Usuarios ──────────────────────────────────────────────────────────
step('Usuarios de la empresa (GET /api/User/List)', function () use ($df) {
    $res = $df->user()->list(ItemsPerPage: 5, Page: 1);
    echo "  Total usuarios: " . ($res['totalItems'] ?? 0) . "\n";
    foreach (array_slice($res['data'] ?? [], 0, 3) as $u) {
        echo "    · userId={$u['userId']}  " . ($u['name'] ?? '?') . "\n";
    }
});

echo "\n" . str_repeat('─', 60) . "\n";
echo "Prueba funcional completada.\n";
