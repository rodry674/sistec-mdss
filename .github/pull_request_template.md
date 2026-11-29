## Definición de Terminado (DoD) - SICTEC-MDSS

- [ ] Criterios de aceptación escritos en Gherkin (Dado… Cuando… Entonces…) en el Issue del PBI.
- [ ] Si es flujo crítico (★): escenarios ATDD automatizados (	ests/Feature/RecepcionEquiposAtddTest.php) y en verde.
- [ ] Ciclo TDD visible en el historial: commits 	est: (RED) → eat: (GREEN) → efactor:.
- [ ] Linter y formateador sin errores (endor/bin/pint --test).
- [ ] Cobertura ≥ 70 % (php artisan test --coverage --min=70) en dominio, casos de uso e infraestructura/ORM.
- [ ] Pull Request a main con al menos 1 revisión aprobada y CI en verde.
- [ ] Interfaz coincide con el wireframe aprobado (si aplica).
- [ ] README.md o documentación actualizada.
- [ ] Validado por el Product Owner.
