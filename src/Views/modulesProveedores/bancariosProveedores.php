<div class="alert alert-light border small py-2 mb-3">
    <i class="fas fa-info-circle text-info mr-1"></i>
    Estos datos se utilizarán como referencia para la programación de pagos y órdenes de compra autorizadas.
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="banco" class="small font-weight-bold"><?= lang('proveedores.fields.banco') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-university"></i></span>
            </div>
            <input type="text" name="banco" id="banco" class="form-control form-controlProveedores" placeholder="Ej. BBVA, Banorte, Santander, Banamex" maxlength="128">
        </div>
    </div>

    <div class="col-md-6 form-group">
        <label for="beneficiario" class="small font-weight-bold"><?= lang('proveedores.fields.beneficiario') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
            </div>
            <input type="text" name="beneficiario" id="beneficiario" class="form-control form-controlProveedores" placeholder="Nombre o razón social titular de la cuenta" maxlength="255">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="numeroCuenta" class="small font-weight-bold"><?= lang('proveedores.fields.numeroCuenta') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
            </div>
            <input type="text" name="numeroCuenta" id="numeroCuenta" class="form-control form-controlProveedores" placeholder="Número de cuenta" maxlength="64">
        </div>
    </div>

    <div class="col-md-5 form-group">
        <label for="clabe" class="small font-weight-bold"><?= lang('proveedores.fields.clabe') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
            </div>
            <input type="text" name="clabe" id="clabe" class="form-control form-controlProveedores" placeholder="18 dígitos (MX)" maxlength="32">
        </div>
    </div>

    <div class="col-md-3 form-group">
        <label for="swift" class="small font-weight-bold"><?= lang('proveedores.fields.swift') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-globe-americas"></i></span>
            </div>
            <input type="text" name="swift" id="swift" class="form-control form-controlProveedores text-uppercase" placeholder="Solo extranjeros" maxlength="32">
        </div>
    </div>
</div>