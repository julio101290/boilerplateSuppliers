<?= $this->include('julio101290\boilerplate\Views\load\select2') ?>
<?= $this->include('julio101290\boilerplate\Views\load\datatables') ?>
<?= $this->include('julio101290\boilerplate\Views\load\nestable') ?>
<!-- Extend from layout index -->
<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<!-- Section content -->
<?= $this->section('content') ?>

<?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/modalCaptureProveedores') ?>
<?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/modalLogProveedores') ?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-truck-loading mr-1"></i>
            <?= lang('proveedores.subtitle') ?>
        </h3>
        <div class="card-tools">
            <?php if (!empty($permisos['crear'])): ?>
                <button class="btn btn-primary btn-sm btnAddProveedores" data-toggle="modal" data-target="#modalAddProveedores">
                    <i class="fa fa-plus mr-1"></i>
                    <?= lang('proveedores.add') ?>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <!-- Barra de filtros -->
        <div class="row mb-3 align-items-end bg-light p-2 rounded border">
            <div class="col-md-4 col-sm-6 mb-2 mb-md-0">
                <label for="filtroEmpresa" class="small font-weight-bold mb-1"><?= lang('proveedores.fields.empresa') ?></label>
                <select id="filtroEmpresa" class="form-control form-control-sm">
                    <option value="0">Todas las empresas</option>
                    <?php foreach ($empresas as $emp): ?>
                        <option value="<?= esc($emp['id']) ?>"><?= esc($emp['id'] . ' - ' . $emp['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                <label for="filtroEstatus" class="small font-weight-bold mb-1"><?= lang('proveedores.fields.estatus') ?></label>
                <select id="filtroEstatus" class="form-control form-control-sm">
                    <option value="todos">Todos</option>
                    <option value="activo"><?= lang('proveedores.status.activo') ?></option>
                    <option value="inactivo"><?= lang('proveedores.status.inactivo') ?></option>
                    <option value="bloqueado"><?= lang('proveedores.status.bloqueado') ?></option>
                </select>
            </div>

            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                <label for="filtroTipo" class="small font-weight-bold mb-1"><?= lang('proveedores.fields.tipoProveedor') ?></label>
                <select id="filtroTipo" class="form-control form-control-sm">
                    <option value="todos">Todos</option>
                    <option value="nacional">Nacional</option>
                    <option value="extranjero">Extranjero</option>
                    <option value="materiales">Materiales</option>
                    <option value="servicios">Servicios</option>
                    <option value="mixto">Mixto</option>
                </select>
            </div>

            <div class="col-md-2 col-sm-6 text-right">
                <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-secondary btn-sm btn-block">
                    <i class="fas fa-eraser mr-1"></i> Limpiar
                </button>
            </div>
        </div>

        <!-- Tabla de proveedores -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="tableProveedores" class="table table-striped table-hover table-sm va-middle tableProveedores w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= lang('proveedores.fields.empresa') ?></th>
                                <th><?= lang('proveedores.fields.nombreComercial') ?> / <?= lang('proveedores.fields.razonSocial') ?></th>
                                <th><?= lang('proveedores.fields.taxID') ?></th>
                                <th>Contacto</th>
                                <th><?= lang('proveedores.tabs.commercial') ?></th>
                                <th><?= lang('proveedores.fields.estatus') ?></th>
                                <th><?= lang('proveedores.fields.codigo') ?></th>
                                <th><?= lang('proveedores.fields.razonSocial') ?></th>
                                <th><?= lang('proveedores.fields.firstname') ?></th>
                                <th><?= lang('proveedores.fields.lastname') ?></th>
                                <th><?= lang('proveedores.fields.telefono') ?></th>
                                <th><?= lang('proveedores.fields.categoria') ?></th>
                                <th class="text-right"><?= lang('proveedores.fields.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const PERMISOS_PROVEEDORES = <?= json_encode($permisos ?? [
        'ver'        => false,
        'crear'      => false,
        'actualizar' => false,
        'borrar'     => false,
        'log'        => false,
    ]) ?>;

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderStars(calificacion) {
        var score = parseInt(calificacion, 10) || 5;
        var html = '<span title="' + score + '/5">';
        for (var i = 1; i <= 5; i++) {
            html += i <= score
                ? '<i class="fas fa-star text-warning" style="font-size:0.75rem;"></i>'
                : '<i class="far fa-star text-muted" style="font-size:0.75rem;"></i>';
        }
        html += '</span>';
        return html;
    }

    var tableProveedores = $('#tableProveedores').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        order: [[0, 'desc']],
        ajax: {
            url: '<?= base_url('admin/proveedores') ?>',
            method: 'GET',
            dataType: 'json',
            data: function (d) {
                d.filtroEmpresa = $('#filtroEmpresa').val();
                d.filtroEstatus = $('#filtroEstatus').val();
                d.filtroTipo    = $('#filtroTipo').val();
            }
        },
        columnDefs: [
            {
                responsivePriority: 2,
                targets: [2]
            },
            {
                visible: false,
                searchable: true,
                targets: [7, 8, 9, 10, 11, 12]
            },
            {
                orderable: false,
                searchable: false,
                responsivePriority: 1,
                targets: [13]
            }
        ],
        columns: [
            { data: 'id', width: '45px' },
            {
                data: 'nombreEmpresa',
                render: function (data) {
                    return '<span class="small font-weight-bold">' + escapeHtml(data) + '</span>';
                }
            },
            {
                data: 'nombreComercial',
                render: function (data, type, row) {
                    var principal = row.nombreComercial || row.razonSocial || ((row.firstname || '') + ' ' + (row.lastname || '')).trim() || '(Sin nombre)';
                    var html = '';

                    if (row.codigo) {
                        html += '<span class="badge badge-dark mr-1">' + escapeHtml(row.codigo) + '</span>';
                    }
                    html += '<strong>' + escapeHtml(principal) + '</strong>';

                    if (row.razonSocial && row.razonSocial !== principal) {
                        html += '<div class="small text-muted">' + escapeHtml(row.razonSocial) + '</div>';
                    }
                    if (row.categoria) {
                        html += '<span class="badge badge-light border mt-1"><i class="fas fa-tag mr-1 text-secondary"></i>' + escapeHtml(row.categoria) + '</span>';
                    }
                    return html;
                }
            },
            {
                data: 'taxID',
                render: function (data, type, row) {
                    var html = data ? '<code>' + escapeHtml(data) + '</code>' : '<span class="text-muted small">—</span>';
                    if (row.tipoProveedor) {
                        html += '<div class="small text-muted text-capitalize">' + escapeHtml(row.tipoProveedor) + '</div>';
                    }
                    return html;
                }
            },
            {
                data: 'email',
                render: function (data, type, row) {
                    var lines = [];
                    var contacto = ((row.firstname || '') + ' ' + (row.lastname || '')).trim();
                    if (contacto) {
                        lines.push('<div class="small font-weight-bold"><i class="fas fa-user mr-1 text-muted"></i>' + escapeHtml(contacto) + '</div>');
                    }
                    if (row.telefono) {
                        lines.push('<div class="small"><i class="fas fa-phone mr-1 text-muted"></i>' + escapeHtml(row.telefono) + '</div>');
                    }
                    if (row.whatsapp) {
                        lines.push('<div class="small"><i class="fab fa-whatsapp mr-1 text-success"></i>' + escapeHtml(row.whatsapp) + '</div>');
                    }
                    if (row.email) {
                        lines.push('<div class="small text-truncate" style="max-width:210px;" title="' + escapeHtml(row.email) + '"><i class="fas fa-envelope mr-1 text-muted"></i>' + escapeHtml(row.email) + '</div>');
                    }
                    return lines.length ? lines.join('') : '<span class="text-muted small">—</span>';
                }
            },
            {
                data: 'monedaDefault',
                render: function (data, type, row) {
                    var moneda  = row.monedaDefault || 'MXN';
                    var credito = parseInt(row.diasCredito, 10) || 0;
                    var entrega = parseInt(row.tiempoEntregaDias, 10) || 0;

                    var html = '<div><span class="badge badge-info mr-1">' + escapeHtml(moneda) + '</span>';
                    html += credito > 0
                        ? '<span class="badge badge-light border">' + credito + ' días créd.</span>'
                        : '<span class="badge badge-light border">Contado</span>';
                    html += '</div>';

                    html += '<div class="small text-muted mt-1">';
                    if (entrega > 0) {
                        html += '<i class="fas fa-shipping-fast mr-1"></i>' + entrega + 'd entrega &middot; ';
                    }
                    html += renderStars(row.calificacion) + '</div>';
                    return html;
                }
            },
            {
                data: 'estatus',
                render: function (data) {
                    var est = (data || 'activo').toLowerCase();
                    if (est === 'activo') {
                        return '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i><?= lang('proveedores.status.activo') ?></span>';
                    }
                    if (est === 'bloqueado') {
                        return '<span class="badge badge-danger"><i class="fas fa-ban mr-1"></i><?= lang('proveedores.status.bloqueado') ?></span>';
                    }
                    return '<span class="badge badge-secondary"><i class="fas fa-pause-circle mr-1"></i><?= lang('proveedores.status.inactivo') ?></span>';
                }
            },
            { data: 'codigo' },
            { data: 'razonSocial' },
            { data: 'firstname' },
            { data: 'lastname' },
            { data: 'telefono' },
            { data: 'categoria' },
            {
                data: null,
                className: 'text-right py-1 align-middle',
                render: function (data) {
                    var btns = '<div class="btn-group btn-group-sm">';

                    if (PERMISOS_PROVEEDORES.actualizar) {
                        btns += `<button type="button" class="btn btn-warning btnEditProveedores" data-toggle="modal" data-target="#modalAddProveedores" idProveedor="${data.id}" title="<?= lang('proveedores.edit') ?>"><i class="fas fa-edit"></i></button>`;
                    } else if (PERMISOS_PROVEEDORES.ver) {
                        btns += `<button type="button" class="btn btn-secondary btnViewProveedores" data-toggle="modal" data-target="#modalAddProveedores" idProveedor="${data.id}" title="Ver detalle"><i class="fas fa-eye"></i></button>`;
                    }

                    if (PERMISOS_PROVEEDORES.log) {
                        btns += `<button type="button" class="btn btn-info btnLogProveedores" data-id="${data.id}" title="<?= lang('proveedores.log.title') ?>"><i class="fas fa-history"></i></button>`;
                    }

                    if (PERMISOS_PROVEEDORES.borrar) {
                        btns += `<button type="button" class="btn btn-danger btn-delete" data-id="${data.id}" title="Eliminar"><i class="fas fa-trash"></i></button>`;
                    }

                    btns += '</div>';
                    return btns;
                }
            }
        ]
    });

    // Filtros dinámicos
    $('#filtroEmpresa, #filtroEstatus, #filtroTipo').on('change', function () {
        tableProveedores.ajax.reload();
    });

    $('#btnLimpiarFiltros').on('click', function () {
        $('#filtroEmpresa').val('0');
        $('#filtroEstatus').val('todos');
        $('#filtroTipo').val('todos');
        tableProveedores.ajax.reload();
    });

    function setProveedoresFormReadOnly(readOnly) {
        $('#form-proveedores')
            .find('input, select, textarea')
            .not('#idProveedor')
            .prop('disabled', readOnly);

        if (readOnly) {
            $('#btnSaveProveedores').hide().prop('disabled', true);
        } else {
            $('#btnSaveProveedores').show().prop('disabled', false);
        }
    }

    function openProveedorModal(idProveedor, readOnly) {
        var datos = new FormData();
        datos.append('idProveedor', idProveedor);

        var titulo = readOnly
            ? '<i class="fas fa-eye mr-1"></i> Detalle Proveedor #' + idProveedor
            : '<i class="fas fa-edit mr-1"></i> <?= lang('proveedores.edit') ?> #' + idProveedor;

        $('#modalProveedoresTitle').html(titulo);
        $('#proveedoresTabs a:first').tab('show');
        setProveedoresFormReadOnly(readOnly);

        $.ajax({
            url: "<?= base_url('admin/proveedores/getProveedores') ?>",
            method: 'POST',
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (r) {
                $('#idProveedor').val(r.id);
                $('#idEmpresaProveedor').val(r.idEmpresa).trigger('change');

                // Generales y contacto
                $('#codigo').val(r.codigo || '');
                $('#nombreComercial').val(r.nombreComercial || '');
                $('#tipoProveedor').val(r.tipoProveedor || 'nacional');
                $('#categoria').val(r.categoria || '');
                $('#estatus').val(r.estatus || 'activo');
                $('#firstname').val(r.firstname || '');
                $('#lastname').val(r.lastname || '');
                $('#telefono').val(r.telefono || '');
                $('#whatsapp').val(r.whatsapp || '');
                $('#email').val(r.email || '');
                $('#emailPagos').val(r.emailPagos || '');
                $('#sitioWeb').val(r.sitioWeb || '');
                $('#direction').val(r.direction || '');
                $('#ciudad').val(r.ciudad || '');
                $('#estado').val(r.estado || '');
                $('#pais').val(r.pais || 'México');
                $('#codigoPostal').val(r.codigoPostal || '');

                if (r.birthdate) {
                    $('#birthdate').val(String(r.birthdate).replace(' ', 'T').substring(0, 16));
                } else {
                    $('#birthdate').val("<?= $fecha ?>");
                }

                // Comerciales
                $('#monedaDefault').val(r.monedaDefault || 'MXN');
                $('#diasCredito').val(r.diasCredito ?? 0);
                $('#limiteCredito').val(r.limiteCredito ?? '0.00');
                $('#tiempoEntregaDias').val(r.tiempoEntregaDias ?? 0);
                $('#condicionesEntrega').val(r.condicionesEntrega || '');
                $('#calificacion').val(r.calificacion || '5');
                $('#notas').val(r.notas || '');

                // Bancarios
                $('#banco').val(r.banco || '');
                $('#beneficiario').val(r.beneficiario || '');
                $('#numeroCuenta').val(r.numeroCuenta || '');
                $('#clabe').val(r.clabe || '');
                $('#swift').val(r.swift || '');

                // Facturación MX
                $('#razonSocial').val(r.razonSocial || '');
                $('#taxID').val(r.taxID || '');
                $('#formaPago').val(r.formaPago || '0').trigger('change');
                $('#metodoPago').val(r.metodoPago || '0').trigger('change');
                $('#usoCFDI').val(r.usoCFDI || '0').trigger('change');
                $('#regimenFiscal').val(r.regimenFiscal || '0').trigger('change');
            },
            error: function () {
                Toast.fire({
                    icon: 'error',
                    title: "<?= lang('proveedores.msg.msg_get_fail') ?>"
                });
            }
        });
    }

    // Editar proveedor
    $('.tableProveedores').on('click', '.btnEditProveedores', function () {
        openProveedorModal($(this).attr('idProveedor'), false);
    });

    // Ver detalle (solo lectura)
    $('.tableProveedores').on('click', '.btnViewProveedores', function () {
        openProveedorModal($(this).attr('idProveedor'), true);
    });

    // Eliminar proveedor (soft delete)
    $('.tableProveedores').on('click', '.btn-delete', function () {
        var idProveedores = $(this).attr('data-id');

        Swal.fire({
            title: '<?= lang('boilerplate.global.sweet.title') ?>',
            text: "<?= lang('boilerplate.global.sweet.text') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<?= lang('boilerplate.global.sweet.confirm_delete') ?>'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: `<?= base_url('admin/proveedores') ?>/` + idProveedores,
                    method: 'DELETE'
                }).done((data, textStatus, jqXHR) => {
                    Toast.fire({
                        icon: 'success',
                        title: jqXHR.statusText || "<?= lang('proveedores.msg.msg_delete') ?>"
                    });
                    tableProveedores.ajax.reload(null, false);
                }).fail((error) => {
                    var msg = (error.responseJSON && error.responseJSON.messages && error.responseJSON.messages.error)
                        ? error.responseJSON.messages.error
                        : 'Error al eliminar el registro';
                    Toast.fire({
                        icon: 'error',
                        title: msg
                    });
                });
            }
        });
    });

    $(function () {
        if ($.fn.draggable) {
            $('#modalAddProveedores .modal-dialog').draggable({ handle: '.modal-header' });
        }
    });
</script>
<?= $this->endSection() ?>