<?php

namespace julio101290\boilerplatesuppliers\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use julio101290\boilerplatecompanies\Models\EmpresasModel;
use julio101290\boilerplatelog\Models\LogModel;
use julio101290\boilerplatesuppliers\Models\ProveedoresModel;

class ProveedoresController extends BaseController {

    use ResponseTrait;

    /**
     * Identificador base del repositorio para calcular el código numérico del módulo (VARCHAR 8)
     */
    public const MODULE_REPO = 'julio101290/boilerplateSuppliers';

    protected $log;
    protected $proveedores;
    protected $empresa;

    public function __construct() {
        $this->proveedores = new ProveedoresModel();
        $this->log = new LogModel();
        $this->empresa = new EmpresasModel();
        helper('menu');
        helper('utilerias');
    }

    /**
     * Genera un código numérico determinista de 8 dígitos a partir del nombre del repositorio.
     * Evita colisiones y garantiza compatibilidad con VARCHAR(8) en cualquier arquitectura PHP.
     */
    private function getModuleCode(): string {
        $hashInt = hexdec(substr(sha1(self::MODULE_REPO), 0, 7));
        return str_pad((string) ($hashInt % 100000000), 8, '0', STR_PAD_LEFT);
    }

    /**
     * Obtiene los IDs de empresas permitidas para el usuario autenticado.
     */
    private function getEmpresasUsuario(): array {
        helper('auth');
        $idUser = user()->id;
        $empresas = $this->empresa->mdlEmpresasPorUsuario($idUser);

        return [
            'lista' => $empresas,
            'ids' => count($empresas) === 0 ? [0] : array_column($empresas, 'id'),
        ];
    }

    public function index() {
        $empresasInfo = $this->getEmpresasUsuario();
        $empresasID = $empresasInfo['ids'];

        if ($this->request->isAJAX()) {
            $datos = $this->proveedores->mdlGetProveedores($empresasID);

            // Filtros opcionales enviados desde la vista (Fase 3)
            $filtroEmpresa = $this->request->getGet('filtroEmpresa');
            $filtroEstatus = $this->request->getGet('filtroEstatus');
            $filtroTipo = $this->request->getGet('filtroTipo');

            if (!empty($filtroEmpresa) && $filtroEmpresa !== '0') {
                $datos->where('a.idEmpresa', (int) $filtroEmpresa);
            }
            if (!empty($filtroEstatus) && $filtroEstatus !== 'todos') {
                $datos->where('a.estatus', $filtroEstatus);
            }
            if (!empty($filtroTipo) && $filtroTipo !== 'todos') {
                $datos->where('a.tipoProveedor', $filtroTipo);
            }

            return \Hermawan\DataTables\DataTable::of($datos)->toJson(true);
        }

        $fechaActual = fechaMySQLADateTimeHTML5(fechaHoraActual());

        $titulos['empresas'] = $empresasInfo['lista'];
        $titulos['title'] = lang('proveedores.title');
        $titulos['subtitle'] = lang('proveedores.subtitle');
        $titulos['fecha'] = $fechaActual;
        $titulos['formaPago'] = $this->catalogosSAT->formasDePago40()->searchByField('texto', '%%', 99999);
        $titulos['usoCFDI'] = $this->catalogosSAT->usosCfdi40()->searchByField('texto', '%%', 99999);
        $titulos['metodoPago'] = $this->catalogosSAT->metodosDePago40()->searchByField('texto', '%%', 99999);
        $titulos['regimenFiscal'] = $this->catalogosSAT->regimenesFiscales40()->searchByField('texto', '%%', 99999);
        $titulos['permisos'] = $this->getPermisosUsuario();

        return view('julio101290\boilerplatesuppliers\Views\proveedores', $titulos);
    }

    /**
     * Obtener un proveedor por ID
     */
    public function getProveedores() {
        $idProveedor = (int) $this->request->getPost('idProveedor');
        $empresasID = $this->getEmpresasUsuario()['ids'];
        $datosProveedor = $this->proveedores
                ->whereIn('idEmpresa', $empresasID)
                ->find($idProveedor);

        if (!$datosProveedor) {
            return $this->response->setStatusCode(404)->setJSON([
                        'error' => lang('proveedores.msg.msg_get_fail'),
            ]);
        }

        return $this->response->setJSON($datosProveedor);
    }

