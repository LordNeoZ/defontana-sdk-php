<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Payment\PaymentCreateInput;

/**
 * Servicio Payment: 3 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class PaymentService extends AbstractService
{
    /**
     * Permite obtener un listado de pagos.
     *
     * @param string $From  Fecha de inicio para filtro (obligatoria).
     * @param string $To  Fecha de término para filtro (obligatoria).
     * @param int $ItemsPerPage  Cantidad de elementos por página (máximo 100, recomendado 10).
     * @param int $Page  Página a consultar (comienza en 0).
     * @param string|null $Filter  Filtro para buscar en glosa, correo, nombre o teléfono asociado al pago (opcional).
     * @param bool|null $Paid  Estado de pago: null = cualquiera, true = pagado, false = no pagado (opcional).
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(string $From, string $To, int $ItemsPerPage, int $Page, ?string $Filter = null, ?bool $Paid = null): array
    {
        $query = $this->filterParams([
            'From' => $From,
            'To' => $To,
            'Filter' => $Filter,
            'Paid' => $Paid,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Payment', $query);
    }

    /**
     * Inicia un proceso de pago.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Payment\PaymentCreateInput $body  Body JSON (Api.Defontana.Models.Payment.PaymentCreateInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function post(array|PaymentCreateInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Payment', $query, $body);
    }

    /**
     * Permite obtener el detalle de un pago.
     *
     * @param string $code  Código del pago
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function byCode(string $code): array
    {
        $query = [];
        return $this->call('GET', str_replace('{code}', (string) $code, '/api/Payment/{code}'), $query);
    }
}
