# MaximosojoToolsBundle — Librería Fundacional de Servicios y Utilidades para Symfony

Bundle transversal de infraestructura y utilidades genéricas para **Symfony 6.4+ (`PHP >= 8.1`)**, completamente agnóstico al dominio de negocio. Proporciona clases base para managers, paginación, generación de enlaces, envío de correos, exportación de documentos, bitácoras de historial y series estadísticas.

---

## 1. Componentes Principales

| Componente | Descripción |
| :--- | :--- |
| **Servicios Base (`BaseService`)** | Abstracción común para managers de aplicación, inyección de contenedor, eventos (`GenericEvent`) y traducciones. |
| **Paginador (`Paginator`)** | Paginación estandarizada sobre consultas Doctrine ORM / QueryBuilder con serialización JSON y HTML. |
| **Gestor de Datos y Documentos (`ObjectDataManager`)** | Orquestación de exportación e importación de archivos PDF (`TCPDF`) y hojas de cálculo (`PhpSpreadsheet`). |
| **Historial y Estadísticas (`HistoryManager` / `StatisticManager`)** | Registro de trazabilidad de cambios y acumuladores estadísticos mensuales/anuales. |
| **Mailer y Notificaciones (`Mailer`)** | Envoltura de envío de correos con plantillas Twig y variables dinámicas. |
| **Prefijos de Tablas (`TablePrefixSubscriber`)** | Suscriptor Doctrine para aplicar prefijos dinámicos a esquemas SQL. |

---

## 2. Instalación

```bash
composer require maximosojo/tools-bundle
```

---

## 3. Documentación Detallada de Componentes

1. [Guía de Instalación](Resources/doc/install.md)
2. [Componente Paginador](Resources/doc/paginator.md)
3. [Prefijo de Tablas en Base de Datos](Resources/doc/table_prefix.md)
4. [Generador de Enlaces (`LinkGenerator`)](Resources/doc/link_generator.md)
5. [Componente Mailer](Resources/doc/mailer.md)

---

## 4. Licencia

Este paquete se distribuye bajo la licencia **MIT**. Consulta el archivo [LICENSE](LICENSE) para más detalles.