    /**
     * Búsqueda Select2 para Requisiciones, Cotizaciones y Órdenes de Compra
     */
    public function getProveedoresAjax() {
        $postData = $this->request->getPost();
        $response = [
            'token' => csrf_hash(),
        ];

        $idEmpresa = (int) ($postData['idEmpresa'] ?? 0);
        $incluirInactivos = !empty($postData['incluirInactivos']);
        $searchTerm = trim((string) ($postData['searchTerm'] ?? ''));

        $builder = $this->proveedores
                ->select('
                id, codigo, nombreComercial, razonSocial, firstname, lastname, taxID,
                estatus, monedaDefault, diasCredito, limiteCredito, tiempoEntregaDias,
                condicionesEntrega, formaPago, metodoPago, usoCFDI, regimenFiscal, email
            ')
                ->where('deleted_at', null)
                ->where('idEmpresa', $idEmpresa);

        if (!$incluirInactivos) {
            $builder->where('estatus', 'activo');
        }

        if ($searchTerm !== '') {
            $builder->groupStart()
                    ->like('codigo', $searchTerm)
                    ->orLike('nombreComercial', $searchTerm)
                    ->orLike('razonSocial', $searchTerm)
                    ->orLike('firstname', $searchTerm)
                    ->orLike('lastname', $searchTerm)
                    ->orLike('taxID', $searchTerm);

            // Compatible con PostgreSQL (evita LIKE sobre columna INTEGER)
            if (is_numeric($searchTerm)) {
                $builder->orWhere('id', (int) $searchTerm);
            }

            $builder->groupEnd();
        }

        $listProveedores = $builder
                ->orderBy('nombreComercial', 'ASC')
                ->orderBy('razonSocial', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll(20);

        $data = [];
        $data[] = [
            'id' => '0',
            'text' => '0 - Seleccione Proveedor',
        ];

        foreach ($listProveedores as $prov) {
            $nombreVisible = $prov['nombreComercial'] ?: ($prov['razonSocial'] ?: trim(($prov['firstname'] ?? '') . ' ' . ($prov['lastname'] ?? '')));

            $prefijo = !empty($prov['codigo']) ? '[' . $prov['codigo'] . '] ' : ($prov['id'] . ' - ');
            $rfcTag = !empty($prov['taxID']) ? ' (' . $prov['taxID'] . ')' : '';

            $data[] = [
                'id' => $prov['id'],
                'text' => $prefijo . $nombreVisible . $rfcTag,
                'codigo' => $prov['codigo'],
                'nombreComercial' => $prov['nombreComercial'],
                'razonSocial' => $prov['razonSocial'],
                'taxID' => $prov['taxID'],
                'email' => $prov['email'],
                'monedaDefault' => $prov['monedaDefault'],
                'diasCredito' => $prov['diasCredito'],
                'limiteCredito' => $prov['limiteCredito'],
                'tiempoEntregaDias' => $prov['tiempoEntregaDias'],
                'condicionesEntrega' => $prov['condicionesEntrega'],
                'formaPago' => $prov['formaPago'],
                'metodoPago' => $prov['metodoPago'],
                'usoCFDI' => $prov['usoCFDI'],
                'regimenFiscal' => $prov['regimenFiscal'],
            ];
        }

        $response['data'] = $data;

        return $this->response->setJSON($response);
    }

    /**
     * Guardar o actualizar proveedor con registro de auditoría legible
     */
    public function save() {
        helper('auth');
        $userName = user()->username;
        $rawPost = $this->request->getPost();
        $idProveedor = (int) ($rawPost['idProveedor'] ?? 0);

        $datos = $this->normalizeInput($rawPost);

        if ($idProveedor === 0 && !has_permission('proveedores-create')) {
            return $this->response->setStatusCode(403)->setBody('No tienes permiso para crear proveedores.');
        }

        if ($idProveedor > 0 && !has_permission('proveedores-update')) {
            return $this->response->setStatusCode(403)->setBody('No tienes permiso para actualizar proveedores.');
        }

        if ($idProveedor === 0) {
            try {
                if ($this->proveedores->save($datos) === false) {
                    return implode(' ', $this->proveedores->errors());
                }

                $newId = (int) $this->proveedores->getInsertID();
                $cambios = $this->buildCreateChanges($datos);

                $this->saveAuditLog($newId, $userName, 'CREAR', 'Proveedor creado', $cambios);

                return 'Guardado Correctamente';
            } catch (\Throwable $ex) {
                return 'Error al guardar: ' . $ex->getMessage();
            }
        }

        // Actualización
        $datosAnteriores = $this->proveedores->find($idProveedor);
        if (!$datosAnteriores) {
            return lang('proveedores.msg.msg_get_fail');
        }

        try {
            if ($this->proveedores->update($idProveedor, $datos) === false) {
                return implode(' ', $this->proveedores->errors());
            }

            $cambios = $this->buildDiffChanges($datosAnteriores, $datos);
            $totalCambios = count($cambios);
            $resumen = $totalCambios > 0 ? "Proveedor actualizado ({$totalCambios} " . ($totalCambios === 1 ? 'cambio' : 'cambios') . ')' : 'Guardado sin cambios en los campos';

            $this->saveAuditLog($idProveedor, $userName, 'ACTUALIZAR', $resumen, $cambios);

            return 'Actualizado Correctamente';
        } catch (\Throwable $ex) {
            return 'Error al actualizar: ' . $ex->getMessage();
        }
    }

    /**
     * Eliminación lógica (soft delete) para preservar integridad con requisiciones, cotizaciones y OC
     */
    public function delete($id) {
        helper('auth');
        $userName = user()->username;
        $infoProveedor = $this->proveedores->find($id);

        if (!has_permission('proveedores-delete')) {
            return $this->failForbidden('No tienes permiso para eliminar proveedores.');
        }

        if (!$infoProveedor) {
            return $this->failNotFound(lang('proveedores.msg.msg_get_fail'));
        }

        if (!$found = $this->proveedores->delete($id)) {
            return $this->failNotFound(lang('proveedores.msg.msg_get_fail'));
        }

        $cambios = $this->buildDeleteChanges($infoProveedor);
        $this->saveAuditLog((int) $id, $userName, 'ELIMINAR', 'Proveedor eliminado', $cambios);

        return $this->respondDeleted($found, lang('proveedores.msg.msg_delete'));
    }

    /**
     * Devuelve el historial legible de modificaciones de un proveedor
     */
    public function getLog($idProveedor) {
        $idProveedor = (int) $idProveedor;
        $empresasID = $this->getEmpresasUsuario()['ids'];

        helper('auth');
        if (!has_permission('proveedores-log')) {
            return $this->response->setStatusCode(403)->setJSON([
                        'error' => 'No tienes permiso para consultar el historial de modificaciones.',
            ]);
        }

        $proveedor = $this->proveedores
                ->withDeleted()
                ->whereIn('idEmpresa', $empresasID)
                ->find($idProveedor);

        if (!$proveedor) {
            return $this->response->setStatusCode(404)->setJSON([
                        'error' => lang('proveedores.msg.msg_get_fail'),
            ]);
        }

        $registros = $this->log
                ->where('module', $this->getModuleCode())
                ->where('idMovModule', $idProveedor)
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll(100);

        $historial = [];
        foreach ($registros as $row) {
            $decoded = json_decode((string) $row['description'], true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['accion'])) {
                $historial[] = [
                    'id' => $row['id'],
                    'fecha' => $row['created_at'],
                    'usuario' => $row['user'],
                    'accion' => $decoded['accion'],
                    'resumen' => $decoded['resumen'] ?? '',
                    'cambios' => $decoded['cambios'] ?? [],
                ];
            } else {
                // Respaldo para registros heredados en texto plano
                $historial[] = [
                    'id' => $row['id'],
                    'fecha' => $row['created_at'],
                    'usuario' => $row['user'],
                    'accion' => 'EVENTO',
                    'resumen' => (string) $row['description'],
                    'cambios' => [],
                ];
            }
        }

        $nombreProveedor = $proveedor['nombreComercial'] ?: ($proveedor['razonSocial'] ?: trim(($proveedor['firstname'] ?? '') . ' ' . ($proveedor['lastname'] ?? '')));

        return $this->response->setJSON([
                    'proveedor' => [
                        'id' => $proveedor['id'],
                        'codigo' => $proveedor['codigo'] ?? '',
                        'nombre' => $nombreProveedor,
                    ],
                    'moduleCode' => $this->getModuleCode(),
                    'historial' => $historial,
        ]);
    }

    /**
     * Limpia y normaliza el POST antes de validar y guardar
     */
    private function normalizeInput(array $post): array {
        $strFields = [
            'codigo', 'nombreComercial', 'firstname', 'lastname', 'tipoProveedor',
            'categoria', 'razonSocial', 'taxID', 'email', 'emailPagos', 'telefono',
            'whatsapp', 'sitioWeb', 'direction', 'ciudad', 'estado', 'pais',
            'codigoPostal', 'estatus', 'monedaDefault', 'condicionesEntrega',
            'banco', 'numeroCuenta', 'clabe', 'swift', 'beneficiario',
            'formaPago', 'metodoPago', 'usoCFDI', 'regimenFiscal', 'notas',
        ];

        $data = [
            'idEmpresa' => (int) ($post['idEmpresa'] ?? 0),
            'diasCredito' => max(0, (int) ($post['diasCredito'] ?? 0)),
            'limiteCredito' => is_numeric($post['limiteCredito'] ?? null) ? number_format((float) $post['limiteCredito'], 2, '.', '') : '0.00',
            'tiempoEntregaDias' => max(0, (int) ($post['tiempoEntregaDias'] ?? 0)),
            'calificacion' => min(5, max(1, (int) ($post['calificacion'] ?? 5))),
        ];

        foreach ($strFields as $field) {
            if (array_key_exists($field, $post)) {
                $val = trim((string) $post[$field]);
                $data[$field] = $val;
            }
        }

        // Normalización específica
        if (!empty($data['taxID'])) {
            $data['taxID'] = mb_strtoupper($data['taxID'], 'UTF-8');
        }
        if (!empty($data['codigo'])) {
            $data['codigo'] = mb_strtoupper($data['codigo'], 'UTF-8');
        }
        if (empty($data['estatus'])) {
            $data['estatus'] = 'activo';
        }
        if (empty($data['monedaDefault'])) {
            $data['monedaDefault'] = 'MXN';
        }
        if (empty($data['tipoProveedor'])) {
            $data['tipoProveedor'] = 'nacional';
        }
        if (empty($data['pais'])) {
            $data['pais'] = 'México';
        }

        if (!empty($post['birthdate'])) {
            $data['birthdate'] = fechaMySQLDateTimeHTML5($post['birthdate']);
        } else {
            $data['birthdate'] = fechaHoraActual();
        }

        return $data;
    }

    /**
     * Guarda una entrada estructurada en LogModel
     */
    private function saveAuditLog(int $idProveedor, string $userName, string $accion, string $resumen, array $cambios): void {
        $payload = [
            'accion' => $accion,
            'resumen' => $resumen,
            'cambios' => $cambios,
        ];

        $this->log->save([
            'description' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'user' => $userName,
            'module' => $this->getModuleCode(),
            'idMovModule' => $idProveedor,
        ]);
    }

    /**
     * Lista campos iniciales no vacíos al crear
     */
    private function buildCreateChanges(array $datos): array {
        $labels = ProveedoresModel::getFieldLabels();
        $cambios = [];

        foreach ($labels as $field => $label) {
            if (!array_key_exists($field, $datos)) {
                continue;
            }
            $valor = $this->formatAuditValue($field, $datos[$field]);
            if ($valor === '' || $valor === '0') {
                continue;
            }
            $cambios[] = [
                'campo' => $field,
                'etiqueta' => $label,
                'antes' => null,
                'despues' => $valor,
            ];
        }

        return $cambios;
    }

    /**
     * Calcula únicamente las diferencias reales entre el registro anterior y el nuevo
     */
    private function buildDiffChanges(array $antes, array $despues): array {
        $labels = ProveedoresModel::getFieldLabels();
        $cambios = [];

        foreach ($labels as $field => $label) {
            if (!array_key_exists($field, $despues)) {
                continue;
            }

            $oldVal = $this->formatAuditValue($field, $antes[$field] ?? null);
            $newVal = $this->formatAuditValue($field, $despues[$field]);

            if ($oldVal !== $newVal) {
                $cambios[] = [
                    'campo' => $field,
                    'etiqueta' => $label,
                    'antes' => $oldVal === '' ? '(vacío)' : $oldVal,
                    'despues' => $newVal === '' ? '(vacío)' : $newVal,
                ];
            }
        }

        return $cambios;
    }

    /**
     * Snapshot resumido de los datos clave al eliminar
     */
    private function buildDeleteChanges(array $info): array {
        $camposClave = ['codigo', 'nombreComercial', 'razonSocial', 'taxID', 'email', 'estatus'];
        $labels = ProveedoresModel::getFieldLabels();
        $cambios = [];

        foreach ($camposClave as $field) {
            $val = $this->formatAuditValue($field, $info[$field] ?? null);
            if ($val !== '') {
                $cambios[] = [
                    'campo' => $field,
                    'etiqueta' => $labels[$field] ?? $field,
                    'antes' => $val,
                    'despues' => null,
                ];
            }
        }

        return $cambios;
    }

    /**
     * Normaliza valores para evitar falsos positivos en comparaciones (ej. 0 vs 0.00 o null vs '')
     */
    private function formatAuditValue(string $field, $value): string {
        if ($value === null) {
            return '';
        }

        if ($field === 'limiteCredito') {
            return number_format((float) $value, 2, '.', '');
        }

        if (in_array($field, ['idEmpresa', 'diasCredito', 'tiempoEntregaDias', 'calificacion'], true)) {
            return (string) ((int) $value);
        }

        $str = trim((string) $value);

        // En selects SAT el valor "0" representa sin selección
        if ($str === '0' && in_array($field, ['formaPago', 'metodoPago', 'usoCFDI', 'regimenFiscal'], true)) {
            return '';
        }

        return $str;
    }

    /**
     * Devuelve el mapa de permisos del usuario actual sobre el módulo de proveedores.
     */
    private function getPermisosUsuario(): array {
        helper('auth');

        return [
            'ver' => has_permission('proveedores-permission'),
            'crear' => has_permission('proveedores-create'),
            'actualizar' => has_permission('proveedores-update'),
            'borrar' => has_permission('proveedores-delete'),
            'log' => has_permission('proveedores-log'),
        ];
    }
}
