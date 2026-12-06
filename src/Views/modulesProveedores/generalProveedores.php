<div class="row">
    <div class="col-md-5 form-group">
        <label for="idEmpresaProveedor" class="small font-weight-bold">
            <?= lang('proveedores.fields.empresa') ?> <span class="text-danger">*</span>
        </label>
        <select class="form-control form-controlProveedores" name="idEmpresa" id="idEmpresaProveedor">
            <option value="0">Seleccione empresa</option>
            <?php foreach ($empresas as $value): ?>
                <option value="<?= esc($value['id']) ?>"><?= esc($value['id'] . ' - ' . $value['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3 form-group">
        <label for="codigo" class="small font-weight-bold"><?= lang('proveedores.fields.codigo') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-barcode"></i></span>
            </div>
            <input type="text" name="codigo" id="codigo" class="form-control form-controlProveedores text-uppercase" placeholder="Ej. PROV-001" maxlength="32">
        </div>
    </div>

    <div class="col-md-2 form-group">
        <label for="tipoProveedor" class="small font-weight-bold"><?= lang('proveedores.fields.tipoProveedor') ?></label>
        <select name="tipoProveedor" id="tipoProveedor" class="form-control form-control-sm form-controlProveedores">
            <option value="nacional">Nacional</option>
            <option value="extranjero">Extranjero</option>
            <option value="materiales">Materiales</option>
            <option value="servicios">Servicios</option>
            <option value="mixto">Mixto</option>
        </select>
    </div>

    <div class="col-md-2 form-group">
        <label for="estatus" class="small font-weight-bold"><?= lang('proveedores.fields.estatus') ?></label>
        <select name="estatus" id="estatus" class="form-control form-control-sm form-controlProveedores">
            <option value="activo"><?= lang('proveedores.status.activo') ?></option>
            <option value="inactivo"><?= lang('proveedores.status.inactivo') ?></option>
            <option value="bloqueado"><?= lang('proveedores.status.bloqueado') ?></option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="nombreComercial" class="small font-weight-bold"><?= lang('proveedores.fields.nombreComercial') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-store"></i></span>
            </div>
            <input type="text" name="nombreComercial" id="nombreComercial" class="form-control form-controlProveedores" placeholder="<?= lang('proveedores.fields.nombreComercial') ?>" maxlength="255">
        </div>
    </div>

    <div class="col-md-6 form-group">
        <label for="categoria" class="small font-weight-bold"><?= lang('proveedores.fields.categoria') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-tags"></i></span>
            </div>
            <input type="text" name="categoria" id="categoria" class="form-control form-controlProveedores" placeholder="Ej. Ferretería, Acero, Maquinaria, TI" maxlength="128">
        </div>
    </div>
</div>

<hr class="my-2">
<h6 class="text-primary font-weight-bold mb-2"><i class="fas fa-address-book mr-1"></i> Contacto Principal</h6>

<div class="row">
    <div class="col-md-3 form-group">
        <label for="firstname" class="small font-weight-bold"><?= lang('proveedores.fields.firstname') ?></label>
        <input type="text" name="firstname" id="firstname" class="form-control form-control-sm form-controlProveedores" placeholder="<?= lang('proveedores.fields.firstname') ?>" maxlength="128">
    </div>

    <div class="col-md-3 form-group">
        <label for="lastname" class="small font-weight-bold"><?= lang('proveedores.fields.lastname') ?></label>
        <input type="text" name="lastname" id="lastname" class="form-control form-control-sm form-controlProveedores" placeholder="<?= lang('proveedores.fields.lastname') ?>" maxlength="128">
    </div>

    <div class="col-md-3 form-group">
        <label for="telefono" class="small font-weight-bold"><?= lang('proveedores.fields.telefono') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-phone"></i></span>
            </div>
            <input type="text" name="telefono" id="telefono" class="form-control form-controlProveedores" placeholder="Ej. 668 812 3456" maxlength="32">
        </div>
    </div>

    <div class="col-md-3 form-group">
        <label for="whatsapp" class="small font-weight-bold"><?= lang('proveedores.fields.whatsapp') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fab fa-whatsapp text-success"></i></span>
            </div>
            <input type="text" name="whatsapp" id="whatsapp" class="form-control form-controlProveedores" placeholder="Ej. 668 123 4567" maxlength="32">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="email" class="small font-weight-bold"><?= lang('proveedores.fields.email') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            </div>
            <input type="email" name="email" id="email" class="form-control form-controlProveedores" placeholder="ventas@proveedor.com" maxlength="128">
        </div>
    </div>

    <div class="col-md-4 form-group">
        <label for="emailPagos" class="small font-weight-bold"><?= lang('proveedores.fields.emailPagos') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
            </div>
            <input type="email" name="emailPagos" id="emailPagos" class="form-control form-controlProveedores" placeholder="cobranza@proveedor.com" maxlength="128">
        </div>
    </div>

    <div class="col-md-4 form-group">
        <label for="sitioWeb" class="small font-weight-bold"><?= lang('proveedores.fields.sitioWeb') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-globe"></i></span>
            </div>
            <input type="text" name="sitioWeb" id="sitioWeb" class="form-control form-controlProveedores" placeholder="https://proveedor.com" maxlength="255">
        </div>
    </div>
</div>

<hr class="my-2">
<h6 class="text-primary font-weight-bold mb-2"><i class="fas fa-map-marker-alt mr-1"></i> Ubicación</h6>

<div class="row">
    <div class="col-md-8 form-group">
        <label for="direction" class="small font-weight-bold"><?= lang('proveedores.fields.direction') ?></label>
        <input type="text" name="direction" id="direction" class="form-control form-control-sm form-controlProveedores" placeholder="Calle, número exterior/interior, colonia" maxlength="1024">
    </div>

    <div class="col-md-4 form-group">
        <label for="codigoPostal" class="small font-weight-bold"><?= lang('proveedores.fields.postalCode') ?></label>
        <input type="text" name="codigoPostal" id="codigoPostal" class="form-control form-control-sm form-controlProveedores" placeholder="Ej. 81200" maxlength="10">
    </div>
</div>

<div class="row">
    <div class="col-md-3 form-group">
        <label for="ciudad" class="small font-weight-bold"><?= lang('proveedores.fields.ciudad') ?></label>
        <input type="text" name="ciudad" id="ciudad" class="form-control form-control-sm form-controlProveedores" placeholder="Ciudad" maxlength="128">
    </div>

    <div class="col-md-3 form-group">
        <label for="estado" class="small font-weight-bold"><?= lang('proveedores.fields.estado') ?></label>
        <input type="text" name="estado" id="estado" class="form-control form-control-sm form-controlProveedores" placeholder="Estado" maxlength="128">
    </div>

    <div class="col-md-3 form-group">
        <label for="pais" class="small font-weight-bold"><?= lang('proveedores.fields.pais') ?></label>
        <input type="text" name="pais" id="pais" class="form-control form-control-sm form-controlProveedores" value="México" maxlength="64">
    </div>

    <div class="col-md-3 form-group">
        <label for="birthdate" class="small font-weight-bold"><?= lang('proveedores.fields.birthdate') ?></label>
        <input type="datetime-local" name="birthdate" id="birthdate" class="form-control form-control-sm form-controlProveedores" value="<?= $fecha ?>">
    </div>
</div>