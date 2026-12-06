<!-- Modal Proveedores -->
<div class="modal fade" id="modalAddProveedores" tabindex="-1" role="dialog" aria-labelledby="modalProveedoresTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title" id="modalProveedoresTitle">
                    <i class="fas fa-truck mr-1"></i> <?= lang('proveedores.createEdit') ?>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="proveedoresTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="tab-generales" data-toggle="tab" href="#paneGenerales" role="tab" aria-selected="true">
                            <i class="fas fa-address-card mr-1"></i> <?= lang('proveedores.tabs.general') ?>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tab-comercial" data-toggle="tab" href="#paneComercial" role="tab" aria-selected="false">
                            <i class="fas fa-handshake mr-1"></i> <?= lang('proveedores.tabs.commercial') ?>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tab-bancarios" data-toggle="tab" href="#paneBancarios" role="tab" aria-selected="false">
                            <i class="fas fa-university mr-1"></i> <?= lang('proveedores.tabs.banking') ?>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tab-facturacion" data-toggle="tab" href="#paneFacturacion" role="tab" aria-selected="false">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> <?= lang('proveedores.tabs.billing') ?>
                        </a>
                    </li>
                </ul>

                <form id="form-proveedores" autocomplete="off">
                    <input type="hidden" id="idProveedor" name="idProveedor" value="0">

                    <div class="tab-content" id="proveedoresTabContent">
                        <div class="tab-pane fade show active" id="paneGenerales" role="tabpanel" aria-labelledby="tab-generales">
                            <?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/generalProveedores') ?>
                        </div>

                        <div class="tab-pane fade" id="paneComercial" role="tabpanel" aria-labelledby="tab-comercial">
                            <?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/comercialProveedores') ?>
                        </div>

                        <div class="tab-pane fade" id="paneBancarios" role="tabpanel" aria-labelledby="tab-bancarios">
                            <?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/bancariosProveedores') ?>
                        </div>

                        <div class="tab-pane fade" id="paneFacturacion" role="tabpanel" aria-labelledby="tab-facturacion">
                            <?= $this->include('julio101290\boilerplatesuppliers\Views\modulesProveedores/facturacionProveedores') ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> <?= lang('boilerplate.global.close') ?>
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="btnSaveProveedores">
                    <i class="fas fa-save mr-1"></i> <?= lang('boilerplate.global.save') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->section('js') ?>
<script>
    $(function () {
        var select2Opts = {
            dropdownParent: $('#modalAddProveedores'),
            width: '100%'
        };

        $('#idEmpresaProveedor').select2(select2Opts);
        $('#metodoPago').select2(select2Opts);
        $('#formaPago').select2(select2Opts);
        $('#usoCFDI').select2(select2Opts);
        $('#regimenFiscal').select2(select2Opts);
    });

    // Reset completo al agregar nuevo proveedor
    $(document).on('click', '.btnAddProveedores', function () {
        if (typeof setProveedoresFormReadOnly === 'function') {
            setProveedoresFormReadOnly(false);
        }
        var form = document.getElementById('form-proveedores');
        if (form)
            form.reset();

        $('#idProveedor').val('0');
        $('#modalProveedoresTitle').html('<i class="fas fa-plus-circle mr-1"></i> <?= lang('proveedores.add') ?>');
        $('#proveedoresTabs a:first').tab('show');

        // Valores por defecto
        $('#idEmpresaProveedor').val('0').trigger('change');
        $('#tipoProveedor').val('nacional');
        $('#estatus').val('activo');
        $('#pais').val('México');
        $('#birthdate').val("<?= $fecha ?>");
        $('#monedaDefault').val('MXN');
        $('#diasCredito').val('0');
        $('#limiteCredito').val('0.00');
        $('#tiempoEntregaDias').val('0');
        $('#calificacion').val('5');

        $('#metodoPago').val('0').trigger('change');
        $('#formaPago').val('0').trigger('change');
        $('#usoCFDI').val('0').trigger('change');
        $('#regimenFiscal').val('0').trigger('change');

        $('#btnSaveProveedores').removeAttr('disabled');
    });

    // Guardar o actualizar proveedor
    $(document).on('click', '#btnSaveProveedores', function () {
        var idEmpresa = $('#idEmpresaProveedor').val();

        if (!idEmpresa || idEmpresa === '0') {
            Toast.fire({
                icon: 'error',
                title: 'Tiene que seleccionar la empresa'
            });
            $('#proveedoresTabs a[href="#paneGenerales"]').tab('show');
            return;
        }

        var $btn = $('#btnSaveProveedores');
        $btn.attr('disabled', true);

        var form = document.getElementById('form-proveedores');
        var datos = new FormData(form);

        $.ajax({
            url: "<?= base_url('admin/proveedores/save') ?>",
            method: 'POST',
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            success: function (respuesta) {
                $btn.removeAttr('disabled');

                if (String(respuesta).match(/Correctamente.*/)) {
                    Toast.fire({
                        icon: 'success',
                        title: respuesta
                    });
                    tableProveedores.ajax.reload(null, false);
                    $('#modalAddProveedores').modal('hide');
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: respuesta
                    });
                }
            },
            error: function (xhr) {
                $btn.removeAttr('disabled');
                var msg = xhr.responseText
                        ? xhr.responseText
                        : 'Error de comunicación (' + xhr.status + ')';
                Toast.fire({
                    icon: 'error',
                    title: msg
                });
            }
        });
    });
</script>
<?= $this->endSection() ?>