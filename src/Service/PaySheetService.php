<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

/**
 * Servicio PaySheet: 5 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class PaySheetService extends AbstractService
{
    /**
     * Obtiene la información de contrato de los empleados.
     *
     * @param string $IDficha  ID de ficha
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $Month  Mes
     * @param string|null $Year  Año
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getemployeesPeriods(string $IDficha, int $itemsPerPage, int $pageNumber, ?string $Month = null, ?string $Year = null): array
    {
        $query = $this->filterParams([
            'IDficha' => $IDficha,
            'Month' => $Month,
            'Year' => $Year,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PaySheet/GetemployeesPeriods', $query);
    }

    /**
     * Obtiene la información de PDF de un empleado
     *
     * @param string $IDficha  ID de ficha
     * @param string|null $Month  Mes
     * @param string|null $Year  Año
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getEmployeeInfoPDF(string $IDficha, ?string $Month = null, ?string $Year = null): array
    {
        $query = $this->filterParams([
            'IDficha' => $IDficha,
            'Month' => $Month,
            'Year' => $Year,
        ]);
        return $this->call('GET', '/api/PaySheet/GetEmployeeInfoPDF', $query);
    }

    /**
     * Obtiene el pdf de una liquidación de sueldo (legacy)
     *
     * @param string $IDficha  ID de ficha
     * @param string $Month  Mes
     * @param string $Year  Año
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getLiquidacionPDF(string $IDficha, string $Month, string $Year): array
    {
        $query = $this->filterParams([
            'IDficha' => $IDficha,
            'Month' => $Month,
            'Year' => $Year,
        ]);
        return $this->call('GET', '/api/PaySheet/GetLiquidacionPDF', $query);
    }

    /**
     * Obtiene la información de los empleados asociados a la empresa.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $legalCode  Código legal
     * @param string|null $idFicha  IDficha
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getEmployees(mixed $status, int $itemsPerPage, int $pageNumber, ?string $legalCode = null, ?string $idFicha = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
            'idFicha' => $idFicha,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PaySheet/GetEmployees', $query);
    }

    /**
     * Obtiene el pdf de los contratos de un empleado
     *
     * @param string $IDficha  ID de ficha
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getBase64Contracts(string $IDficha, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'IDficha' => $IDficha,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PaySheet/GetBase64Contracts', $query);
    }
}
