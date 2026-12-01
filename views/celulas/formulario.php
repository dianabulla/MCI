<?php include VIEWS . '/layout/header.php'; ?>

<?php
$idCelulaForm = (int)($celula['Id_Celula'] ?? 0);
$desdeDetalle = $idCelulaForm > 0 && (string)($_POST['desde'] ?? $_GET['desde'] ?? '') === 'detalle';
$urlVolverCelula = $desdeDetalle
    ? (PUBLIC_URL . 'index.php?url=celulas/detalle&id=' . $idCelulaForm)
    : (PUBLIC_URL . 'index.php?url=celulas');
$etiquetaVolverCelula = $desdeDetalle ? 'Volver al Celugrama' : 'Volver al listado';
?>

<div class="celulas-volver-row">
    <a class="celulas-volver" href="<?= htmlspecialchars($urlVolverCelula) ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> <?= htmlspecialchars($etiquetaVolverCelula) ?></a>
    <?php if ($desdeDetalle): ?>
    <a class="celulas-volver" href="<?= PUBLIC_URL ?>index.php?url=celulas"><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al listado</a>
    <?php endif; ?>
</div>

<div class="page-header">
    <h2><?= isset($celula) ? 'Editar' : 'Nueva' ?> Célula</h2>
</div>

<div class="form-container">
    <?php if (!empty($error_cierre)): ?>
        <div class="alert alert-danger" style="margin-bottom:14px;"><?= htmlspecialchars((string)$error_cierre) ?></div>
    <?php endif; ?>
    <form method="POST"<?= isset($celula['Id_Celula']) ? ' action="' . htmlspecialchars(PUBLIC_URL . 'index.php?url=celulas/editar&id=' . (int)$celula['Id_Celula'] . ($desdeDetalle ? '&desde=detalle' : '')) . '"' : '' ?>>
        <?php if (isset($celula['Id_Celula'])): ?>
        <input type="hidden" name="id_celula" value="<?= (int)$celula['Id_Celula'] ?>">
        <?php endif; ?>
        <?php if ($desdeDetalle): ?>
        <input type="hidden" name="desde" value="detalle">
        <?php endif; ?>
        <?php
        $tipoCelulaSeleccionada = strtolower(trim((string)($_POST['tipo_celula'] ?? '')));
        if (!in_array($tipoCelulaSeleccionada, ['nueva', 'antigua'], true)) {
            if (isset($celula['Es_Antiguo'])) {
                $tipoCelulaSeleccionada = ((int)$celula['Es_Antiguo'] === 1) ? 'antigua' : 'nueva';
            } else {
                $tipoCelulaSeleccionada = isset($celula) ? 'antigua' : 'nueva';
            }
        }
        ?>

        <div class="form-group">
            <label>Tipo de célula</label>
            <div class="tipo-celula-options">
                <label class="tipo-celula-item">
                    <input type="radio" name="tipo_celula" value="antigua" <?= $tipoCelulaSeleccionada === 'antigua' ? 'checked' : '' ?>>
                    Célula antigua
                </label>
                <label class="tipo-celula-item">
                    <input type="radio" name="tipo_celula" value="nueva" <?= $tipoCelulaSeleccionada === 'nueva' ? 'checked' : '' ?>>
                    Célula nueva
                </label>
            </div>
            <small class="form-text text-muted">Marca si la célula es antigua o nueva.</small>
        </div>

        <?php
        $celula = is_array($celula ?? null) ? $celula : [];
        $estadoCelulaSel = strtolower(trim((string)($_POST['estado_celula'] ?? ($celula['Estado_Celula'] ?? 'Activa'))));
        $estadoCelulaSel = $estadoCelulaSel === 'cerrada' ? 'Cerrada' : 'Activa';
        $fechaAperturaInput = substr((string)($_POST['fecha_apertura'] ?? ($celula['Fecha_Apertura'] ?? '')), 0, 10);
        $fechaCierreInput = substr((string)($_POST['fecha_cierre'] ?? ($celula['Fecha_Cierre'] ?? '')), 0, 10);
        $observacionesCierreInput = (string)($_POST['observaciones_cierre'] ?? ($celula['Observaciones_Cierre'] ?? ''));
        $ministerios = is_array($ministerios ?? null) ? $ministerios : [];
        $ministerioSel = (string)($_POST['id_ministerio'] ?? ($celula['Id_Ministerio'] ?? ''));
        $idPastorSel = (string)($_POST['id_pastor'] ?? ($celula['Id_Pastor'] ?? ''));
        $nombrePastorSel = trim((string)($celula['Nombre_Pastor'] ?? $celula['Pastor_Principal'] ?? ''));
        $telefonoAnfitrionMostrar = (string)($celula['Telefono_Persona_Anfitrion'] ?? $celula['Telefono_Anfitrion'] ?? '');
        $diaReunionSel = (string)($celula['Dia_Reunion'] ?? '');
        $redSel = (string)($celula['Red'] ?? '');
        $idLiderInmediatoSel = (string)($celula['Id_Lider_Inmediato'] ?? '');
        $nombreLiderInmediatoSel = (string)($celula['Nombre_Lider_Inmediato'] ?? '');
        $nombreAnfitrionSel = (string)($celula['Nombre_Anfitrion'] ?? '');
        $idAnfitrionSel = (string)($celula['Id_Anfitrion'] ?? '');
        ?>

        <div class="form-group">
            <label for="estado_celula">Estado</label>
            <select id="estado_celula" name="estado_celula" class="form-control">
                <option value="Activa" <?= $estadoCelulaSel === 'Activa' ? 'selected' : '' ?>>Activa</option>
                <option value="Cerrada" <?= $estadoCelulaSel === 'Cerrada' ? 'selected' : '' ?>>Cerrada</option>
            </select>
        </div>

        <div class="form-row-celula">
            <div class="form-group">
                <label for="fecha_apertura">Fecha de apertura</label>
                <input type="date" id="fecha_apertura" name="fecha_apertura" class="form-control"
                       value="<?= htmlspecialchars($fechaAperturaInput) ?>">
            </div>
            <div class="form-group" id="grupo_fecha_cierre" style="<?= $estadoCelulaSel === 'Cerrada' ? '' : 'display:none;' ?>">
                <label for="fecha_cierre">Fecha de cierre</label>
                <input type="date" id="fecha_cierre" name="fecha_cierre" class="form-control"
                       value="<?= htmlspecialchars($fechaCierreInput) ?>">
            </div>
        </div>

        <div class="form-group" id="grupo_observaciones_cierre" style="<?= $estadoCelulaSel === 'Cerrada' ? '' : 'display:none;' ?>">
            <label for="observaciones_cierre">Motivo de cierre</label>
            <textarea id="observaciones_cierre" name="observaciones_cierre" class="form-control" rows="3"
                      placeholder="Indica por qué se cierra esta célula"
                      <?= $estadoCelulaSel === 'Cerrada' ? 'required' : '' ?>><?= htmlspecialchars($observacionesCierreInput) ?></textarea>
            <small class="form-text text-muted">Obligatorio al pasar la célula a Cerrada.</small>
        </div>

        <div class="form-group">
            <label for="id_ministerio">Ministerio</label>
            <select id="id_ministerio" name="id_ministerio" class="form-control">
                <option value="">Sin ministerio</option>
                <?php foreach ($ministerios as $ministerio): ?>
                    <option value="<?= (int)$ministerio['Id_Ministerio'] ?>"
                        <?= (string)$ministerioSel === (string)$ministerio['Id_Ministerio'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string)$ministerio['Nombre_Ministerio']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="form-text text-muted">Si lo dejas vacío, se toma el ministerio del líder.</small>
        </div>

        <div class="form-group">
            <label for="nombre_celula">Nombre de la Célula</label>
            <input type="text" id="nombre_celula" name="nombre_celula" class="form-control" 
                   value="<?= htmlspecialchars($celula['Nombre_Celula'] ?? '') ?>" required readonly
                   placeholder="Se llena automáticamente">
            <small class="form-text text-muted">Este campo se llena automáticamente con el líder y el anfitrión.</small>
        </div>

        <div class="form-group">
            <label for="direccion_celula">Dirección</label>
            <input type="text" id="direccion_celula" name="direccion_celula" class="form-control" 
                   value="<?= htmlspecialchars($celula['Direccion_Celula'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="dia_reunion">Día de Reunión</label>
            <select id="dia_reunion" name="dia_reunion" class="form-control" required>
                <option value="">Seleccione...</option>
                <option value="Lunes" <?= $diaReunionSel === 'Lunes' ? 'selected' : '' ?>>Lunes</option>
                <option value="Martes" <?= $diaReunionSel === 'Martes' ? 'selected' : '' ?>>Martes</option>
                <option value="Miércoles" <?= $diaReunionSel === 'Miércoles' ? 'selected' : '' ?>>Miércoles</option>
                <option value="Jueves" <?= $diaReunionSel === 'Jueves' ? 'selected' : '' ?>>Jueves</option>
                <option value="Viernes" <?= $diaReunionSel === 'Viernes' ? 'selected' : '' ?>>Viernes</option>
                <option value="Sábado" <?= $diaReunionSel === 'Sábado' ? 'selected' : '' ?>>Sábado</option>
                <option value="Domingo" <?= $diaReunionSel === 'Domingo' ? 'selected' : '' ?>>Domingo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="hora_reunion">Hora de Reunión</label>
            <input type="time" id="hora_reunion" name="hora_reunion" class="form-control" 
                   value="<?= htmlspecialchars($celula['Hora_Reunion'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="lider_search">Líder de Célula</label>
            <?php
            $esLiderCelulaActual = (isset($_SESSION['usuario_rol']) && (int)$_SESSION['usuario_rol'] === 3);
            $nombreLiderDefault = $celula['Nombre_Lider'] ?? ($_SESSION['usuario_nombre'] ?? '');
            $idLiderDefault = $celula['Id_Lider'] ?? ($_SESSION['usuario_id'] ?? '');
            ?>
            <div class="autocomplete-container">
                <input type="text" 
                       id="lider_search" 
                       class="form-control autocomplete-input" 
                       placeholder="Buscar líder por nombre..."
                       autocomplete="off"
                       value="<?= htmlspecialchars($nombreLiderDefault) ?>"
                       <?= $esLiderCelulaActual ? 'readonly' : '' ?>>
                <input type="hidden" 
                       id="id_lider" 
                       name="id_lider" 
                       value="<?= htmlspecialchars((string)$idLiderDefault) ?>"
                       data-inicial="<?= htmlspecialchars((string)$idLiderDefault) ?>">
                <div id="lider_autocomplete_results" class="autocomplete-results"></div>
                <small class="form-text text-muted">
                    <?php if ($esLiderCelulaActual): ?>
                        Esta célula quedará asignada automáticamente a tu usuario
                    <?php elseif (isset($celula) && !empty($celula['Nombre_Lider'])): ?>
                        Líder actual: <strong><?= htmlspecialchars($celula['Nombre_Lider']) ?></strong>
                    <?php else: ?>
                        Escriba para buscar un líder o deje en blanco para sin líder
                    <?php endif; ?>
                </small>
            </div>
        </div>

        <div class="form-group">
            <label for="pastor_principal_search">Pastor</label>
            <div class="autocomplete-container">
                <input type="text" 
                       id="pastor_principal_search" 
                       class="form-control autocomplete-input" 
                       placeholder="Buscar pastor por nombre..."
                       autocomplete="off"
                       value="<?= htmlspecialchars($nombrePastorSel) ?>">
                <input type="hidden" id="id_pastor" name="id_pastor"
                       value="<?= htmlspecialchars($idPastorSel) ?>">
                <div id="pastor_principal_autocomplete_results" class="autocomplete-results"></div>
                <small class="form-text text-muted">
                    Escriba para buscar un pastor (persona, no texto suelto).
                </small>
            </div>
        </div>

        <div class="form-group">
            <label for="lider_inmediato_search">Líder Inmediato (Líder de 12)</label>
            <div class="autocomplete-container">
                <input type="text" 
                       id="lider_inmediato_search" 
                       class="form-control autocomplete-input" 
                       placeholder="Buscar líder de 12..."
                       autocomplete="off"
                       value="<?= htmlspecialchars($nombreLiderInmediatoSel) ?>">
                <input type="hidden" 
                       id="id_lider_inmediato" 
                       name="id_lider_inmediato" 
                       value="<?= htmlspecialchars($idLiderInmediatoSel) ?>">
                <div id="lider_inmediato_autocomplete_results" class="autocomplete-results"></div>
                <small class="form-text text-muted">
                    <?php if ($nombreLiderInmediatoSel !== ''): ?>
                        Líder inmediato: <strong><?= htmlspecialchars($nombreLiderInmediatoSel) ?></strong>
                    <?php else: ?>
                        Escriba para buscar líder de 12
                    <?php endif; ?>
                </small>
            </div>
        </div>

        <div class="form-group">
            <label for="barrio">Barrio</label>
            <input type="text" id="barrio" name="barrio" class="form-control" 
                   value="<?= htmlspecialchars($celula['Barrio'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="red">Red</label>
            <select id="red" name="red" class="form-control">
                <option value="">Seleccione...</option>
                <option value="Hombre" <?= $redSel === 'Hombre' ? 'selected' : '' ?>>Hombre</option>
                <option value="Mujer" <?= $redSel === 'Mujer' ? 'selected' : '' ?>>Mujer</option>
                <option value="Mixta" <?= $redSel === 'Mixta' ? 'selected' : '' ?>>Mixta</option>
                <option value="Jóvenes" <?= $redSel === 'Jóvenes' ? 'selected' : '' ?>>Jóvenes</option>
                <option value="Rocas" <?= $redSel === 'Rocas' ? 'selected' : '' ?>>Rocas</option>
                <option value="Teens" <?= $redSel === 'Teens' ? 'selected' : '' ?>>Teens</option>
                <option value="Kids" <?= $redSel === 'Kids' ? 'selected' : '' ?>>Kids</option>
            </select>
        </div>

        <div class="form-group">
            <label for="anfitrion_search">Anfitrión</label>
            <div class="autocomplete-container">
                <input type="text" 
                       id="anfitrion_search" 
                       name="anfitrion_search"
                       class="form-control autocomplete-input" 
                       placeholder="Buscar anfitrión..."
                       autocomplete="off"
                       value="<?= htmlspecialchars($nombreAnfitrionSel) ?>">
                <input type="hidden" 
                       id="id_anfitrion" 
                       name="id_anfitrion" 
                       value="<?= $idAnfitrionSel !== '' ? (int)$idAnfitrionSel : '' ?>"
                       data-inicial="<?= $idAnfitrionSel !== '' ? (int)$idAnfitrionSel : '' ?>">
                <div id="anfitrion_autocomplete_results" class="autocomplete-results"></div>
                <small class="form-text text-muted">
                    <?php if ($nombreAnfitrionSel !== ''): ?>
                        Anfitrión actual: <strong><?= htmlspecialchars($nombreAnfitrionSel) ?></strong>
                    <?php else: ?>
                        Escriba para buscar anfitrión
                    <?php endif; ?>
                </small>
            </div>
        </div>

        <div class="form-group">
            <label for="telefono_anfitrion">Teléfono Anfitrión</label>
            <input type="text" id="telefono_anfitrion" name="telefono_anfitrion" class="form-control" 
                   value="<?= htmlspecialchars($telefonoAnfitrionMostrar) ?>" readonly>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= htmlspecialchars($urlVolverCelula) ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<style>
