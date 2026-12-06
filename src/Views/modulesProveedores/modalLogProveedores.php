<!-- Modal Historial de Modificaciones -->
<div class="modal fade" id="modalLogProveedores" tabindex="-1" role="dialog" aria-labelledby="modalLogProveedoresTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white py-2">
                <h5 class="modal-title" id="modalLogProveedoresTitle">
                    <i class="fas fa-history mr-1"></i> <?= lang('proveedores.log.title') ?>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body bg-light">
                <div id="logProveedorHeader" class="mb-3 d-none">
                    <div class="d-flex justify-content-between align-items-center bg-white p-2 rounded border">
                        <div>
                            <span class="badge badge-dark mr-1" id="logProvCodigo"></span>
                            <strong id="logProvNombre"></strong>
                        </div>
                        <small class="text-muted">Módulo: <code id="logModuleCode"></code></small>
                    </div>
                </div>

                <div id="logProveedoresBody">
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <div>Cargando historial...</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <?= lang('boilerplate.global.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->section('js') ?>
<script>
    function renderLogBadge(accion) {
        switch (accion) {
            case 'CREAR':
                return '<span class="badge badge-success"><i class="fas fa-plus-circle mr-1"></i>CREAR</span>';
            case 'ACTUALIZAR':
                return '<span class="badge badge-warning"><i class="fas fa-edit mr-1"></i>ACTUALIZAR</span>';
            case 'ELIMINAR':
                return '<span class="badge badge-danger"><i class="fas fa-trash mr-1"></i>ELIMINAR</span>';
            default:
                return '<span class="badge badge-secondary"><i class="fas fa-info-circle mr-1"></i>' + escapeHtml(accion || 'EVENTO') + '</span>';
        }
    }

    $('.tableProveedores').on('click', '.btnLogProveedores', function () {
        var idProveedor = $(this).attr('data-id');

        $('#logProveedorHeader').addClass('d-none');
        $('#logProveedoresBody').html(
            '<div class="text-center py-4 text-muted">' +
            '<i class="fas fa-spinner fa-spin fa-2x mb-2"></i>' +
            '<div>Cargando historial...</div></div>'
        );
        $('#modalLogProveedores').modal('show');

        $.ajax({
            url: "<?= base_url('admin/proveedores/getLog') ?>/" + idProveedor,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                var prov = res.proveedor || {};
                $('#logProvCodigo').text(prov.codigo ? prov.codigo : '#' + prov.id);
                $('#logProvNombre').text(prov.nombre || 'Proveedor #' + idProveedor);
                $('#logModuleCode').text(res.moduleCode || '');
                $('#logProveedorHeader').removeClass('d-none');

                var historial = res.historial || [];
                if (historial.length === 0) {
                    $('#logProveedoresBody').html(
                        '<div class="alert alert-light border text-center text-muted mb-0">' +
                        '<i class="far fa-clock fa-2x mb-2 d-block"></i>' +
                        "<?= lang('proveedores.log.empty') ?>" +
                        '</div>'
                    );
                    return;
                }

                var html = '';
                historial.forEach(function (item) {
                    html += '<div class="card card-outline card-secondary mb-3 shadow-sm">';
                    html += '  <div class="card-header py-2 d-flex justify-content-between align-items-center bg-white">';
                    html += '    <div>';
                    html +=        renderLogBadge(item.accion) + ' ';
                    html += '      <strong class="ml-1 small">' + escapeHtml(item.resumen) + '</strong>';
                    html += '    </div>';
                    html += '    <div class="small text-muted text-right">';
                    html += '      <i class="fas fa-user mr-1"></i><strong>' + escapeHtml(item.usuario || 'Sistema') + '</strong>';
                    html += '      <span class="mx-1">&middot;</span>';
                    html += '      <i class="far fa-calendar-alt mr-1"></i>' + escapeHtml(item.fecha || '');
                    html += '    </div>';
                    html += '  </div>';

                    if (item.cambios && item.cambios.length > 0) {
                        html += '  <div class="card-body p-0">';
                        html += '    <div class="table-responsive">';
                        html += '      <table class="table table-sm table-bordered mb-0 small">';
                        html += '        <thead class="thead-light">';
                        html += '          <tr>';
                        html += '            <th style="width:28%;"><?= lang('proveedores.log.field') ?></th>';
                        html += '            <th style="width:36%;"><?= lang('proveedores.log.oldValue') ?></th>';
                        html += '            <th style="width:36%;"><?= lang('proveedores.log.newValue') ?></th>';
                        html += '          </tr>';
                        html += '        </thead>';
                        html += '        <tbody>';

                        item.cambios.forEach(function (c) {
                            var antesHtml = (c.antes === null || c.antes === undefined)
                                ? '<span class="text-muted font-italic">—</span>'
                                : '<span class="text-danger" style="text-decoration:line-through;">' + escapeHtml(c.antes) + '</span>';

                            var despuesHtml = (c.despues === null || c.despues === undefined)
                                ? '<span class="text-muted font-italic">—</span>'
                                : '<span class="text-success font-weight-bold">' + escapeHtml(c.despues) + '</span>';

                            html += '          <tr>';
                            html += '            <td class="font-weight-bold bg-light">' + escapeHtml(c.etiqueta || c.campo) + '</td>';
                            html += '            <td>' + antesHtml + '</td>';
                            html += '            <td>' + despuesHtml + '</td>';
                            html += '          </tr>';
                        });

                        html += '        </tbody>';
                        html += '      </table>';
                        html += '    </div>';
                        html += '  </div>';
                    }

                    html += '</div>';
                });

                $('#logProveedoresBody').html(html);
            },
            error: function () {
                $('#logProveedoresBody').html(
                    '<div class="alert alert-danger mb-0">' +
                    '<i class="fas fa-exclamation-triangle mr-1"></i> No fue posible cargar el historial de modificaciones.' +
                    '</div>'
                );
            }
        });
    });
</script>
<?= $this->endSection() ?>