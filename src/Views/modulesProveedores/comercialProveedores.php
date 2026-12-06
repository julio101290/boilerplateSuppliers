<div class="row">
    <div class="col-md-3 form-group">
        <label for="monedaDefault" class="small font-weight-bold"><?= lang('proveedores.fields.monedaDefault') ?></label>
        <select name="monedaDefault" id="monedaDefault" class="form-control form-control-sm form-controlProveedores">
            <option value="MXN">MXN - Peso Mexicano</option>
            <option value="USD">USD - Dólar Estadounidense</option>
            <option value="EUR">EUR - Euro</option>
        </select>
    </div>

    <div class="col-md-3 form-group">
        <label for="diasCredito" class="small font-weight-bold"><?= lang('proveedores.fields.diasCredito') ?></label>
        <div class="input-group input-group-sm">
            <input type="number" min="0" name="diasCredito" id="diasCredito" class="form-control form-controlProveedores" value="0">
            <div class="input-group-append">
                <span class="input-group-text">días</span>
            </div>
        </div>
        <small class="form-text text-muted">0 = Pago de contado</small>
    </div>

    <div class="col-md-3 form-group">
        <label for="limiteCredito" class="small font-weight-bold"><?= lang('proveedores.fields.limiteCredito') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text">$</span>
            </div>
            <input type="number" step="0.01" min="0" name="limiteCredito" id="limiteCredito" class="form-control form-controlProveedores" value="0.00">
        </div>
    </div>

    <div class="col-md-3 form-group">
        <label for="tiempoEntregaDias" class="small font-weight-bold"><?= lang('proveedores.fields.tiempoEntregaDias') ?></label>
        <div class="input-group input-group-sm">
            <input type="number" min="0" name="tiempoEntregaDias" id="tiempoEntregaDias" class="form-control form-controlProveedores" value="0">
            <div class="input-group-append">
                <span class="input-group-text">días</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 form-group">
        <label for="condicionesEntrega" class="small font-weight-bold"><?= lang('proveedores.fields.condicionesEntrega') ?></label>
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-truck"></i></span>
            </div>
            <input type="text" name="condicionesEntrega" id="condicionesEntrega" class="form-control form-controlProveedores" placeholder="Ej. LAB Obra / Destino, LAB Almacén Proveedor, Envío por paquetería" maxlength="128">
        </div>
    </div>

    <div class="col-md-4 form-group">
        <label for="calificacion" class="small font-weight-bold"><?= lang('proveedores.fields.calificacion') ?></label>
        <select name="calificacion" id="calificacion" class="form-control form-control-sm form-controlProveedores">
            <option value="5">★★★★★ (5 - Excelente)</option>
            <option value="4">★★★★☆ (4 - Bueno)</option>
            <option value="3">★★★☆☆ (3 - Regular)</option>
            <option value="2">★★☆☆☆ (2 - Deficiente)</option>
            <option value="1">★☆☆☆☆ (1 - Crítico)</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-12 form-group">
        <label for="notas" class="small font-weight-bold"><?= lang('proveedores.fields.notas') ?></label>
        <textarea name="notas" id="notas" rows="4" class="form-control form-control-sm form-controlProveedores" placeholder="Horarios de recepción de pedidos, políticas de garantía, descuentos por volumen, etc."></textarea>
    </div>
</div>