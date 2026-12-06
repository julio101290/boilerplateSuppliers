<div class="row">
    <div class="col-md-8 form-group">
        <label for="razonSocial" class="small font-weight-bold"><?= lang('proveedores.fields.razonSocial') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-building"></i></span>
            </div>
            <input type="text" name="razonSocial" id="razonSocial" class="form-control form-controlProveedores" placeholder="Razón Social tal como aparece en la CSF" maxlength="512">
        </div>
    </div>

    <div class="col-md-4 form-group">
        <label for="taxID" class="small font-weight-bold"><?= lang('proveedores.fields.taxID') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
            </div>
            <input type="text" name="taxID" id="taxID" class="form-control form-controlProveedores text-uppercase" placeholder="RFC / Tax ID" maxlength="64">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="regimenFiscal" class="small font-weight-bold"><?= lang('proveedores.fields.regimenFiscal') ?></label>
        <select class="form-control regimenFiscal form-controlProveedores" name="regimenFiscal" id="regimenFiscal">
            <option value="0"><?= lang('proveedores.fields.seleccioneRegimenFiscal') ?></option>
            <?php foreach ($regimenFiscal as $value): ?>
                <option value="<?= esc($value->id()) ?>"><?= esc($value->id() . ' - ' . $value->texto()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-6 form-group">
        <label for="usoCFDI" class="small font-weight-bold"><?= lang('proveedores.fields.usoCFDI') ?></label>
        <select class="form-control usoCFDI form-controlProveedores" name="usoCFDI" id="usoCFDI">
            <option value="0"><?= lang('proveedores.fields.seleccioneUsoDelCFDI') ?></option>
            <?php foreach ($usoCFDI as $value): ?>
                <option value="<?= esc($value->id()) ?>"><?= esc($value->id() . ' - ' . $value->texto()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="formaPago" class="small font-weight-bold"><?= lang('proveedores.fields.formasDePago') ?></label>
        <select class="form-control formaPago form-controlProveedores" name="formaPago" id="formaPago">
            <option value="0"><?= lang('proveedores.fields.seleccioneFormaDePago') ?></option>
            <?php foreach ($formaPago as $value): ?>
                <option value="<?= esc($value->id()) ?>"><?= esc($value->id() . ' - ' . $value->texto()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-6 form-group">
        <label for="metodoPago" class="small font-weight-bold"><?= lang('proveedores.fields.metodoDePago') ?></label>
        <select class="form-control metodoPago form-controlProveedores" name="metodoPago" id="metodoPago">
            <option value="0"><?= lang('proveedores.fields.seleccioneMetodoDePago') ?></option>
            <?php foreach ($metodoPago as $value): ?>
                <option value="<?= esc($value->id()) ?>"><?= esc($value->id() . ' - ' . $value->texto()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>