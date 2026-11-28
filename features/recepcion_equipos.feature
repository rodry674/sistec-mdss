Feature: Registro de recepción de equipos con validación de dominio (PBI-01)
  Como personal de recepción OTSI
  Quiero registrar una ficha de recepción validando DNI y Código Patrimonial
  Para formalizar el ingreso del equipo en estado Recepcionado

  Scenario: Registrar ficha de recepción válida con normalización de código patrimonial
    Given que el servicio de recepción de incidentes está disponible
    When registro la recepción con DNI "71234567" y código patrimonial "pat-2026-001"
    Then el ticket se registra en estado "Recepcionado" con el código normalizado "PAT-2026-001"

  Scenario: Rechazar recepción cuando el DNI no tiene 8 dígitos
    Given que el servicio de recepción de incidentes está disponible
    When intento registrar la recepción con DNI "123" y código patrimonial "PAT-2026-001"
    Then el sistema rechaza la operación con un error de validación

  Scenario: Rechazar recepción cuando el código patrimonial tiene formato inválido
    Given que el servicio de recepción de incidentes está disponible
    When intento registrar la recepción con DNI "71234567" y código patrimonial "PAT#2026"
    Then el sistema rechaza la operación con un error de validación