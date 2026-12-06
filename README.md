# 🚚 Boilerplate Suppliers (`julio101290/boilerplateSuppliers`)

![Boilerplate Suppliers Cover](https://i.ibb.co/zWXZJ27c/20261205-203534-portada-TUTORIAL-PROVEEDORES-COMPRAS-CI4-16x9.jpg)

[![PHP Version](https://img.shields.io/badge/PHP-%5E8.1-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7%2B-EF4223?logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![Database](https://img.shields.io/badge/DB-MySQL%20%7C%20MariaDB%20%7C%20PostgreSQL%20%7C%20SQLSRV-0284C7)](https://codeigniter.com/)
[![License](https://img.shields.io/badge/License-MIT-16A34A)](LICENSE)

Modular, open-source **Supplier Catalog** package for **CodeIgniter 4**, engineered as the foundation of a complete **Purchasing Module** (**Requisitions → Supplier Quotes → Purchase Orders → Warehouse Receipts & Payments**) inside the **JCPOS (`ci4jcposv2`)** ecosystem.

---

## 🎯 Purpose & Purchasing Roadmap

This package goes far beyond a basic CRUD table. It provides a 360-degree vendor master record designed to feed downstream procurement workflows automatically:

1. **Purchase Requisitions (Requests):** Internal material/service requests from warehouse, production, or job sites.
2. **Supplier Quotes (RFQs):** Side-by-side comparison of vendor offers, lead times, currencies, and ratings.
3. **Purchase Orders (PO):** Auto-populated commercial terms, credit days, credit limits, delivery terms, and purchasing emails.
4. **Warehouse Receipts & Payments:** Verified Mexican **CFDI 4.0** tax profiles, billing emails, and audited banking details (CLABE / Account / SWIFT).

---

## ✨ Key Features

- **4-Tab Capture Modal (`modal-xl`):**
  - **General & Contact:** Company, internal code, supplier type (`nacional`, `extranjero`, `materiales`, `servicios`, `mixto`), status (`activo`, `inactivo`, `bloqueado`), trade name, category, primary contact, phone, WhatsApp, separate **Purchasing** and **Billing/Payments** emails, website, and text-safe postal code (`VARCHAR(10)` preserving leading zeros).
  - **Commercial Terms:** Default currency (`MXN`, `USD`, `EUR`), credit days, credit limit, average delivery lead time (days), delivery terms, 1–5 star rating, and operational notes.
  - **Banking Details:** Bank name, beneficiary/holder, account number, 18-digit Mexican **CLABE**, and **SWIFT/BIC** for international transfers.
  - **MX Tax & Billing (CFDI 4.0):** Legal name, uppercase-normalized RFC/Tax ID, and official SAT 4.0 catalogs (`phpcfdi/sat-catalogos`) with modal-safe Select2 dropdowns.
- **Server-Side DataTables & Live Filters:** Real-time filtering by **Company**, **Status**, and **Supplier Type**, plus hidden searchable columns (`codigo`, `razonSocial`, `firstname`, `lastname`, `telefono`, `categoria`).
- **Granular Myth:Auth Permissions + Read-Only Mode:** Separate permissions for viewing, creating, updating, deleting, and inspecting audit logs—enforced in both UI and backend (`HTTP 403`). Users with view-only permission automatically see a locked read-only modal.
- **Human-Readable Field-by-Field Audit Log:** Integrates with `julio101290/boilerplatelog` (`LogModel`) using a deterministic 8-digit numeric module code. Displays a clean timeline modal with **Previous Value** (red strikethrough) vs. **New Value** (bold green).
- **Safe Soft Deletes:** Uses `deleted_at` without physical purging (`purgeDeleted` removed) to preserve referential integrity across historical purchasing documents.
- **Multi-Database Migrations:** Tested and compatible with **MySQL, MariaDB, PostgreSQL, and SQL Server**.
- **Automatic Sidebar Menu Registration:** Idempotent seeder automatically creates/locates the **Compras** parent menu and registers **Proveedores** underneath.

---

## 📋 Requirements

- PHP `^8.1` (compatible with PHP 8.2 / 8.3 / 8.4)
- CodeIgniter `^4.0` (tested on **4.7+**)
- `julio101290/boilerplate`
- `julio101290/boilerplatecompanies`
- `julio101290/boilerplatelog`
- `phpcfdi/sat-catalogos`
- `hermawan/codeigniter4-datatables`

---

## 🚀 Installation

### 1. Install via Composer

```bash
composer require julio101290/boilerplatesuppliers
```

To update an existing installation:

```bash
composer update julio101290/boilerplatesuppliers
```

### 2. Publish Migrations, Run Migrate & Seed Permissions/Menu

```bash
php spark boilerplatesuppliers:installsuppliers
```

This Spark command will:
1. Publish all migration files into `app/Database/Migrations/` (normalizing namespaces to `App\Database\Migrations`).
2. Run `php spark migrate` to create/upgrade the `proveedores` table.
3. Run the idempotent `BoilerplateSuppliers` seeder to create all 5 permissions, assign them to admin user `1` and `admin`/`super-admin` groups, and register **Compras → Proveedores** in the sidebar menu.

---

## 🔐 Granular Permissions (`Myth:Auth`)

| Permission | Scope | Behavior |
| :--- | :--- | :--- |
| `proveedores-permission` | View / Module Access | Shows menu under **Compras**, loads DataTable, enables **read-only detail modal** (`fa-eye`) |
| `proveedores-create` | Create Suppliers | Shows **Add Supplier** button and authorizes `POST admin/proveedores/save` (`idProveedor = 0`) |
| `proveedores-update` | Update Suppliers | Shows **Edit** button and authorizes `POST admin/proveedores/save` (`idProveedor > 0`) |
| `proveedores-delete` | Delete Suppliers | Shows **Delete** button and authorizes `DELETE admin/proveedores/{id}` (soft delete) |
| `proveedores-log` | View Audit History | Shows **History** button and authorizes `GET admin/proveedores/getLog/{id}` |

---

## 🛣️ Routes & AJAX Integration

All CRUD routes live under `/admin/proveedores` protected by `permission:proveedores-permission`:

| Method | Route | Description |
| :--- | :--- | :--- |
| `GET` | `admin/proveedores` | Main view & Server-Side DataTables JSON endpoint |
| `POST` | `admin/proveedores/getProveedores` | Fetch single supplier record by `idProveedor` |
| `POST` | `admin/proveedores/save` | Create or update supplier (with diff audit logging) |
| `DELETE` | `admin/proveedores/(:num)` | Soft-delete supplier |
| `GET` | `admin/proveedores/getLog/(:num)` | Retrieve formatted modification history |
| `POST` | `admin/proveedores/getProveedoresAjax` | Select2 search endpoint for purchasing modules (`filter: login`) |

### Example `getProveedoresAjax` Response

By default, `getProveedoresAjax` returns only `activo` suppliers (pass `incluirInactivos = 1` for historical reports) along with commercial and CFDI 4.0 defaults:

```json
{
  "id": "15",
  "text": "[PROV-2035] Aceros y Materiales del Norte 2035 (AMN901012AB1)",
  "codigo": "PROV-2035",
  "nombreComercial": "Aceros y Materiales del Norte 2035",
  "razonSocial": "ACEROS Y MATERIALES DEL NORTE 2035 SA DE CV",
  "taxID": "AMN901012AB1",
  "email": "cotizaciones.2035@acerosnorte.mx",
  "monedaDefault": "MXN",
  "diasCredito": "45",
  "limiteCredito": "350000.00",
  "tiempoEntregaDias": "2",
  "condicionesEntrega": "LAB Obra / Almacén Central",
  "formaPago": "03",
  "metodoPago": "PPD",
  "usoCFDI": "G03",
  "regimenFiscal": "601"
}
```

---

## 🕵️ Audit Log Module Code

To integrate cleanly with `boilerplateLog` (`log.module VARCHAR(8)` and `log.idMovModule INT`) without requiring an extra modules catalog table, `ProveedoresController` generates a deterministic 8-digit numeric code from the repository name:

```php
public const MODULE_REPO = 'julio101290/boilerplateSuppliers';

private function getModuleCode(): string
{
    $hashInt = hexdec(substr(sha1(self::MODULE_REPO), 0, 7));
    return str_pad((string) ($hashInt % 100000000), 8, '0', STR_PAD_LEFT);
}
```

---

## 📸 Screenshots

| Main Dashboard & Live Filters | 4-Tab Capture Modal (General) |
| :---: | :---: |
| ![Main Dashboard](https://i.ibb.co/HLcCrHD6/20261205-203534-02-men-compras-y-panel-principal-de-proveedores.png) | ![General Tab](https://i.ibb.co/RGSdTSrZ/20261205-203534-03-alta-de-proveedor-pesta-a-1-generales-contact.png) |

| Commercial Terms | Banking Details (CLABE & SWIFT) |
| :---: | :---: |
| ![Commercial Terms](https://i.ibb.co/60hCfT8Q/20261205-203534-04-pesta-a-2-condiciones-comerciales-para-cotiza.png) | ![Banking Details](https://i.ibb.co/GQHrTcpq/20261205-203534-05-pesta-a-3-datos-bancarios-para-programaci-n-d.png) |

| CFDI 4.0 Tax Settings | Field-by-Field Audit Log Viewer |
| :---: | :---: |
| ![CFDI 4.0](https://i.ibb.co/bgnSw3HC/20261205-203534-06-pesta-a-4-facturaci-n-electr-nica-mx-cfdi-4-0.png) | ![Audit Log](https://i.ibb.co/zhHRkp1M/20261205-203534-10-visor-de-historial-de-modificaciones-auditor.png) |

---

## 🌐 Author & Official Links

Developed by **Julio Cesar Leyva Rodriguez (Cesar Systems)**.

- 🌍 **Website & Tech Blog:** [https://cesarsystems.com.mx/](https://cesarsystems.com.mx/)
- 💻 **GitHub:** [https://github.com/julio101290](https://github.com/julio101290)
- ✈️ **Telegram Community:** [https://t.me/CesarSystems](https://t.me/CesarSystems)
- 📺 **YouTube:** [@cesarsystems](https://www.youtube.com/@cesarsystems) & [@rasec555](https://www.youtube.com/@rasec555)
- ❤️ **Support on Patreon:** [https://patreon.com/cesarsystems](https://patreon.com/cesarsystems)

---

## 📄 License

This project is open-source software licensed under the **MIT License**.