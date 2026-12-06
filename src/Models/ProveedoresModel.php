<?php

namespace julio101290\boilerplatesuppliers\Models;

use CodeIgniter\Model;

class ProveedoresModel extends Model {

    protected $table = 'proveedores';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'id',
        'idEmpresa',
        'codigo',
        'nombreComercial',
        'firstname',
        'lastname',
        'tipoProveedor',
        'categoria',
        'taxID',
        'email',
        'emailPagos',
        'telefono',
        'whatsapp',
        'sitioWeb',
        'direction',
        'ciudad',
        'estado',
        'pais',
        'codigoPostal',
        'birthdate',
        'estatus',
        'monedaDefault',
        'diasCredito',
        'limiteCredito',
        'tiempoEntregaDias',
        'condicionesEntrega',
        'calificacion',
        'banco',
        'numeroCuenta',
        'clabe',
        'swift',
        'beneficiario',
        'metodoPago',
        'formaPago',
        'regimenFiscal',
        'razonSocial',
        'usoCFDI',
        'notas',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    protected $validationRules = [
        'idEmpresa' => 'required|integer',
        'codigo' => 'permit_empty|string|max_length[32]',
        'nombreComercial' => 'permit_empty|string|max_length[255]',
        'firstname' => 'permit_empty|string|max_length[128]',
        'lastname' => 'permit_empty|string|max_length[128]',
        'tipoProveedor' => 'permit_empty|in_list[nacional,extranjero,servicios,materiales,mixto]',
        'categoria' => 'permit_empty|string|max_length[128]',
        'razonSocial' => 'permit_empty|string|max_length[512]',
        'taxID' => 'permit_empty|string|max_length[64]',
        'email' => 'permit_empty|valid_email|max_length[128]',
        'emailPagos' => 'permit_empty|valid_email|max_length[128]',
        'telefono' => 'permit_empty|string|max_length[32]',
        'whatsapp' => 'permit_empty|string|max_length[32]',
        'sitioWeb' => 'permit_empty|string|max_length[255]',
        'direction' => 'permit_empty|string|max_length[1024]',
        'ciudad' => 'permit_empty|string|max_length[128]',
        'estado' => 'permit_empty|string|max_length[128]',
        'pais' => 'permit_empty|string|max_length[64]',
        'codigoPostal' => 'permit_empty|string|max_length[10]',
        'birthdate' => 'permit_empty|valid_date[Y-m-d H:i:s]',
        'estatus' => 'permit_empty|in_list[activo,inactivo,bloqueado]',
        'monedaDefault' => 'permit_empty|string|max_length[8]',
        'diasCredito' => 'permit_empty|integer|greater_than_equal_to[0]',
        'limiteCredito' => 'permit_empty|decimal',
        'tiempoEntregaDias' => 'permit_empty|integer|greater_than_equal_to[0]',
        'condicionesEntrega' => 'permit_empty|string|max_length[128]',
        'calificacion' => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'banco' => 'permit_empty|string|max_length[128]',
        'numeroCuenta' => 'permit_empty|string|max_length[64]',
        'clabe' => 'permit_empty|string|max_length[32]',
        'swift' => 'permit_empty|string|max_length[32]',
        'beneficiario' => 'permit_empty|string|max_length[255]',
        'formaPago' => 'permit_empty|string|max_length[16]',
        'metodoPago' => 'permit_empty|string|max_length[16]',
        'usoCFDI' => 'permit_empty|string|max_length[16]',
        'regimenFiscal' => 'permit_empty|string|max_length[128]',
        'notas' => 'permit_empty|string',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;

    /**
     * Obtener Proveedores por empresas autorizadas
     */
    public function mdlGetProveedores(array $empresas, bool $soloActivos = false) {
        $builder = $this->db->table('proveedores a')
                ->select('
                a.id,
                a.idEmpresa,
                b.nombre AS nombreEmpresa,
                a.codigo,
                a.nombreComercial,
                a.firstname,
                a.lastname,
                a.tipoProveedor,
                a.categoria,
                a.taxID,
                a.razonSocial,
                a.email,
                a.emailPagos,
                a.telefono,
                a.whatsapp,
                a.sitioWeb,
                a.direction,
                a.ciudad,
                a.estado,
                a.pais,
                a.codigoPostal,
                a.birthdate,
                a.estatus,
                a.monedaDefault,
                a.diasCredito,
                a.limiteCredito,
                a.tiempoEntregaDias,
                a.condicionesEntrega,
                a.calificacion,
                a.banco,
                a.numeroCuenta,
                a.clabe,
                a.swift,
                a.beneficiario,
                a.metodoPago,
                a.formaPago,
                a.usoCFDI,
                a.regimenFiscal,
                a.notas,
                a.created_at,
                a.updated_at,
                a.deleted_at
            ')
                ->join('empresas b', 'a.idEmpresa = b.id')
                ->whereIn('a.idEmpresa', $empresas)
                ->where('a.deleted_at', null);

        if ($soloActivos) {
            $builder->where('a.estatus', 'activo');
        }

        return $builder;
    }

    /**
     * Mapa de nombres legibles por campo para generar el log de auditoría
     */
    public static function getFieldLabels(): array {
        return [
            'idEmpresa' => 'Empresa',
            'codigo' => 'Código',
            'nombreComercial' => 'Nombre Comercial',
            'firstname' => 'Nombre Contacto',
            'lastname' => 'Apellido Contacto',
            'tipoProveedor' => 'Tipo de Proveedor',
            'categoria' => 'Categoría / Giro',
            'razonSocial' => 'Razón Social',
            'taxID' => 'RFC / Tax ID',
            'email' => 'Correo Compras',
            'emailPagos' => 'Correo Pagos',
            'telefono' => 'Teléfono',
            'whatsapp' => 'WhatsApp / Celular',
            'sitioWeb' => 'Sitio Web',
            'direction' => 'Dirección',
            'ciudad' => 'Ciudad',
            'estado' => 'Estado',
            'pais' => 'País',
            'codigoPostal' => 'Código Postal',
            'estatus' => 'Estatus',
            'monedaDefault' => 'Moneda',
            'diasCredito' => 'Días de Crédito',
            'limiteCredito' => 'Límite de Crédito',
            'tiempoEntregaDias' => 'Tiempo de Entrega (días)',
            'condicionesEntrega' => 'Condiciones de Entrega',
            'calificacion' => 'Calificación',
            'banco' => 'Banco',
            'numeroCuenta' => 'Número de Cuenta',
            'clabe' => 'CLABE',
            'swift' => 'Código SWIFT',
            'beneficiario' => 'Beneficiario',
            'formaPago' => 'Forma de Pago',
            'metodoPago' => 'Método de Pago',
            'usoCFDI' => 'Uso CFDI',
            'regimenFiscal' => 'Régimen Fiscal',
            'notas' => 'Notas',
        ];
    }
}