.autocomplete-container {
    position: relative;
}

.tipo-celula-options {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

.tipo-celula-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
}

.form-row-celula {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.form-row-celula .form-group {
    flex: 1 1 220px;
}

.autocomplete-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    max-height: 250px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.autocomplete-item {
    padding: 10px 15px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s;
}

.autocomplete-item:hover,
.autocomplete-item.active {
    background: #f8f9fa;
}

.autocomplete-item strong {
    color: #007bff;
}

.autocomplete-item small {
    display: block;
    color: #6c757d;
    margin-top: 3px;
}

.autocomplete-loading {
    padding: 10px 15px;
    text-align: center;
    color: #6c757d;
}

.autocomplete-no-results {
    padding: 10px 15px;
    text-align: center;
    color: #6c757d;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreCelulaInput = document.getElementById('nombre_celula');
    const liderInput = document.getElementById('lider_search');
    const anfitrionInput = document.getElementById('anfitrion_search');
    const telefonoAnfitrionInput = document.getElementById('telefono_anfitrion');

    function actualizarNombreCelula() {
        if (!nombreCelulaInput) return;
        const lider = (liderInput ? liderInput.value.trim() : '');
        const anfitrion = (anfitrionInput ? anfitrionInput.value.trim() : '');

        if (lider && anfitrion) {
            nombreCelulaInput.value = `${lider} - ${anfitrion}`;
        } else if (lider) {
            nombreCelulaInput.value = lider;
        } else if (anfitrion) {
            nombreCelulaInput.value = anfitrion;
        }
    }

    function closeAllResults() {
        document.querySelectorAll('.autocomplete-results').forEach(el => {
            el.style.display = 'none';
        });
    }

    function initAutocomplete(options) {
        const input = document.getElementById(options.inputId);
        const hidden = document.getElementById(options.hiddenId);
        const results = document.getElementById(options.resultsId);

        if (!input || !results) return;

        let debounceTimer;
        let currentFocus = -1;
        let selectedLabel = (input.value || '').trim();
        let selectedId = hidden ? String(hidden.value || '').trim() : '';

        input.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            currentFocus = -1;

            if (searchTerm === '') {
                selectedLabel = '';
                selectedId = '';
                if (hidden) hidden.value = '';
                if (typeof options.onClear === 'function') {
                    options.onClear();
                }
                results.style.display = 'none';
                return;
            }

            // Solo invalidar el ID si el texto ya no coincide con la selección actual.
            if (hidden && selectedId !== '' && searchTerm !== selectedLabel) {
                hidden.value = '';
                selectedId = '';
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                buscar(searchTerm);
            }, options.delay || 300);
        });

        input.addEventListener('keydown', function(e) {
            const items = results.getElementsByClassName('autocomplete-item');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                currentFocus++;
                addActive(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                currentFocus--;
                addActive(items);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (currentFocus > -1 && items[currentFocus]) {
                    items[currentFocus].click();
                }
            } else if (e.key === 'Escape') {
                results.style.display = 'none';
            }
        });

        function addActive(items) {
            if (!items) return false;
            removeActive(items);
            if (currentFocus >= items.length) currentFocus = 0;
            if (currentFocus < 0) currentFocus = items.length - 1;
            items[currentFocus].classList.add('active');
        }

        function removeActive(items) {
            for (let i = 0; i < items.length; i++) {
                items[i].classList.remove('active');
            }
        }

        function buscar(searchTerm) {
            if (searchTerm.length < (options.minLength || 2)) {
                results.style.display = 'none';
                return;
            }

            results.innerHTML = '<div class="autocomplete-loading">Buscando...</div>';
            results.style.display = 'block';

            fetch(options.searchUrl + encodeURIComponent(searchTerm))
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        renderResults(data.data);
                    } else {
                        results.innerHTML = '<div class="autocomplete-no-results">No se encontraron resultados</div>';
                    }
                })
                .catch(() => {
                    results.innerHTML = '<div class="autocomplete-no-results">Error al buscar</div>';
                });
        }

        function renderResults(items) {
            results.innerHTML = '';

            items.forEach(itemData => {
                const item = document.createElement('div');
                item.className = 'autocomplete-item';

                const details = [];
                if (itemData.Rol) details.push('Rol: ' + itemData.Rol);
                if (itemData.Telefono) details.push('Tel: ' + itemData.Telefono);

                item.innerHTML = `
                    <strong>${itemData.Nombre} ${itemData.Apellido}</strong>
                    ${details.length ? `<small>${details.join(' | ')}</small>` : ''}
                `;

                item.addEventListener('click', function() {
                    const label = (itemData.Nombre + ' ' + itemData.Apellido).trim();
                    input.value = label;
                    selectedLabel = label;
                    selectedId = String(itemData.Id_Persona);
                    if (hidden) hidden.value = selectedId;
                    if (typeof options.onSelect === 'function') {
                        options.onSelect(itemData);
                    }
                    results.style.display = 'none';
                });

                results.appendChild(item);
            });

            results.style.display = 'block';
        }
    }

    initAutocomplete({
        inputId: 'lider_search',
        hiddenId: 'id_lider',
        resultsId: 'lider_autocomplete_results',
        searchUrl: '<?= PUBLIC_URL ?>index.php?url=celulas/buscarLideres&term=',
        onSelect: () => {
            actualizarNombreCelula();
        },
        onClear: () => {
            actualizarNombreCelula();
        }
    });

    initAutocomplete({
        inputId: 'lider_inmediato_search',
        hiddenId: 'id_lider_inmediato',
        resultsId: 'lider_inmediato_autocomplete_results',
        searchUrl: '<?= PUBLIC_URL ?>index.php?url=celulas/buscarLideres12&term='
    });

    initAutocomplete({
        inputId: 'pastor_principal_search',
        hiddenId: 'id_pastor',
        resultsId: 'pastor_principal_autocomplete_results',
        searchUrl: '<?= PUBLIC_URL ?>index.php?url=celulas/buscarPastores&term='
    });

    initAutocomplete({
        inputId: 'anfitrion_search',
        hiddenId: 'id_anfitrion',
        resultsId: 'anfitrion_autocomplete_results',
        searchUrl: '<?= PUBLIC_URL ?>index.php?url=celulas/buscarAnfitriones&term=',
        onSelect: (item) => {
            if (telefonoAnfitrionInput) {
                telefonoAnfitrionInput.value = item.Telefono || '';
            }
            actualizarNombreCelula();
        },
        onClear: () => {
            if (telefonoAnfitrionInput) {
                telefonoAnfitrionInput.value = '';
            }
            actualizarNombreCelula();
        }
    });

    actualizarNombreCelula();

    const estadoSelect = document.getElementById('estado_celula');
    const grupoCierre = document.getElementById('grupo_fecha_cierre');
    const grupoObsCierre = document.getElementById('grupo_observaciones_cierre');
    const fechaCierreInput = document.getElementById('fecha_cierre');
    const obsCierreInput = document.getElementById('observaciones_cierre');
    function sincronizarCierre() {
        if (!estadoSelect || !grupoCierre) return;
        const cerrada = estadoSelect.value === 'Cerrada';
        grupoCierre.style.display = cerrada ? '' : 'none';
        if (grupoObsCierre) {
            grupoObsCierre.style.display = cerrada ? '' : 'none';
        }
        if (obsCierreInput) {
            obsCierreInput.required = cerrada;
        }
        if (cerrada && fechaCierreInput && !fechaCierreInput.value) {
            const hoy = new Date();
            const y = hoy.getFullYear();
            const m = String(hoy.getMonth() + 1).padStart(2, '0');
            const d = String(hoy.getDate()).padStart(2, '0');
            fechaCierreInput.value = y + '-' + m + '-' + d;
        }
    }
    if (estadoSelect) {
        estadoSelect.addEventListener('change', sincronizarCierre);
        sincronizarCierre();
    }

    const formCelula = document.querySelector('.form-container form');
    if (formCelula) {
        formCelula.addEventListener('submit', function(e) {
            const idLiderHidden = document.getElementById('id_lider');
            const liderTexto = (liderInput ? liderInput.value.trim() : '');
            const idLiderInicial = idLiderHidden ? String(idLiderHidden.getAttribute('data-inicial') || '').trim() : '';

            if (idLiderHidden && !idLiderHidden.value.trim() && idLiderInicial !== '') {
                idLiderHidden.value = idLiderInicial;
            }

            if (liderTexto !== '' && idLiderHidden && !idLiderHidden.value.trim()) {
                e.preventDefault();
                alert('Debes seleccionar el líder de la lista desplegable (no solo escribir el nombre).');
                if (liderInput) liderInput.focus();
                return;
            }

            const idAnfitrionHidden = document.getElementById('id_anfitrion');
            const anfitrionTexto = (anfitrionInput ? anfitrionInput.value.trim() : '');
            const idAnfitrionInicial = idAnfitrionHidden ? String(idAnfitrionHidden.getAttribute('data-inicial') || '').trim() : '';

            if (anfitrionTexto === '' && idAnfitrionHidden) {
                idAnfitrionHidden.value = '';
            } else if (anfitrionTexto !== '' && idAnfitrionHidden && !idAnfitrionHidden.value.trim()) {
                e.preventDefault();
                alert('Debes seleccionar el anfitrión de la lista desplegable (no solo escribir el nombre).');
                if (anfitrionInput) anfitrionInput.focus();
                return;
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.autocomplete-container')) {
            closeAllResults();
        }
    });
});
</script>

<?php include VIEWS . '/layout/footer.php'; ?>
