<?php

use App\Services\IncidenteService;
use App\Services\ValidadorCodigoPatrimonial;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;

require_once __DIR__.'/../../vendor/autoload.php';

class FeatureContext implements Context
{
    private IncidenteService $service;

    private ?array $resultado = null;

    private ?Throwable $excepcion = null;

    #[Given('que el servicio de recepción de incidentes está disponible')]
    public function queElServicioDeRecepcionDeIncidentesEstaDisponible(): void
    {
        $this->service = new IncidenteService(new ValidadorCodigoPatrimonial);
        $this->resultado = null;
        $this->excepcion = null;
    }

    #[When('registro la recepción con DNI :dni y código patrimonial :codigo')]
    #[When('intento registrar la recepción con DNI :dni y código patrimonial :codigo')]
    public function registroLaRecepcionConDniYCodigoPatrimonial(string $dni, string $codigo): void
    {
        try {
            $this->resultado = $this->service->registrarRecepcion([
                'dni' => $dni,
                'codigo_patrimonial' => $codigo,
                'descripcion' => 'Equipo ingresado por mesa de partes OTSI',
            ]);
        } catch (Throwable $e) {
            $this->excepcion = $e;
        }
    }

    #[Then('el ticket se registra en estado :estado con el código normalizado :codigoEsperado')]
    public function elTicketSeRegistraEnEstadoConElCodigoNormalizado(string $estado, string $codigoEsperado): void
    {
        if ($this->excepcion !== null) {
            throw new RuntimeException('No se esperaba excepción: '.$this->excepcion->getMessage());
        }

        if (($this->resultado['estado'] ?? null) !== $estado) {
            throw new RuntimeException("Estado esperado '{$estado}', obtenido '".($this->resultado['estado'] ?? 'null')."'");
        }

        if (($this->resultado['codigo_patrimonial'] ?? null) !== $codigoEsperado) {
            throw new RuntimeException("Código esperado '{$codigoEsperado}', obtenido '".($this->resultado['codigo_patrimonial'] ?? 'null')."'");
        }
    }

    #[Then('el sistema rechaza la operación con un error de validación')]
    public function elSistemaRechazaLaOperacionConUnErrorDeValidacion(): void
    {
        if (! $this->excepcion instanceof InvalidArgumentException) {
            throw new RuntimeException('Se esperaba InvalidArgumentException pero la operación no fue rechazada.');
        }
    }
}
