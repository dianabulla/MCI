<?php include VIEWS . '/layout/header.php'; ?>
<?php
require_once APP . '/Helpers/DashboardSelector.php';

$procesoGanar = $proceso_ganar ?? [
    'Ganar' => 0,
    'Consolidar' => 0,
    'Discipular' => 0,
    'Enviar' => 0,
    'Sin_Proceso' => 0,
    'Total' => 0
];

$resumenOrigen = $resumen_origen_ganados ?? [
    'Ganados_Celula' => 0,
    'Ganados_Iglesia' => 0,
    'Ganados_Domingo' => 0,
    'Ganados_Somos_Uno' => 0,
    'Ganados_Otros' => 0,
    'Total' => 0
];

$tarjetasUniversidadVida = $tarjetas_universidad_vida ?? [
    'total' => 0,
    'celula' => 0,
    'iglesia' => 0,
    'otros' => 0,
];

$almasPorEdades = $almas_por_edades ?? [
    'Kids' => 0,
    'Teens' => 0,
    'Rocas' => 0,
    'Jovenes' => 0,
    'Adultos' => 0,
    'Adultos_Mayores' => 0,
    'Sin_Dato' => 0
];

$sumEsperadas = 0;
$sumReales = 0;
foreach (($asistencia_celulas ?? []) as $filaCelula) {
    $sumEsperadas += (int)($filaCelula['Asistencias_Esperadas'] ?? 0);
    $sumReales += (int)($filaCelula['Asistencias_Reales'] ?? 0);
}
$promedioAsistencia = $sumEsperadas > 0 ? round(($sumReales / $sumEsperadas) * 100, 1) : 0;

$cumplimientoMetas = $cumplimiento_metas ?? [
    'titulo' => 'GANAR',
    'inicio' => '',
    'fin' => '',
    'meses' => [],
    'rows' => [],
    'totales' => ['meta' => 0, 'pendiente' => 0, 'ganados' => 0, 'meses' => []]
];

$indicadoresCelulas = $indicadores_celulas ?? [
    'semestre' => ['inicio' => '', 'fin' => ''],
    'totales' => [
        'total_celulas' => 0,
        'nuevas_semestre' => 0,
        'cerradas_semestre' => 0,
        'reportadas_semana' => 0,
        'no_reportadas_semana' => 0,
        'entregaron_sobre_sin_reportar' => 0,
        'reportaron_sin_entregar_sobre' => 0,
    ],
    'por_ministerio' => [],
    'por_red' => []
];

$tablaAperturasCelulas = $tabla_aperturas_celulas ?? [
    'anio' => (int)date('Y'),
    'meses' => [
        1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
        7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
    ],
    'rows' => [],
    'totales' => ['meses' => array_fill(1, 12, 0), 's1' => 0, 's2' => 0, 'anual' => 0],
    'detalle_lideres' => []
];

$tablaGanarMinisterio = $tabla_ganar_ministerio ?? [
    'anio' => (int)date('Y'),
    'meses' => [
        1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
        7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
    ],
    'rows' => [],
    'totales' => ['meses' => array_fill(1, 12, 0), 's1' => 0, 's2' => 0, 'anual' => 0],
    'detalle_lideres' => []
];
$tablaSeguimientoLideresCelula = $tabla_seguimiento_lideres_celula ?? [];
$tablaEstadoSemanalCelulas = $tabla_estado_semanal_celulas ?? [];
$tablaLideresPorRedTipo = $tabla_lideres_por_red_tipo ?? [];
$tablaResumenLideresPorRed = $tabla_resumen_lideres_por_red ?? [];
$resumenSemanasMinisterioRed = $resumen_semanas_ministerio_red ?? [];

$normalizarNombreRed = static function($valor) {
    $texto = trim((string)$valor);
    if ($texto === '') {
        return 'Sin red';
    }

    $reemplazos = [
        'j??venes' => 'Jóvenes',
        'j?venes' => 'Jóvenes',
        'jÃ³venes' => 'Jóvenes',
    ];

    $textoLower = strtolower($texto);
    if (isset($reemplazos[$textoLower])) {
        return $reemplazos[$textoLower];
    }

    return $texto;
};

$ministeriosTablasCelulas = [];
$redesTablasCelulas = [];
$lideresResumenPorRed = [];
$agregarMinisterioTablaCelula = static function($valor) use (&$ministeriosTablasCelulas) {
    $nombre = trim((string)$valor);
    if ($nombre === '') {
        $nombre = 'Sin ministerio';
    }
    $ministeriosTablasCelulas[$nombre] = $nombre;
};

$agregarRedTablaCelula = static function($valor) use (&$redesTablasCelulas) {
    $nombre = trim((string)$valor);
    if ($nombre === '') {
        $nombre = 'Sin red';
    }
    $redesTablasCelulas[$nombre] = $nombre;
};

foreach ($tablaSeguimientoLideresCelula as $filaSeguimiento) {
    $agregarMinisterioTablaCelula($filaSeguimiento['ministerio'] ?? '');
    $agregarRedTablaCelula($filaSeguimiento['red'] ?? '');
}

foreach ($tablaEstadoSemanalCelulas as $filaEstado) {
    $agregarMinisterioTablaCelula($filaEstado['ministerio'] ?? '');
    $agregarRedTablaCelula($filaEstado['red'] ?? '');
}

foreach ($tablaLideresPorRedTipo as $filaRedTipo) {
    $agregarMinisterioTablaCelula($filaRedTipo['ministerio'] ?? '');
    $agregarRedTablaCelula($filaRedTipo['red'] ?? '');
    $nombreLiderResumen = trim((string)($filaRedTipo['lider'] ?? ''));
    if ($nombreLiderResumen === '') {
        $nombreLiderResumen = 'Sin líder';
    }
    $lideresResumenPorRed[$nombreLiderResumen] = $nombreLiderResumen;
}

natcasesort($ministeriosTablasCelulas);
$ministeriosTablasCelulas = array_values($ministeriosTablasCelulas);

natcasesort($redesTablasCelulas);
$redesTablasCelulas = array_values($redesTablasCelulas);

natcasesort($lideresResumenPorRed);
$lideresResumenPorRed = array_values($lideresResumenPorRed);

$reporteGanadosFinSemanaAnterior = $reporte_ganados_fin_semana_anterior ?? [
    'inicio' => '',
    'fin' => '',
    'rows' => [],
    'totales' => ['ganados' => 0, 'asignados' => 0, 'por_verificar' => 0, 'total_domingo' => 0],
    'invitadores' => [],
    'arbol_lideres_12' => [],
    'personas' => [],
    'texto' => ''
];

$reporteEscaleraMesActual = $reporte_escalera_mes_actual ?? [
    'inicio' => date('Y-m-01'),
    'fin' => date('Y-m-t'),
    'mes_label' => date('F Y'),
    'total_personas_mes' => 0,
    'totales_etapa' => [
        'Ganar' => 0,
        'Consolidar' => 0,
        'Discipular' => 0,
        'Enviar' => 0,
        'sin_etapa' => 0,
    ],
    'peldaños' => [
        'Ganar' => [
            'Primer contacto' => 0,
            'Asignacion a lideres y ministerio' => 0,
            'Fonovisita' => 0,
            'Visita' => 0,
            'Asignacion a una celula' => 0,
            'No se dispone' => 0,
        ],
        'Consolidar' => [
            'Universidad de la vida' => 0,
            'Encuentro' => 0,
            'Bautismo' => 0,
        ],
        'Discipular' => [
            'Capacitacion destino nivel 1' => 0,
            'Capacitacion destino nivel 2' => 0,
            'Capacitacion destino nivel 3' => 0,
        ],
        'Enviar' => [
            'Celula' => 0,
        ],
    ],
];

$reporteEscuelasUv = $reporte_escuelas_uv ?? ['total' => 0, 'rows' => []];
$resumenEscuelasInscripciones = $resumen_escuelas_inscripciones ?? [
    'total' => 0,
    'universidad_vida' => 0,
    'encuentro' => 0,
    'bautismo' => 0,
    'capacitacion_destino' => 0,
    'otros' => 0,
];
$escuelasTotalRegistroPublico = (int)($resumenEscuelasInscripciones['total'] ?? 0);
$escuelasTotalOtraTabla = (int)($reporteEscuelasUv['total'] ?? 0);
$escuelasTotalGeneral = $escuelasTotalRegistroPublico + $escuelasTotalOtraTabla;
$escuelasTotalConsolidar =
    (int)($resumenEscuelasInscripciones['universidad_vida'] ?? 0)
    + (int)($resumenEscuelasInscripciones['encuentro'] ?? 0)
    + (int)($resumenEscuelasInscripciones['bautismo'] ?? 0);
$escuelasTotalDiscipular = (int)($resumenEscuelasInscripciones['capacitacion_destino'] ?? 0);
$inscripcionesEscuelas = $inscripciones_escuelas ?? [];
$tablaEscuelasUvMinisterioGenero = $tabla_escuelas_uv_ministerio_genero ?? [];
$inscripcionesEscuelasJson = json_encode($inscripcionesEscuelas, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
if ($inscripcionesEscuelasJson === false) {
    $inscripcionesEscuelasJson = '[]';
}
$filtroEscuelaPrograma = (string)($filtro_escuela_programa ?? '');
$filtroEscuelaBuscar = (string)($filtro_escuela_buscar ?? '');

$tipoReporte = (string)($tipo_reporte ?? 'personas');
if (!in_array($tipoReporte, ['personas', 'celulas', 'escuelas'], true)) {
    $tipoReporte = 'personas';
}
$ministeriosDisponibles = (array)($ministerios_disponibles ?? []);
$filtroMinisterioSeleccionado = (string)($filtro_ministerio ?? '');
$nombreMinisterioFiltroCelulas = '';
if ($filtroMinisterioSeleccionado !== '') {
    foreach ($ministeriosDisponibles as $ministerioOptNombre) {
        if ((string)($ministerioOptNombre['Id_Ministerio'] ?? '') === $filtroMinisterioSeleccionado) {
            $nombreMinisterioFiltroCelulas = trim((string)($ministerioOptNombre['Nombre_Ministerio'] ?? ''));
            break;
        }
    }
}
$optionMinisterioTablaSelected = static function ($nombreOpcion) use ($nombreMinisterioFiltroCelulas) {
    return $nombreMinisterioFiltroCelulas !== ''
        && strcasecmp(trim((string)$nombreOpcion), $nombreMinisterioFiltroCelulas) === 0;
};
$esReportePersonas = $tipoReporte === 'personas';
$esReporteCelulas = $tipoReporte === 'celulas';
$esReporteEscuelas = $tipoReporte === 'escuelas';

$tituloReporte = 'Dasboart';
$escalaGanar = (string)($escala_ganar ?? 'semanal');
$ganarLabel = (string)($ganar_label ?? 'Semanal');
$ganarInicio = (string)($ganar_inicio ?? $fecha_inicio ?? '');
$ganarFin = (string)($ganar_fin ?? $fecha_fin ?? '');
$fechaInicioFiltro = (string)($fecha_inicio_filtro ?? '');
$fechaFinFiltro = (string)($fecha_fin_filtro ?? '');
$semanaVencidaPorDefecto = !empty($semana_vencida_por_defecto);
$mesEscaleraSeleccionado = (string)($mes_escalera ?? date('Y-m'));
$mesEscaleraLabel = trim((string)($reporteEscaleraMesActual['mes_label'] ?? ''));
if ($mesEscaleraLabel === '') {
    $mesEscaleraLabel = $mesEscaleraSeleccionado;
}

$filtroMesMeta = (string)($filtro_mes_meta ?? '');
$mesesTabla = $cumplimientoMetas['meses'] ?? [];
if ($filtroMesMeta !== '' && $filtroMesMeta !== 'all') {
    $mesesTabla = array_values(array_filter($mesesTabla, static function($mes) use ($filtroMesMeta) {
        return (string)($mes['key'] ?? '') === $filtroMesMeta;
    }));
}

$tablaEsCompacta = $filtroMesMeta !== 'all';

$parametrosReporteActual = [
    'url' => 'reportes',
    'tipo' => $tipoReporte,
    'escala_ganar' => $escalaGanar,
    'fecha_referencia' => (string)$fecha_referencia,
    'ministerio' => (string)$filtro_ministerio,
    'lider' => (string)$filtro_lider,
    'celula' => (string)$filtro_celula,
    'mes_meta' => (string)$filtroMesMeta,
    'mes_escalera' => (string)$mesEscaleraSeleccionado
];

$buildReporteUrl = static function(array $overrides = [], array $exclude = []) use ($parametrosReporteActual) {
    $params = array_merge($parametrosReporteActual, $overrides);
    foreach ($exclude as $key) {
        unset($params[$key]);
    }

    return PUBLIC_URL . 'index.php?' . http_build_query($params);
};

$retornoReporteUrl = $buildReporteUrl();

$anioMinisterialTablas = (int)($anio_ministerial_tablas ?? date('Y'));
$tablasMinisterial = $tablas_ministerial ?? [];
$detallesTablasMinisterial = $detalles_tablas_ministerial ?? [];
$tablaGananciaMinisterial = $tabla_ganancia_ministerial ?? [];
$detallesGananciaMinisterial = $detalles_ganancia_ministerial ?? [];

$diasSemanaEs = [
    0 => 'dom',
    1 => 'lun',
    2 => 'mar',
    3 => 'mié',
    4 => 'jue',
    5 => 'vie',
    6 => 'sáb'
];
$mesesEs = [
    1 => 'ene',
    2 => 'feb',
    3 => 'mar',
    4 => 'abr',
    5 => 'may',
    6 => 'jun',
    7 => 'jul',
    8 => 'ago',
    9 => 'sep',
    10 => 'oct',
    11 => 'nov',
    12 => 'dic'
];
$fechaBadgeReporte = ($diasSemanaEs[(int)date('w')] ?? '') . ', ' . date('j') . ' ' . ($mesesEs[(int)date('n')] ?? '');

$renderTablaGananciaMinisterial = static function(array $tabla, int $anio) {
    $rows = $tabla['rows'] ?? [];
    $meses = $tabla['meses'] ?? [];
    $totales = $tabla['totales'] ?? [];
    if (empty($rows)) {
        echo '<div class="card report-card" style="margin-bottom:22px;"><div class="report-empty-state">Sin datos para la tabla de ganancia por ministerio.</div></div>';
        return;
    }
    $tooltipsSiglas = [
        'G.C' => 'Ganados en célula',
        'G.I' => 'Ganados en iglesia',
        'F.V' => 'Fonovisitas',
        'V' => 'Visitas',
    ];
    ?>
    <div class="card report-card report-metas-card" style="margin-bottom: 22px;">
        <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:10px;">
            <div>
                <h3 style="margin-bottom:4px;">Ganancia de almas por ministerio (<?= $anio ?>)</h3>
                <small style="color:#60708a;">Meses por columna: G.C = Ganados Célula, G.I = Ganados Iglesia</small>
            </div>
        </div>
        <div class="table-container reporte-metas-wrap">
            <table class="data-table rpt-ganancia-table">
                <thead>
                    <tr>
                        <th rowspan="2" class="col-num-sm">N°</th>
                        <th rowspan="2" class="col-ministerio">MINISTERIO</th>
                        <?php foreach ($meses as $m => $label): ?>
                            <th colspan="2" class="col-mes-group"><?= htmlspecialchars($label) ?></th>
                        <?php endforeach; ?>
                        <th rowspan="2" class="col-sub col-anual-head">TOTAL</th>
                    </tr>
                    <tr>
                        <?php foreach ($meses as $m => $label): ?>
                            <th class="col-sub" title="<?= htmlspecialchars($tooltipsSiglas['G.C'], ENT_QUOTES, 'UTF-8') ?>">G.C</th>
                            <th class="col-sub" title="<?= htmlspecialchars($tooltipsSiglas['G.I'], ENT_QUOTES, 'UTF-8') ?>">G.I</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $n = 1; foreach ($rows as $row):
                        $ministerio = (string)($row['ministerio'] ?? '');
                    ?>
                    <tr>
                        <td class="col-num-sm"><?= $n++ ?></td>
                        <td class="col-ministerio-label"><?= htmlspecialchars($ministerio) ?></td>
                        <?php foreach ($meses as $m => $label):
                            $vc = (int)($row['meses'][$m]['celula'] ?? 0);
                            $vi = (int)($row['meses'][$m]['iglesia'] ?? 0);
                        ?>
                            <td><?php if ($vc > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="<?= htmlspecialchars($ministerio, ENT_QUOTES) ?>" data-col="celula" data-mes="<?= $m ?>"><?= $vc ?></button><?php else: ?><span class="rpt-cero">0</span><?php endif; ?></td>
                            <td><?php if ($vi > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="<?= htmlspecialchars($ministerio, ENT_QUOTES) ?>" data-col="iglesia" data-mes="<?= $m ?>"><?= $vi ?></button><?php else: ?><span class="rpt-cero">0</span><?php endif; ?></td>
                        <?php endforeach; ?>
                        <?php $at = (int)($row['anual']['total'] ?? 0); ?>
                        <td><?php if ($at > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="<?= htmlspecialchars($ministerio, ENT_QUOTES) ?>" data-col="total" data-mes="0"><?= $at ?></button><?php else: ?><span class="rpt-cero">0</span><?php endif; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="reporte-metas-total-row">
                        <td colspan="2"><strong>TOTAL</strong></td>
                        <?php foreach ($meses as $m => $label):
                            $tc = (int)($totales['meses'][$m]['celula'] ?? 0);
                            $ti = (int)($totales['meses'][$m]['iglesia'] ?? 0);
                        ?>
                            <td><?php if ($tc > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="__todos__" data-col="celula" data-mes="<?= $m ?>"><?= $tc ?></button><?php else: ?>0<?php endif; ?></td>
                            <td><?php if ($ti > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="__todos__" data-col="iglesia" data-mes="<?= $m ?>"><?= $ti ?></button><?php else: ?>0<?php endif; ?></td>
                        <?php endforeach; ?>
                        <?php $tat = (int)($totales['anual']['total'] ?? 0); ?>
                        <td><?php if ($tat > 0): ?><button type="button" class="report-link-button js-open-ganancia-main" data-ministerio="__todos__" data-col="total" data-mes="0"><?= $tat ?></button><?php else: ?>0<?php endif; ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php
};

$renderTablaMinisterial = static function(string $tablaKey, array $tabla, array $headers) {
    $rows = $tabla['rows'] ?? [];
    $totales = $tabla['totales'] ?? [];
    $titulo = $tabla['titulo'] ?? strtoupper($tablaKey);
    $cols = array_keys($headers);
    $tooltipsSiglas = [
        'G.I' => 'Ganados en iglesia',
        'G.C' => 'Ganados en célula',
        'F.V' => 'Fonovisitas',
        'V' => 'Visitas',
        'U.V' => 'Universidad de la Vida',
    ];
    ?>
    <div class="card report-card report-metas-card" style="margin-bottom: 0;">
        <div style="margin-bottom:8px;"><h3 style="margin:0;"><?= htmlspecialchars($titulo) ?></h3></div>
        <div class="table-container reporte-metas-wrap">
            <table class="data-table rpt-min-table">
                <thead>
                    <tr>
                        <th class="col-mes">MES</th>
                        <?php foreach ($headers as $col => $label):
                            $labelTexto = (string)$label;
                            $tooltip = $tooltipsSiglas[$labelTexto] ?? '';
                        ?>
                            <th class="col-num"<?= $tooltip !== '' ? ' title="' . htmlspecialchars($tooltip, ENT_QUOTES, 'UTF-8') . '"' : '' ?>><?= htmlspecialchars($labelTexto) ?></th>
                        <?php endforeach; ?>
                        <th class="col-num">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($m = 1; $m <= 12; $m++): $row = $rows[$m] ?? []; ?>
                        <tr>
                            <td class="col-mes-label"><?= htmlspecialchars((string)($row['mes'] ?? '')) ?></td>
                            <?php foreach ($cols as $col): $val = (int)($row[$col] ?? 0); ?>
                                <td><?php if ($val > 0): ?><button type="button" class="report-link-button js-open-ministerial" data-tabla="<?= htmlspecialchars($tablaKey, ENT_QUOTES) ?>" data-col="<?= htmlspecialchars($col, ENT_QUOTES) ?>" data-mes="<?= $m ?>"><?= $val ?></button><?php else: ?><span class="rpt-cero">&#8212;</span><?php endif; ?></td>
                            <?php endforeach; ?>
                            <?php $total = (int)($row['total'] ?? 0); ?>
                            <td><?php if ($total > 0): ?><button type="button" class="report-link-button js-open-ministerial" data-tabla="<?= htmlspecialchars($tablaKey, ENT_QUOTES) ?>" data-col="total" data-mes="<?= $m ?>"><?= $total ?></button><?php else: ?><span class="rpt-cero">&#8212;</span><?php endif; ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr class="reporte-metas-total-row">
                        <td><strong>TOTAL</strong></td>
                        <?php foreach ($cols as $col): $val = (int)($totales[$col] ?? 0); ?>
                            <td><?php if ($val > 0): ?><button type="button" class="report-link-button js-open-ministerial" data-tabla="<?= htmlspecialchars($tablaKey, ENT_QUOTES) ?>" data-col="<?= htmlspecialchars($col, ENT_QUOTES) ?>" data-mes="0"><?= $val ?></button><?php else: ?>&#8212;<?php endif; ?></td>
                        <?php endforeach; ?>
                        <?php $totTotal = (int)($totales['total'] ?? 0); ?>
                        <td><?php if ($totTotal > 0): ?><button type="button" class="report-link-button js-open-ministerial" data-tabla="<?= htmlspecialchars($tablaKey, ENT_QUOTES) ?>" data-col="total" data-mes="0"><?= $totTotal ?></button><?php else: ?>&#8212;<?php endif; ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php
};

?>

<?php if (!empty($esReporteCelulas)): ?>
<div class="celulas-volver-row">
    <a class="celulas-volver" href="<?= PUBLIC_URL ?>?url=celulas"><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al listado</a>
</div>
<?php endif; ?>

<div class="page-header report-page-header report-shell-head">
    <div>
        <h2><?= $esReporteCelulas ? 'Dashboard · Células' : 'Reportes' ?></h2>
        <small class="report-shell-subtitle"><?= htmlspecialchars($tituloReporte) ?> · Vista tipo panel</small>
    </div>

    <div class="report-shell-actions" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
        <?php if ($esReporteCelulas): ?>
            <?php
            DashboardSelector::incluirPartial([
                'activo' => 'celulas',
                'params' => [
                    'ministerio' => (string)($filtro_ministerio ?? ''),
                    'lider' => (string)($filtro_lider ?? ''),
                ],
            ]);
            ?>
        <?php endif; ?>
        <span class="report-shell-date"><?= htmlspecialchars($fechaBadgeReporte) ?></span>
    </div>

</div>

<?php if (!$esReporteCelulas): ?>
<div class="report-top-strip" id="reportTopStrip" style="margin-bottom: 14px;">
    <button type="button" class="report-top-strip-tab" data-mode="resumen">Ver reporte</button>
    <button type="button" class="report-top-strip-tab" data-mode="tablas">Ver tablas</button>
</div>
<?php endif; ?>

<div class="card report-card report-toolbar-card" style="margin-bottom: 18px; padding: 14px;">
    <div class="report-toolbar-actions" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <?php if (!$esReporteCelulas): ?>
            <?php
            DashboardSelector::incluirPartial([
                'activo' => DashboardSelector::detectarActivo(),
                'params' => [
                    'ministerio' => (string)($filtro_ministerio ?? ''),
                    'lider' => (string)($filtro_lider ?? ''),
                ],
            ]);
            ?>
        <?php endif; ?>
        <a href="<?= PUBLIC_URL ?>index.php?url=reportes&tipo=<?= urlencode($tipoReporte) ?>" class="report-icon-btn" title="Refrescar">☁</a>
    </div>
</div>

<div class="card report-card report-filters-card" style="margin-bottom: 22px;">
    <form method="GET" action="<?= PUBLIC_URL ?>index.php" class="filters-inline report-compact-form" style="padding: 18px;">
        <input type="hidden" name="url" value="reportes">
        <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipoReporte) ?>">
        <?php if ($esReporteCelulas): ?>
            <?php if (!empty($cel_filtro_desde)): ?>
                <input type="hidden" name="cel_desde" value="<?= htmlspecialchars((string)$cel_filtro_desde) ?>">
            <?php endif; ?>
            <?php if (!empty($cel_filtro_hasta)): ?>
                <input type="hidden" name="cel_hasta" value="<?= htmlspecialchars((string)$cel_filtro_hasta) ?>">
            <?php endif; ?>
        <?php endif; ?>

        <div class="form-group report-date-group" style="margin: 0;">
            <label for="fecha_referencia">Semana a consultar (lun. a dom.)</label>
            <input type="date" id="fecha_referencia" name="fecha_referencia" class="form-control" value="<?= htmlspecialchars((string)$fecha_referencia) ?>" required>
            <small style="color:#637087;">
                Rango aplicado: <?= date('d/m/Y', strtotime($fecha_inicio)) ?> – <?= date('d/m/Y', strtotime($fecha_fin)) ?> (lun. a dom. según el día elegido).
                <?php if ($esReporteCelulas && !empty($semanaVencidaPorDefecto)): ?>
                    Por defecto se consulta la <strong>semana vencida</strong> (lunes a domingo anterior), no la semana en curso.
                <?php endif; ?>
            </small>
        </div>

        <?php if ($esReporteCelulas): ?>
        <div class="form-group" style="margin: 0; min-width: 220px;">
            <label for="filtro_ministerio_celulas">Ministerio</label>
            <select id="filtro_ministerio_celulas" name="ministerio" class="form-control" onchange="this.form.submit()">
                <option value="">Todos</option>
                <?php foreach ($ministeriosDisponibles as $ministerioOpt): ?>
                    <?php
                    $idMinisterioOpt = (string)($ministerioOpt['Id_Ministerio'] ?? '');
                    $nombreMinisterioOpt = (string)($ministerioOpt['Nombre_Ministerio'] ?? 'Sin ministerio');
                    ?>
                    <option value="<?= htmlspecialchars($idMinisterioOpt) ?>" <?= $filtroMinisterioSeleccionado === $idMinisterioOpt ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nombreMinisterioOpt) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="filters-actions">
            <button type="submit" class="btn btn-primary">Aplicar</button>
            <a href="<?= PUBLIC_URL ?>index.php?url=reportes&tipo=<?= urlencode($tipoReporte) ?>" class="btn btn-secondary">Resetear</a>
        </div>
    </form>
</div>

<?php if ($esReporteCelulas): ?>
<?php
$tablaOperativaFormUrl = 'reportes';
$anio = (int)($anio_reporte_celulas ?? date('Y'));
$filtroMinisterio = (string)($filtro_ministerio ?? '');
$filtroLider = (string)($filtro_lider ?? '');
$celFiltroDesde = (string)($cel_filtro_desde ?? '');
$celFiltroHasta = (string)($cel_filtro_hasta ?? '');
$reporteCelulasPorLider = $reporte_celulas_por_lider ?? ['grupos' => [], 'totales' => [], 'fecha_desde' => '', 'fecha_hasta' => ''];
$tablaOperativaHiddenExtras = ['tipo' => 'celulas'];
if (!empty($fecha_referencia)) {
    $tablaOperativaHiddenExtras['fecha_referencia'] = (string)$fecha_referencia;
}
$exportCelulasPorLiderUrl = PUBLIC_URL . 'index.php?url=reportes/dashboard-ganar/exportar-celulas-lider&anio=' . $anio;
if ($filtroMinisterio !== '') {
    $exportCelulasPorLiderUrl .= '&ministerio=' . urlencode($filtroMinisterio);
}
if ($filtroLider !== '') {
    $exportCelulasPorLiderUrl .= '&lider=' . urlencode($filtroLider);
}
if ($celFiltroDesde !== '') {
    $exportCelulasPorLiderUrl .= '&cel_desde=' . urlencode($celFiltroDesde);
}
if ($celFiltroHasta !== '') {
    $exportCelulasPorLiderUrl .= '&cel_hasta=' . urlencode($celFiltroHasta);
}
$celFiltroResetUrl = PUBLIC_URL . 'index.php?url=reportes&tipo=celulas';
if ($filtroMinisterio !== '') {
    $celFiltroResetUrl .= '&ministerio=' . urlencode($filtroMinisterio);
}
if ($filtroLider !== '') {
    $celFiltroResetUrl .= '&lider=' . urlencode($filtroLider);
}
if (!empty($fecha_referencia)) {
    $celFiltroResetUrl .= '&fecha_referencia=' . urlencode((string)$fecha_referencia);
}
include VIEWS . '/reportes/partials/tabla_operativa_celulas.php';
?>

<div id="reporteCelulasAperturas" class="card report-card report-metas-card" style="margin-bottom: 22px;">
    <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:10px;">
        <div>
            <h3 style="margin-bottom:4px;">Células abiertas por ministerio (<?= (int)($tablaAperturasCelulas['anio'] ?? date('Y')) ?>)</h3>
            <small style="color:#60708a;">Mes a mes con acumulados por semestre y total anual</small>
        </div>
        <?php if (!empty($tablaAperturasCelulas['rows'])): ?>
            <button type="button" class="btn btn-secondary btn-sm js-export-tabla-celulas-imagen" data-tabla-id="tablaCelulasAbiertasMinisterio" data-export-title="Células abiertas por ministerio">Descargar tabla como imagen</button>
        <?php endif; ?>
    </div>

    <?php if (!empty($tablaAperturasCelulas['rows'])): ?>
        <div class="table-container table-container--always-visible reporte-metas-wrap">
            <table class="data-table reporte-metas-table reporte-celulas-abiertas-table" id="tablaCelulasAbiertasMinisterio">
                <thead>
                    <tr>
                        <th rowspan="2" style="width:48px;">N°</th>
                        <th rowspan="2" style="width:240px;">MINISTERIO</th>
                        <th colspan="12">MESES</th>
                        <th rowspan="2" style="width:70px;">S1</th>
                        <th rowspan="2" style="width:70px;">S2</th>
                        <th rowspan="2" style="width:76px;">AÑO</th>
                    </tr>
                    <tr>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <th><?= htmlspecialchars((string)($tablaAperturasCelulas['meses'][$m] ?? '')) ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $nroCel = 1; ?>
                    <?php foreach (($tablaAperturasCelulas['rows'] ?? []) as $row): ?>
                        <tr data-row-type="dato" data-ministerio="<?= htmlspecialchars((string)($row['ministerio'] ?? 'Sin ministerio'), ENT_QUOTES, 'UTF-8') ?>">
                            <td><?= $nroCel++ ?></td>
                            <td>
                                <button type="button" class="report-link-button js-ministerio-celula" data-ministerio="<?= htmlspecialchars((string)($row['ministerio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars((string)($row['ministerio'] ?? 'Sin ministerio')) ?>
                                </button>
                            </td>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <td><?= (int)($row['meses'][$m] ?? 0) ?></td>
                            <?php endfor; ?>
                            <td><strong><?= (int)($row['s1'] ?? 0) ?></strong></td>
                            <td><strong><?= (int)($row['s2'] ?? 0) ?></strong></td>
                            <td><strong><?= (int)($row['anual'] ?? 0) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="reporte-metas-total-row">
                        <td colspan="2"><strong>TOTAL</strong></td>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <td><strong><?= (int)($tablaAperturasCelulas['totales']['meses'][$m] ?? 0) ?></strong></td>
                        <?php endfor; ?>
                        <td><strong><?= (int)($tablaAperturasCelulas['totales']['s1'] ?? 0) ?></strong></td>
                        <td><strong><?= (int)($tablaAperturasCelulas['totales']['s2'] ?? 0) ?></strong></td>
                        <td><strong><?= (int)($tablaAperturasCelulas['totales']['anual'] ?? 0) ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="report-empty-state">
            Sin aperturas registradas para este año.
            <br>
            <small>Tip: este cuadro usa la fecha de apertura de cada célula.</small>
        </div>
    <?php endif; ?>

    <div id="detalleMinisterioCelulas" class="report-subpanel" style="display:none; margin-top:12px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
            <h4 id="detalleMinisterioCelulasTitulo" style="margin:0;">Líderes con aperturas</h4>
            <button type="button" id="detalleMinisterioCelulasCerrar" class="btn btn-secondary btn-sm">Cerrar</button>
        </div>
        <small style="display:block; color:#60708a; margin-bottom:8px;">Asistentes = miembros activos de las células que abrió (sin contar al líder). Nuevas = personas con casilla Nuevo.</small>
        <div class="table-container table-container--always-visible">
            <table class="data-table data-table--compacta-celula">
                <thead>
                    <tr>
                        <th>Líder</th>
                        <th style="width:120px;">Células abiertas</th>
                        <th style="width:120px;">Asistentes</th>
                        <th style="width:120px;">Nuevas</th>
                    </tr>
                </thead>
                <tbody id="detalleMinisterioCelulasBody"></tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<div id="reportesVisualContainer">

<?php if ($esReportePersonas): ?>
<div class="card report-card report-chart-context" style="margin-bottom: 12px; padding: 12px 14px;">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div>
            <strong><?= htmlspecialchars($ganarLabel) ?></strong>
            <span style="color:#64748b;">(<?= htmlspecialchars($ganarInicio) ?> a <?= htmlspecialchars($ganarFin) ?>)</span>
        </div>
        <form method="GET" action="<?= PUBLIC_URL ?>index.php" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap;">
            <input type="hidden" name="url" value="reportes">
            <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipoReporte) ?>">
            <input type="hidden" name="escala_ganar" value="<?= htmlspecialchars((string)$escalaGanar) ?>">
            <input type="hidden" name="fecha_referencia" value="<?= htmlspecialchars((string)$fecha_referencia) ?>">
            <input type="hidden" name="lider" value="<?= htmlspecialchars((string)$filtro_lider) ?>">
            <input type="hidden" name="celula" value="<?= htmlspecialchars((string)$filtro_celula) ?>">
            <input type="hidden" name="mes_meta" value="<?= htmlspecialchars((string)$filtroMesMeta) ?>">
            <input type="hidden" name="mes_escalera" value="<?= htmlspecialchars((string)$mesEscaleraSeleccionado) ?>">
            <div class="form-group" style="margin:0;min-width:260px;">
                <label for="filtroMinisterioTarjetas" style="margin:0 0 4px 0;font-size:12px;color:#637087;">Ver tarjetas por ministerio</label>
                <select id="filtroMinisterioTarjetas" name="ministerio" class="form-control" onchange="this.form.submit()">
                    <option value="">Todos los ministerios</option>
                    <?php foreach ($ministeriosDisponibles as $ministerioOpt): ?>
                        <?php
                        $idMinisterioOpt = (string)($ministerioOpt['Id_Ministerio'] ?? '');
                        $nombreMinisterioOpt = (string)($ministerioOpt['Nombre_Ministerio'] ?? 'Sin ministerio');
                        ?>
                        <option value="<?= htmlspecialchars($idMinisterioOpt) ?>" <?= $filtroMinisterioSeleccionado === $idMinisterioOpt ? 'selected' : '' ?>>
                            <?= htmlspecialchars($nombreMinisterioOpt) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <a href="<?= htmlspecialchars($buildReporteUrl(['ministerio' => '', 'lider' => ''])) ?>" class="btn btn-secondary" style="height:38px;">Limpiar</a>
        </form>
    </div>
</div>

<div class="report-kpi-grid report-kpi-grid--ganar report-chart-context" style="margin-bottom: 18px;">
    <button type="button" class="report-kpi-card report-kpi-button kpi-celula js-kpi-detalle" data-origen="celula">
        <div class="report-kpi-icon">👤</div>
        <div class="report-kpi-label">Ganados en célula</div>
        <div class="report-kpi-value"><?= (int)$resumenOrigen['Ganados_Celula'] ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-domingo js-kpi-detalle" data-origen="iglesia">
        <div class="report-kpi-icon">✅</div>
        <div class="report-kpi-label">Ganados en iglesia</div>
        <div class="report-kpi-value"><?= (int)($resumenOrigen['Ganados_Domingo'] ?? ($resumenOrigen['Ganados_Iglesia'] ?? 0)) ?></div>
        <small style="color:#637087;">Domingo o Iglesia</small>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-somos js-kpi-detalle" data-origen="somos_uno">
        <div class="report-kpi-icon">🤝</div>
        <div class="report-kpi-label">Somos Uno</div>
        <div class="report-kpi-value"><?= (int)($resumenOrigen['Ganados_Somos_Uno'] ?? 0) ?></div>
        <small style="color:#637087;">Origen Somos Uno</small>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-otros js-kpi-detalle" data-origen="otros">
        <div class="report-kpi-icon">•</div>
        <div class="report-kpi-label">Otros</div>
        <div class="report-kpi-value"><?= (int)($resumenOrigen['Ganados_Otros'] ?? 0) ?></div>
        <small style="color:#637087;">Origen Otros y los demás de ese grupo</small>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-asistencia js-kpi-detalle" data-origen="asignados">
        <div class="report-kpi-icon">📌</div>
        <div class="report-kpi-label">Asignados</div>
        <div class="report-kpi-value"><?= (int)($resumenOrigen['Asignados'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-escalera js-kpi-detalle" data-origen="todos">
        <div class="report-kpi-icon">📊</div>
        <div class="report-kpi-label">Total ganados (semana consultada)</div>
        <div class="report-kpi-value"><?= (int)($resumenOrigen['Total'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-celula js-kpi-detalle" data-origen="hombres_anio">
        <div class="report-kpi-icon">👨</div>
        <div class="report-kpi-label">Ganados en el año (Hombres)</div>
        <div class="report-kpi-value"><?= (int)($ganar_anio_hombres ?? 0) ?></div>
        <small style="color:#637087;">Año <?= (int)($ganar_anio_referencia ?? date('Y')) ?></small>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button kpi-domingo js-kpi-detalle" data-origen="mujeres_anio">
        <div class="report-kpi-icon">👩</div>
        <div class="report-kpi-label">Ganados en el año (Mujeres)</div>
        <div class="report-kpi-value"><?= (int)($ganar_anio_mujeres ?? 0) ?></div>
        <small style="color:#637087;">Año <?= (int)($ganar_anio_referencia ?? date('Y')) ?></small>
    </button>
</div>

<?php if ((int)($ganar_anio_sin_genero ?? 0) > 0): ?>
<div style="margin:-6px 0 14px 0; font-size:.82rem; color:#9a6700; background:#fff8e1; border:1px solid #f5d58c; border-radius:8px; padding:8px 10px;">
    Nota: hay <?= (int)($ganar_anio_sin_genero ?? 0) ?> ganados del año sin género clasificado. Por eso Hombres + Mujeres puede no coincidir con el total anual de tablas.
</div>
<?php endif; ?>

<div class="card report-card report-chart-only" style="margin-bottom: 22px;">
    <h3>Resumen de Ganar</h3>
    <div id="chartResumenGanar"></div>
</div>

<div id="reporteDetalleModal" class="celula-modal" aria-hidden="true">
    <div class="celula-modal__overlay" data-reporte-close="1"></div>
    <div class="celula-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="reporteDetalleModalTitle">
        <div class="celula-modal__header">
            <h3 id="reporteDetalleModalTitle" class="celula-modal__title">Detalle del reporte</h3>
            <button type="button" class="celula-modal__close" data-reporte-close="1" aria-label="Cerrar">×</button>
        </div>
        <div class="celula-modal__body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:8px;margin-bottom:10px;align-items:end;">
                <div>
                    <label for="reporteDetalleFiltroTexto" style="font-size:12px;color:#60708a;">Buscar</label>
                    <input type="text" id="reporteDetalleFiltroTexto" class="form-control" placeholder="Nombre, líder, célula...">
                </div>
                <div>
                    <label for="reporteDetalleFiltroMinisterio" style="font-size:12px;color:#60708a;">Ministerio</label>
                    <select id="reporteDetalleFiltroMinisterio" class="form-control">
                        <option value="">Todos</option>
                    </select>
                </div>
                <div>
                    <label for="reporteDetalleFiltroProceso" style="font-size:12px;color:#60708a;">Proceso</label>
                    <select id="reporteDetalleFiltroProceso" class="form-control">
                        <option value="">Todos</option>
                    </select>
                </div>
                <div>
                    <button type="button" id="reporteDetalleFiltroReset" class="btn btn-secondary" style="height:38px;">Limpiar filtros</button>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table data-table--compacta-celula">
                    <thead>
                        <tr>
                            <th>Persona</th>
                            <th>Líder</th>
                            <th>Célula</th>
                            <th>Ministerio</th>
                            <th>Proceso</th>
                            <th>Fecha registro</th>
                        </tr>
                    </thead>
                    <tbody id="reporteDetalleModalBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card report-card" style="margin-bottom: 22px;">
    <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:10px;">
        <div>
            <h3 style="margin-bottom:4px;">Reporte de Ganados del fin de semana anterior</h3>
            <small style="color:#60708a;">Fin de semana (vie–dom): <?= htmlspecialchars((string)($reporteGanadosFinSemanaAnterior['inicio'] ?? '')) ?> a <?= htmlspecialchars((string)($reporteGanadosFinSemanaAnterior['fin'] ?? '')) ?></small>
        </div>
        <button type="button" id="toggleGanadosSemanaAnteriorBtn" class="btn btn-secondary">Ocultar detalle</button>
    </div>

    <div id="reporteGanadosSemanaAnteriorDetalle" style="display:block;">
        <div class="rpt-ganados-semana-filtros" role="group" aria-label="Filtrar ganados por género">
            <button type="button" class="rpt-ganados-filtro is-active" data-genero="todos">Todos</button>
            <button type="button" class="rpt-ganados-filtro" data-genero="hombres">Red Hombres</button>
            <button type="button" class="rpt-ganados-filtro" data-genero="mujeres">Red Mujeres</button>
        </div>
        <p class="rpt-ganados-semana-ayuda">Cada fila es un líder de 12 (red hombres o red mujeres del ministerio). Pulsa para desplegar los sublíderes que ganaron ese fin de semana. Se cuentan todos los ganados nuevos registrados viernes a domingo, aunque aún no estén en una célula. Iglesia y célula se muestran por separado según el origen, no según si ya los ubicaron.</p>

        <div class="table-container table-container--always-visible" style="margin-bottom: 12px; display:block;">
            <table class="data-table rpt-ganados-lideres12-table" id="tablaGanadosLideres12Semana">
                <thead>
                    <tr>
                        <th>Líder de 12</th>
                        <th>Ministerio</th>
                        <th>Red</th>
                        <th style="width:80px;">Total</th>
                        <th style="width:90px;">Iglesia</th>
                        <th style="width:90px;">Célula</th>
                    </tr>
                </thead>
                <tbody id="tablaGanadosLideres12SemanaBody">
                    <tr>
                        <td colspan="6" class="text-center">Cargando…</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="ganar-extra-section report-table-only">
<div class="card report-card report-excel-intro" style="margin-bottom: 12px; padding: 12px 14px;">
    <h3 style="margin:0 0 4px 0;">Escalera del Éxito · Ver tablas</h3>
    <small style="color:#61728a;">Formato tipo Excel con acumulados mensuales y totales para GANAR, CONSOLIDAR, DISCIPULAR y ENVIAR.</small>
</div>

<?php $renderTablaGananciaMinisterial($tablaGananciaMinisterial, $anioMinisterialTablas); ?>

<div class="rpt-mini-grid" style="margin-bottom: 22px;">
    <?php
    $headersTablasMinisterial = [
        'ganar' => ['gi' => 'G.I', 'gc' => 'G.C', 'fv' => 'F.V', 'v' => 'V'],
        'consolidar' => ['uv' => 'U.V', 'e' => 'E', 'b' => 'B'],
        'discipular' => ['cdm12' => 'CD-M1-2', 'cdm34' => 'CD-M3-4', 'cdm56' => 'CD-M5-6'],
        'enviar' => ['celulas' => '# CELULAS'],
    ];
    foreach ($headersTablasMinisterial as $keyTabla => $headersTabla) {
        $renderTablaMinisterial($keyTabla, $tablasMinisterial[$keyTabla] ?? [], $headersTabla);
    }
    ?>
</div>
</div>

<div class="card report-card report-chart-only" style="margin-bottom: 22px;">
    <h3>Almas ganadas por ministerio</h3>
    <small style="color:#637087;display:block;margin-bottom:8px;">
        Período: <?= date('d/m/Y', strtotime($ganarInicio ?: $fecha_inicio)) ?> – <?= date('d/m/Y', strtotime($ganarFin ?: $fecha_fin)) ?>
        (<?= htmlspecialchars($ganarLabel) ?>)
    </small>
    <div id="chartAlmasMinisterio"></div>
    <details style="margin-top: 14px;">
        <summary>Ver detalle por ministerio</summary>
        <div class="table-container" style="margin-top: 10px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ministerio</th>
                        <th>Hombres</th>
                        <th>Mujeres</th>
                        <th>Jóvenes H.</th>
                        <th>Jóvenes M.</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($almas_ganadas)): ?>
                        <?php foreach ($almas_ganadas as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['Nombre_Ministerio'] ?? 'Sin ministerio') ?></td>
                                <td><?= (int)($item['Hombres'] ?? 0) ?></td>
                                <td><?= (int)($item['Mujeres'] ?? 0) ?></td>
                                <td><?= (int)($item['Jovenes_Hombres'] ?? 0) ?></td>
                                <td><?= (int)($item['Jovenes_Mujeres'] ?? 0) ?></td>
                                <td><strong><?= (int)($item['Total'] ?? 0) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Sin datos para el rango seleccionado</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>
</div>
</div>
<?php elseif ($esReporteEscuelas): ?>
<div class="card report-card report-chart-context" style="margin-bottom: 12px; padding: 12px 14px;">
    <strong>Escuelas de Formación</strong>
    <span style="color:#64748b;">(vista integrada de reporte)</span>
</div>

<div class="report-kpi-grid report-chart-context" style="margin-bottom: 18px;">
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-celula" data-kpi="consolidar_modulo">
        <div class="report-kpi-icon">🎓</div>
        <div class="report-kpi-label">Universidad de la Vida (Consolidar)</div>
        <div class="report-kpi-value"><?= (int)$escuelasTotalConsolidar ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-asistencia" data-kpi="discipular_modulo">
        <div class="report-kpi-icon">📚</div>
        <div class="report-kpi-label">Capacitación Destino (Discipular)</div>
        <div class="report-kpi-value"><?= (int)$escuelasTotalDiscipular ?></div>
    </button>
</div>

<div class="card report-card report-chart-only" style="margin-bottom: 22px;">
    <h3>Programas de Escuelas de Formación</h3>
    <div id="chartEscuelasProgramas"></div>
</div>

<div id="reporteEscuelasUvPorMinisterio" class="card report-card report-table-only" style="margin-bottom: 22px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
        <h3 style="margin:0;">Universidad de la Vida por ministerio</h3>
        <small style="color:#637087;">Inscritos por género, total y asistencias generales por ministerio</small>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Ministerio</th>
                    <th style="color:#1e4a89;">Inscritos H</th>
                    <th style="color:#8b1c62;">Inscritas M</th>
                    <th style="color:#166534;">Inscritos Total</th>
                    <th style="color:#7c3aed;">Asistencias General</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totInsH = 0;
                $totInsM = 0;
                $totInsT = 0;
                $totAsisGen = 0;
                ?>
                <?php if (!empty($tablaEscuelasUvMinisterioGenero)): ?>
                    <?php foreach ($tablaEscuelasUvMinisterioGenero as $filaUvMin): ?>
                        <?php
                        $insH = (int)($filaUvMin['Inscritos_Hombres'] ?? 0);
                        $insM = (int)($filaUvMin['Inscritos_Mujeres'] ?? 0);
                        $insT = (int)($filaUvMin['Inscritos_Total'] ?? 0);
                        $asisGen = (int)($filaUvMin['Asistieron_Total'] ?? 0);

                        $totInsH += $insH;
                        $totInsM += $insM;
                        $totInsT += $insT;
                        $totAsisGen += $asisGen;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars((string)($filaUvMin['Ministerio'] ?? 'Sin ministerio')) ?></td>
                            <td style="color:#1e4a89;"><strong><?= $insH ?></strong></td>
                            <td style="color:#8b1c62;"><strong><?= $insM ?></strong></td>
                            <td style="color:#166534;"><strong><?= $insT ?></strong></td>
                            <td style="color:#7c3aed;"><strong><?= $asisGen ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="reporte-metas-total-row">
                        <td><strong>TOTAL</strong></td>
                        <td style="color:#1e4a89;"><strong><?= $totInsH ?></strong></td>
                        <td style="color:#8b1c62;"><strong><?= $totInsM ?></strong></td>
                        <td style="color:#166534;"><strong><?= $totInsT ?></strong></td>
                        <td style="color:#7c3aed;"><strong><?= $totAsisGen ?></strong></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay inscripciones de Universidad de la Vida disponibles.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="report-kpi-grid report-kpi-grid--celulas report-chart-context" style="margin-bottom: 18px;">
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-escalera" data-kpi="total_celulas">
        <div class="report-kpi-icon">🏠</div>
        <div class="report-kpi-label">Total de células</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['total_celulas'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-domingo" data-kpi="nuevas_semestre">
        <div class="report-kpi-icon">🆕</div>
        <div class="report-kpi-label">Nuevas en semestre</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['nuevas_semestre'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-celula" data-kpi="cerradas_semestre">
        <div class="report-kpi-icon">⛔</div>
        <div class="report-kpi-label">Cerradas en semestre</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['cerradas_semestre'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-asistencia" data-kpi="reportadas_semana">
        <div class="report-kpi-icon">📋</div>
        <div class="report-kpi-label">Reportadas semana</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['reportadas_semana'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-domingo" data-kpi="no_reportadas_semana">
        <div class="report-kpi-icon">⚠️</div>
        <div class="report-kpi-label">No reportadas semana</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['no_reportadas_semana'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-celula" data-kpi="entregaron_sobre_sin_reportar">
        <div class="report-kpi-icon">💰</div>
        <div class="report-kpi-label">Entregaron sobre sin reportar célula</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['entregaron_sobre_sin_reportar'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-asistencia" data-kpi="reportaron_sin_entregar_sobre">
        <div class="report-kpi-icon">🧾</div>
        <div class="report-kpi-label">Reportaron pero no entregaron sobre</div>
        <div class="report-kpi-value"><?= (int)($indicadoresCelulas['totales']['reportaron_sin_entregar_sobre'] ?? 0) ?></div>
    </button>
    <button type="button" class="report-kpi-card report-kpi-button js-kpi-modal kpi-asistencia" data-kpi="promedio_asistencia">
        <div class="report-kpi-icon">📈</div>
        <div class="report-kpi-label">Promedio asistencia</div>
        <div class="report-kpi-value"><?= $promedioAsistencia ?>%</div>
    </button>
</div>

<div class="card report-card report-chart-context" style="margin-bottom: 22px; padding: 16px;">
    <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:10px;">
        <div>
            <h3 style="margin:0 0 4px;">Semanas sin reportar</h3>
            <small style="color:#64748b;">Solo células con 2 o más semanas sin reportar, cuando ya corresponde hacer seguimiento.</small>
        </div>
        <div class="report-table-filters">
            <label for="reporteCelulasFiltroMinisterioSemanasRed">Ministerio</label>
            <select id="reporteCelulasFiltroMinisterioSemanasRed" class="report-select-ministerio">
                <option value="">Todos</option>
                <?php foreach ($resumenSemanasMinisterioRed as $bloqueMinFiltro): ?>
                    <?php $nombreMinFiltroSem = (string)($bloqueMinFiltro['ministerio'] ?? 'Sin ministerio'); ?>
                    <option value="<?= htmlspecialchars($nombreMinFiltroSem, ENT_QUOTES, 'UTF-8') ?>"<?= $optionMinisterioTablaSelected($nombreMinFiltroSem) ? ' selected' : '' ?>>
                        <?= htmlspecialchars($nombreMinFiltroSem) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($resumenSemanasMinisterioRed)): ?>
                <button type="button" class="btn btn-secondary btn-sm js-export-semanas-sin-reportar" style="margin-top:18px;">Descargar tabla como imagen</button>
            <?php endif; ?>
        </div>
    </div>
    <?php if (!empty($resumenSemanasMinisterioRed)): ?>
    <div class="sem-min-accordion" id="tablaResumenSemanasMinRedBody">
        <?php foreach ($resumenSemanasMinisterioRed as $idxMinSem => $bloqueMin):
            $nombreMinTabla = (string)($bloqueMin['ministerio'] ?? 'Sin ministerio');
            $semaforoMin = (string)($bloqueMin['semaforo'] ?? 'verde');
            $semanasMin = (int)($bloqueMin['semanas_max'] ?? 0);
            $atrasadasMin = (int)($bloqueMin['atrasadas'] ?? 0);
            $celulasAtrasadas = is_array($bloqueMin['celulas_atrasadas'] ?? null) ? $bloqueMin['celulas_atrasadas'] : [];
        ?>
        <div class="sem-min-item" data-row-type="ministerio" data-ministerio="<?= htmlspecialchars($nombreMinTabla, ENT_QUOTES, 'UTF-8') ?>">
            <button type="button" class="sem-min-toggle" data-sem-min-toggle="1" aria-expanded="false">
                <span>
                    <span class="sem-min-chevron">▸</span>
                    <strong><?= htmlspecialchars($nombreMinTabla) ?></strong>
                    <span class="sem-min-meta"><?= $atrasadasMin ?> sin reportar</span>
                </span>
                <span class="seg-cel-badge seg-cel-<?= htmlspecialchars($semaforoMin, ENT_QUOTES, 'UTF-8') ?>"><?= $semanasMin ?> sem.</span>
            </button>
            <div class="sem-min-body">
                <?php if ($celulasAtrasadas === []): ?>
                    <p style="margin:0; padding:10px 12px; color:#64748b;">No hay células sin reportar.</p>
                <?php else: ?>
                <table class="data-table data-table--compacta-celula table-no-card sem-min-subtabla">
                    <thead>
                        <tr>
                            <th>Célula</th>
                            <th>Red</th>
                            <th>Sem. sin reportar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($celulasAtrasadas as $filaCelAtr): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)($filaCelAtr['celula'] ?? 'Sin nombre')) ?></td>
                            <td><?= htmlspecialchars($normalizarNombreRed($filaCelAtr['red'] ?? 'Sin red')) ?></td>
                            <td><span class="seg-cel-badge seg-cel-<?= htmlspecialchars((string)($filaCelAtr['semaforo'] ?? 'verde'), ENT_QUOTES, 'UTF-8') ?>"><?= (int)($filaCelAtr['semanas'] ?? 0) ?> sem.</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <p data-row-type="empty-filtro" class="is-report-row-hidden" hidden style="display:none; margin:8px 0 0; color:#64748b;">No hay filas para el ministerio seleccionado.</p>
    </div>
    <script>
    (function () {
        var list = document.getElementById('tablaResumenSemanasMinRedBody');
        if (!list) return;
        list.addEventListener('click', function (ev) {
            var btn = ev.target.closest('[data-sem-min-toggle="1"]');
            if (!btn || !list.contains(btn)) return;
            ev.preventDefault();
            var item = btn.closest('.sem-min-item');
            if (!item) return;
            var abrir = !item.classList.contains('is-open');
            list.querySelectorAll('.sem-min-item').forEach(function (el) {
                el.classList.remove('is-open');
                var t = el.querySelector('[data-sem-min-toggle="1"]');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
            if (abrir) {
                item.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    })();
    </script>
    <?php else: ?>
        <p style="margin:0; color:#64748b;">No hay células sin reportar con los filtros actuales.</p>
    <?php endif; ?>
</div>

<div class="card report-card report-chart-only" style="margin-bottom: 22px;">
    <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:12px;">
        <h3 style="margin:0;">Indicadores de células</h3>
        <small style="color:#64748b;">Semestre: <?= htmlspecialchars((string)($indicadoresCelulas['semestre']['inicio'] ?? '')) ?> a <?= htmlspecialchars((string)($indicadoresCelulas['semestre']['fin'] ?? '')) ?></small>
    </div>
    <div id="chartIndicadoresCelulas"></div>
</div>

<div class="report-kpi-grid report-kpi-grid--celulas report-table-only" style="margin-bottom: 22px;">
    <div class="card report-card" style="padding: 14px;">
        <h3 style="margin-bottom: 10px;">Células por ministerio</h3>
        <?php if (!empty($indicadoresCelulas['por_ministerio'])): ?>
            <div class="report-list-items">
                <?php foreach (($indicadoresCelulas['por_ministerio'] ?? []) as $ministerioNombre => $totalMinisterio): ?>
                    <div class="report-list-item">
                        <span><?= htmlspecialchars((string)$ministerioNombre) ?></span>
                        <strong><?= (int)$totalMinisterio ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="margin:0; color:#64748b;">Sin datos por ministerio</p>
        <?php endif; ?>
    </div>

    <div class="card report-card" style="padding: 14px;">
        <h3 style="margin-bottom: 10px;">Células por red</h3>
        <?php if (!empty($indicadoresCelulas['por_red'])): ?>
            <div class="report-list-items">
                <?php foreach (($indicadoresCelulas['por_red'] ?? []) as $redNombre => $totalRed): ?>
                    <button type="button" class="report-list-item report-list-item--button js-red-celulas" data-red="<?= htmlspecialchars((string)$redNombre, ENT_QUOTES, 'UTF-8') ?>" data-total="<?= (int)$totalRed ?>">
                        <span><?= htmlspecialchars($normalizarNombreRed($redNombre)) ?></span>
                        <strong><?= (int)$totalRed ?></strong>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="margin:0; color:#64748b;">Sin datos por red</p>
        <?php endif; ?>
    </div>
</div>

<div class="card report-card report-table-only report-celulas-tabla-compacta" style="margin-bottom: 12px;">
    <div style="display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; align-items:flex-end; margin-bottom:6px;">
        <div>
            <h3 style="margin-bottom:4px;">Seguimiento de líderes por ministerio</h3>
            <small style="color:#60708a;">Semanas sin registrar célula en <?= (int)substr((string)($fecha_referencia ?? date('Y-m-d')), 0, 4) ?> · Por defecto solo células con 2+ semanas sin reporte</small>
            <small style="display:block; color:#64748b; margin-top:4px; font-size:11px;">
                <span class="seg-cel-leyenda seg-cel-verde">Verde</span> al día (0–1 sem.)
                · <span class="seg-cel-leyenda seg-cel-naranja">Naranja</span> atención (2–3 sem.)
                · <span class="seg-cel-leyenda seg-cel-rojo">Rojo</span> crítico (4+ sem.)
            </small>
        </div>
        <div class="report-table-filters">
            <label for="reporteCelulasFiltroColorSeguimiento">Estado</label>
            <select id="reporteCelulasFiltroColorSeguimiento" class="report-select-ministerio">
                <option value="seguimiento" selected>Requieren seguimiento (≥2 sem.)</option>
                <option value="rojo">Crítico (rojo)</option>
                <option value="naranja">Atención (naranja)</option>
                <option value="verde">Al día (verde)</option>
                <option value="todos">Todos</option>
            </select>
            <label for="reporteCelulasFiltroMinisterioSeguimiento">Ministerio</label>
            <select id="reporteCelulasFiltroMinisterioSeguimiento" class="report-select-ministerio">
                <option value="">Todos</option>
                <?php foreach ($ministeriosTablasCelulas as $ministerioFiltro): ?>
                    <option value="<?= htmlspecialchars((string)$ministerioFiltro, ENT_QUOTES, 'UTF-8') ?>"<?= $optionMinisterioTablaSelected($ministerioFiltro) ? ' selected' : '' ?>><?= htmlspecialchars((string)$ministerioFiltro) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="reporteCelulasFiltroRedSeguimiento">Red</label>
            <select id="reporteCelulasFiltroRedSeguimiento" class="report-select-ministerio">
                <option value="">Todas</option>
                <?php foreach ($redesTablasCelulas as $redFiltro): ?>
                    <option value="<?= htmlspecialchars((string)$redFiltro, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$redFiltro) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="table-container" style="margin-top:0;">
        <div class="report-table-export-bar">
            <button type="button" class="btn btn-secondary btn-sm js-export-tabla-celulas-imagen" data-tabla-id="tablaSeguimientoCelulas" data-export-title="Seguimiento de líderes por ministerio">Descargar tabla como imagen</button>
        </div>
        <table class="data-table data-table--compacta-celula data-table--seguimiento-celulas table-no-card" id="tablaSeguimientoCelulas">
            <thead>
                <tr>
                    <th>Ministerio</th>
                    <th>Célula</th>
                    <th>Último reporte</th>
                    <th style="width:160px;">Semanas sin registrar</th>
                    <th style="width:100px;">Estado</th>
                </tr>
            </thead>
            <tbody id="tablaSeguimientoCelulasBody">
                <?php if (!empty($tablaSeguimientoLideresCelula)): ?>
                    <?php foreach ($tablaSeguimientoLideresCelula as $filaSeguimiento): ?>
                        <?php
                        $semSeg = (int)($filaSeguimiento['semanas_sin_registrar'] ?? 0);
                        $semSemaforo = (string)($filaSeguimiento['semaforo'] ?? 'verde');
                        $semLabel = (string)($filaSeguimiento['semaforo_label'] ?? 'Al día');
                        ?>
                        <tr class="seg-cel-row seg-cel-<?= htmlspecialchars($semSemaforo, ENT_QUOTES, 'UTF-8') ?>"
                            data-row-type="dato"
                            data-ministerio="<?= htmlspecialchars((string)($filaSeguimiento['ministerio'] ?? 'Sin ministerio'), ENT_QUOTES, 'UTF-8') ?>"
                            data-red="<?= htmlspecialchars((string)($filaSeguimiento['red'] ?? 'Sin red'), ENT_QUOTES, 'UTF-8') ?>"
                            data-semaforo="<?= htmlspecialchars($semSemaforo, ENT_QUOTES, 'UTF-8') ?>"
                            data-semanas="<?= $semSeg ?>">
                            <td><?= htmlspecialchars((string)($filaSeguimiento['ministerio'] ?? 'Sin ministerio')) ?></td>
                            <td><?= htmlspecialchars((string)($filaSeguimiento['celula'] ?? 'Sin nombre')) ?></td>
                            <td><?= htmlspecialchars((string)($filaSeguimiento['ultima_fecha_reporte'] ?? '') ?: 'Nunca') ?></td>
                            <td><strong><?= $semSeg ?></strong></td>
                            <td><span class="seg-cel-badge seg-cel-<?= htmlspecialchars($semSemaforo, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($semLabel) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr data-row-type="empty">
                        <td colspan="5" class="text-center">Sin datos para seguimiento de líderes.</td>
                    </tr>
                <?php endif; ?>
                <tr data-row-type="empty-filtro" class="is-report-row-hidden" hidden style="display:none;">
                    <td colspan="5" class="text-center">No hay células visibles con los filtros actuales.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card report-card report-table-only report-celulas-tabla-compacta" style="margin-bottom: 12px;">
    <div style="display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; align-items:flex-end; margin-bottom:6px;">
        <div>
            <h3 style="margin-bottom:4px;">Resumen por red: líderes y cantidad de células</h3>
            <small style="color:#60708a;">Vista compacta por red con líderes agrupados por tipo.</small>
        </div>
        <div class="report-table-filters report-table-filters--estado">
            <div>
                <label for="reporteCelulasFiltroMinisterioResumenRed">Ministerio</label>
                <select id="reporteCelulasFiltroMinisterioResumenRed" class="report-select-ministerio">
                    <option value="">Todos</option>
                    <?php foreach ($ministeriosTablasCelulas as $ministerioFiltro): ?>
                        <option value="<?= htmlspecialchars((string)$ministerioFiltro, ENT_QUOTES, 'UTF-8') ?>"<?= $optionMinisterioTablaSelected($ministerioFiltro) ? ' selected' : '' ?>><?= htmlspecialchars((string)$ministerioFiltro) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="reporteCelulasFiltroLiderResumenRed">Líder</label>
                <select id="reporteCelulasFiltroLiderResumenRed" class="report-select-ministerio">
                    <option value="">Todos</option>
                    <?php foreach ($lideresResumenPorRed as $liderResumen): ?>
                        <option value="<?= htmlspecialchars((string)$liderResumen, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$liderResumen) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="reporteCelulasFiltroRedResumenRed">Red</label>
                <select id="reporteCelulasFiltroRedResumenRed" class="report-select-ministerio">
                    <option value="">Todas</option>
                    <?php foreach ($redesTablasCelulas as $redFiltro): ?>
                        <option value="<?= htmlspecialchars((string)$redFiltro, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$redFiltro) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="table-container" style="margin-top:0;">
        <div class="report-table-export-bar">
            <button type="button" class="btn btn-secondary btn-sm js-export-tabla-celulas-imagen" data-tabla-id="tablaResumenLideresPorRed" data-export-title="Resumen de líderes por red">Descargar tabla como imagen</button>
        </div>
        <table class="data-table data-table--compacta-celula data-table--seguimiento-celulas table-no-card" id="tablaResumenLideresPorRed">
            <thead>
                <tr>
                    <th style="width:130px;">Red</th>
                    <th>Líderes (agrupado por tipo)</th>
                    <th style="width:130px;">Total células</th>
                </tr>
            </thead>
            <tbody id="tablaResumenLideresPorRedBody">
                <?php if (!empty($tablaResumenLideresPorRed)): ?>
                    <?php foreach ($tablaResumenLideresPorRed as $filaResumenRed): ?>
                        <?php
                        $listaJovenes = (array)($filaResumenRed['jovenes'] ?? []);
                        $listaKids = (array)($filaResumenRed['kids'] ?? []);
                        $listaSinClasificar = (array)($filaResumenRed['sin_clasificar'] ?? []);
                        $totalRedResumen = (int)($filaResumenRed['total_celulas'] ?? 0);
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($normalizarNombreRed($filaResumenRed['red'] ?? 'Sin red')) ?></strong></td>
                            <td>
                                <?php if (!empty($listaJovenes) || !empty($listaKids) || !empty($listaSinClasificar)): ?>
                                    <div class="report-red-groups">
                                        <?php if (!empty($listaJovenes)): ?>
                                            <div class="report-red-group">
                                                <span class="report-red-group__title">Jóvenes (incluye rocas)</span>
                                                <ul class="report-inline-list">
                                                    <?php foreach ($listaJovenes as $itemLider): ?>
                                                        <li><?= htmlspecialchars((string)($itemLider['lider'] ?? 'Sin líder')) ?> <strong>(<?= (int)($itemLider['cantidad'] ?? 0) ?>)</strong></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($listaKids)): ?>
                                            <div class="report-red-group">
                                                <span class="report-red-group__title">Kids</span>
                                                <ul class="report-inline-list">
                                                    <?php foreach ($listaKids as $itemLider): ?>
                                                        <li><?= htmlspecialchars((string)($itemLider['lider'] ?? 'Sin líder')) ?> <strong>(<?= (int)($itemLider['cantidad'] ?? 0) ?>)</strong></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($listaSinClasificar)): ?>
                                            <div class="report-red-group">
                                                <span class="report-red-group__title">Sin clasificar</span>
                                                <ul class="report-inline-list">
                                                    <?php foreach ($listaSinClasificar as $itemLider): ?>
                                                        <li><?= htmlspecialchars((string)($itemLider['lider'] ?? 'Sin líder')) ?> <strong>(<?= (int)($itemLider['cantidad'] ?? 0) ?>)</strong></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color:#6b7280;">Sin líderes</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= $totalRedResumen ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Sin datos en el resumen por red.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card report-card report-table-only report-celulas-tabla-compacta" style="margin-bottom: 12px;">
    <div style="display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; align-items:flex-end; margin-bottom:6px;">
        <div>
            <h3 style="margin-bottom:4px;">Estado semanal por célula</h3>
            <small style="color:#60708a;">Vista separada por Sí/No para que sea más fácil leer qué células reportaron y cuáles no.</small>
        </div>
        <div class="report-table-filters report-table-filters--estado">
            <div>
                <label for="reporteCelulasFiltroMinisterioEstado">Ministerio</label>
                <select id="reporteCelulasFiltroMinisterioEstado" class="report-select-ministerio">
                    <option value="">Todos</option>
                    <?php foreach ($ministeriosTablasCelulas as $ministerioFiltro): ?>
                        <option value="<?= htmlspecialchars((string)$ministerioFiltro, ENT_QUOTES, 'UTF-8') ?>"<?= $optionMinisterioTablaSelected($ministerioFiltro) ? ' selected' : '' ?>><?= htmlspecialchars((string)$ministerioFiltro) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="reporteCelulasFiltroRedEstado">Red</label>
                <select id="reporteCelulasFiltroRedEstado" class="report-select-ministerio">
                    <option value="">Todas</option>
                    <?php foreach ($redesTablasCelulas as $redFiltro): ?>
                        <option value="<?= htmlspecialchars((string)$redFiltro, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$redFiltro) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="reporteCelulasFiltroEstadoReporte">Estado</label>
                <select id="reporteCelulasFiltroEstadoReporte" class="report-select-ministerio">
                    <option value="todos">Todos</option>
                    <option value="si">Sí reportaron</option>
                    <option value="no">No reportaron</option>
                </select>
            </div>
        </div>
    </div>

    <?php
    $estadoSemanalSi = array_values(array_filter($tablaEstadoSemanalCelulas, static function($fila) {
        return (int)($fila['reportadas_semana'] ?? 0) === 1;
    }));
    $estadoSemanalNo = array_values(array_filter($tablaEstadoSemanalCelulas, static function($fila) {
        return (int)($fila['reportadas_semana'] ?? 0) !== 1;
    }));
    ?>

    <div class="report-estado-kpis">
        <div class="report-estado-kpi report-estado-kpi--si">Sí reportaron: <strong id="estadoSemanalConteoSi"><?= count($estadoSemanalSi) ?></strong></div>
        <div class="report-estado-kpi report-estado-kpi--no">No reportaron: <strong id="estadoSemanalConteoNo"><?= count($estadoSemanalNo) ?></strong></div>
    </div>

    <div class="table-container" style="margin-top:0;">
        <div class="report-table-export-bar">
            <button type="button" class="btn btn-secondary btn-sm js-export-tabla-celulas-imagen" data-tabla-id="tablaEstadoSemanalCelulas" data-export-title="Estado semanal de células">Descargar tabla como imagen</button>
        </div>
        <table class="data-table data-table--compacta-celula data-table--seguimiento-celulas table-no-card" id="tablaEstadoSemanalCelulas">
            <thead>
                <tr>
                    <th>Ministerio</th>
                    <th>Célula</th>
                    <th style="width:120px;">Reportó semana</th>
                    <th style="width:170px;">Entregaron sobre sin reportar</th>
                    <th style="width:170px;">Reportaron pero no entregaron</th>
                </tr>
            </thead>
            <tbody id="tablaEstadoSemanalCelulasBody">
                <?php if (!empty($tablaEstadoSemanalCelulas)): ?>
                    <tr class="estado-group-row" data-row-type="grupo" data-group="si">
                        <td colspan="5">Sí reportaron (<?= count($estadoSemanalSi) ?>)</td>
                    </tr>
                    <?php foreach ($estadoSemanalSi as $filaEstado): ?>
                        <tr data-row-type="dato" data-reporto="si" data-ministerio="<?= htmlspecialchars((string)($filaEstado['ministerio'] ?? 'Sin ministerio'), ENT_QUOTES, 'UTF-8') ?>" data-red="<?= htmlspecialchars((string)($filaEstado['red'] ?? 'Sin red'), ENT_QUOTES, 'UTF-8') ?>">
                            <td><?= htmlspecialchars((string)($filaEstado['ministerio'] ?? 'Sin ministerio')) ?></td>
                            <td><?= htmlspecialchars((string)($filaEstado['celula'] ?? 'Sin nombre')) ?></td>
                            <td><span class="estado-pill estado-pill--si">Sí</span></td>
                            <td><span class="estado-pill <?= (int)($filaEstado['entregaron_sobre_sin_reportar'] ?? 0) === 1 ? 'estado-pill--alerta' : 'estado-pill--no' ?>"><?= (int)($filaEstado['entregaron_sobre_sin_reportar'] ?? 0) === 1 ? 'Sí' : 'No' ?></span></td>
                            <td><span class="estado-pill <?= (int)($filaEstado['reportaron_sin_entregar_sobre'] ?? 0) === 1 ? 'estado-pill--alerta' : 'estado-pill--no' ?>"><?= (int)($filaEstado['reportaron_sin_entregar_sobre'] ?? 0) === 1 ? 'Sí' : 'No' ?></span></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="estado-group-row" data-row-type="grupo" data-group="no">
                        <td colspan="5">No reportaron (<?= count($estadoSemanalNo) ?>)</td>
                    </tr>
                    <?php foreach ($estadoSemanalNo as $filaEstado): ?>
                        <tr data-row-type="dato" data-reporto="no" data-ministerio="<?= htmlspecialchars((string)($filaEstado['ministerio'] ?? 'Sin ministerio'), ENT_QUOTES, 'UTF-8') ?>" data-red="<?= htmlspecialchars((string)($filaEstado['red'] ?? 'Sin red'), ENT_QUOTES, 'UTF-8') ?>">
                            <td><?= htmlspecialchars((string)($filaEstado['ministerio'] ?? 'Sin ministerio')) ?></td>
                            <td><?= htmlspecialchars((string)($filaEstado['celula'] ?? 'Sin nombre')) ?></td>
                            <td><span class="estado-pill estado-pill--no">No</span></td>
                            <td><span class="estado-pill <?= (int)($filaEstado['entregaron_sobre_sin_reportar'] ?? 0) === 1 ? 'estado-pill--alerta' : 'estado-pill--no' ?>"><?= (int)($filaEstado['entregaron_sobre_sin_reportar'] ?? 0) === 1 ? 'Sí' : 'No' ?></span></td>
                            <td><span class="estado-pill <?= (int)($filaEstado['reportaron_sin_entregar_sobre'] ?? 0) === 1 ? 'estado-pill--alerta' : 'estado-pill--no' ?>"><?= (int)($filaEstado['reportaron_sin_entregar_sobre'] ?? 0) === 1 ? 'Sí' : 'No' ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Sin datos de estado semanal por célula.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="reporteCelulasAsistencia" class="card report-card report-chart-only" style="margin-bottom: 22px;">
    <h3>Asistencia a células</h3>
    <div id="chartAsistencia"></div>
    <details style="margin-top: 14px;">
        <summary>Ver detalle por célula</summary>
        <div class="table-container" style="margin-top: 10px;">
            <table class="data-table data-table--compacta-celula">
                <thead>
                    <tr>
                        <th>Célula</th>
                        <th>Líder</th>
                        <th>Inscritos</th>
                        <th>Reuniones</th>
                        <th>Esperadas</th>
                        <th>Reales</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($asistencia_celulas)): ?>
                        <?php foreach ($asistencia_celulas as $celula): ?>
                            <?php
                            $esperadas = (int)($celula['Asistencias_Esperadas'] ?? 0);
                            $reales = (int)($celula['Asistencias_Reales'] ?? 0);
                            $porcentaje = $esperadas > 0 ? round(($reales / $esperadas) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($celula['Nombre_Celula'] ?? '') ?></td>
                                <td><?= htmlspecialchars(trim((string)($celula['Nombre_Lider'] ?? '')) ?: 'Sin líder') ?></td>
                                <td><?= (int)($celula['Total_Inscritos'] ?? 0) ?></td>
                                <td><?= (int)($celula['Reuniones_Realizadas'] ?? 0) ?></td>
                                <td><?= $esperadas ?></td>
                                <td><?= $reales ?></td>
                                <td><?= $porcentaje ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Sin datos de asistencia</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>
</div>
<?php endif; ?>

</div>

<div id="reporteTarjetaModal" class="celula-modal" aria-hidden="true">
    <div class="celula-modal__overlay" data-reporte-tarjeta-close="1"></div>
    <div class="celula-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="reporteTarjetaModalTitle">
        <div class="celula-modal__header">
            <h3 id="reporteTarjetaModalTitle" class="celula-modal__title">Detalle de tarjeta</h3>
            <button type="button" class="btn btn-secondary btn-sm" id="reporteTarjetaModalExportBtn">Descargar tabla como imagen</button>
            <button type="button" class="celula-modal__close" data-reporte-tarjeta-close="1" aria-label="Cerrar">×</button>
        </div>
        <div class="celula-modal__body">
            <div class="table-container" id="reporteTarjetaModalTableContainer" style="display:block;">
                <table class="data-table data-table--compacta-celula" id="reporteTarjetaModalTable">
                    <thead>
                        <tr id="reporteTarjetaModalHead"></tr>
                    </thead>
                    <tbody id="reporteTarjetaModalBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$urlHtml2canvasReportes = function_exists('asset_url')
    ? asset_url('js/vendor/html2canvas.min.js')
    : (rtrim(ASSETS_URL, '/') . '/js/vendor/html2canvas.min.js?v=' . date('Ymd'));
?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="<?= htmlspecialchars($urlHtml2canvasReportes, ENT_QUOTES, 'UTF-8') ?>"></script>
<script>
const procesoGanar = <?= json_encode($procesoGanar) ?>;
const resumenOrigen = <?= json_encode($resumenOrigen ?? []) ?>;
const almasPorEdades = <?= json_encode($almasPorEdades) ?>;
const almasGanadas = <?= json_encode($almas_ganadas ?? []) ?>;
const detalleOrigenGanados = <?= json_encode($detalle_origen_ganados ?? []) ?>;
const detalleEscaleraEtapa = <?= json_encode($reporteEscaleraMesActual['detalles_etapa'] ?? []) ?>;
const detalleEscaleraPeldanos = <?= json_encode($reporteEscaleraMesActual['detalles_peldanos'] ?? []) ?>;
const asistencia = <?= json_encode($asistencia_celulas ?? []) ?>;
const indicadoresCelulas = <?= json_encode($indicadoresCelulas ?? []) ?>;
window.tablaLideresPorRedTipoData = <?= json_encode($tablaLideresPorRedTipo ?? [], JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) ?>;
const tablaLideresPorRedTipoData = window.tablaLideresPorRedTipoData;
const detalleLideresAperturas = <?= json_encode($tablaAperturasCelulas['detalle_lideres'] ?? []) ?>;
const detalleLideresGanar = <?= json_encode($tablaGanarMinisterio['detalle_lideres'] ?? []) ?>;
const detallesTablasMinisterial = <?= json_encode($detallesTablasMinisterial ?? [], JSON_UNESCAPED_UNICODE) ?>;
const detallesGananciaMinisterial = <?= json_encode($detallesGananciaMinisterial ?? [], JSON_UNESCAPED_UNICODE) ?>;
const detallesGanadosFinSemana = <?= json_encode($reporteGanadosFinSemanaAnterior['detalles'] ?? [], JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) ?>;
const arbolLideres12GanadosFinSemana = <?= json_encode($reporteGanadosFinSemanaAnterior['arbol_lideres_12'] ?? [], JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) ?>;
const reporteEscuelasUv = <?= json_encode($reporteEscuelasUv ?? ['total' => 0, 'rows' => []], JSON_UNESCAPED_UNICODE) ?>;
const resumenEscuelasInscripciones = <?= json_encode($resumenEscuelasInscripciones ?? [], JSON_UNESCAPED_UNICODE) ?>;
const escuelasTotalRegistroPublico = <?= (int)$escuelasTotalRegistroPublico ?>;
const escuelasTotalOtraTabla = <?= (int)$escuelasTotalOtraTabla ?>;
const escuelasTotalGeneral = <?= (int)$escuelasTotalGeneral ?>;
const inscripcionesEscuelasData = <?= $inscripcionesEscuelasJson ?>;
const tipoReporte = <?= json_encode($tipoReporte) ?>;
const nombresCelulas = asistencia.map(x => (x.Nombre_Celula || 'Sin célula'));
const etiquetasCelulas = nombresCelulas.map(nombre => {
    const limpio = String(nombre || '').trim();
    return limpio.length > 20 ? `${limpio.slice(0, 20)}...` : limpio;
});

const reportTopStrip = document.getElementById('reportTopStrip');
const reportModeButtons = reportTopStrip ? reportTopStrip.querySelectorAll('[data-mode]') : [];
const STORAGE_MODE_KEY = 'reportes_view_mode';

const aplicarModoReporte = (modo) => {
    const root = document.documentElement;
    root.classList.remove('show-report-tables');

    if (modo === 'tablas') {
        root.classList.add('show-report-tables');
        if (typeof instalarBotonesDescargaTablas === 'function') {
            instalarBotonesDescargaTablas();
        }
        if (typeof window.aplicarFiltrosTablasCelulas === 'function') {
            window.aplicarFiltrosTablasCelulas();
        }
    }

    reportModeButtons.forEach((btn) => {
        btn.classList.toggle('is-active', String(btn.dataset.mode || '') === modo);
    });

    if (modo === 'tablas') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

let reporteModoInicial = 'resumen';

if (tipoReporte === 'celulas') {
    reporteModoInicial = 'resumen';
} else if (reportModeButtons.length) {
    reportModeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const modoSeleccionado = String(btn.dataset.mode || 'resumen');
            aplicarModoReporte(modoSeleccionado);
            try {
                localStorage.setItem(STORAGE_MODE_KEY, modoSeleccionado);
            } catch (e) {
                // Ignorar errores de almacenamiento del navegador.
            }
        });
    });

    try {
        const guardado = String(localStorage.getItem(STORAGE_MODE_KEY) || '').trim();
        if (guardado === 'resumen' || guardado === 'tablas') {
            reporteModoInicial = guardado;
        }
    } catch (e) {
        // Mantener valor por defecto.
    }
}

aplicarModoReporte(reporteModoInicial);

const slugTexto = (valor) => String(valor || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]+/g, '_')
    .replace(/^_+|_+$/g, '')
    .slice(0, 70);

const filaTablaEsVisible = (fila) => {
    if (!fila || String(fila.nodeName || '').toUpperCase() !== 'TR') {
        return true;
    }
    if (fila.classList.contains('is-report-row-hidden') || fila.hidden || fila.getAttribute('aria-hidden') === 'true') {
        return false;
    }
    const estilo = window.getComputedStyle(fila);
    return estilo.display !== 'none' && estilo.visibility !== 'hidden' && estilo.opacity !== '0';
};

const establecerFilaTablaVisible = (fila, visible) => {
    if (!fila) {
        return;
    }
    fila.classList.toggle('is-report-row-hidden', !visible);
    fila.hidden = !visible;
    if (visible) {
        fila.style.removeProperty('display');
    } else {
        fila.style.display = 'none';
    }
};

const clonarTablaSoloFilasVisibles = (tabla) => {
    const clon = document.createElement('table');
    clon.className = tabla.className;
    if (tabla.getAttribute('id')) {
        clon.setAttribute('id', tabla.getAttribute('id') + '_export');
    }

    tabla.querySelectorAll(':scope > colgroup').forEach((grupo) => {
        clon.appendChild(grupo.cloneNode(true));
    });

    tabla.querySelectorAll(':scope > thead, :scope > tbody, :scope > tfoot').forEach((seccion) => {
        const tag = String(seccion.tagName || '').toLowerCase();
        const seccionClon = document.createElement(tag);
        let filasCopiadas = 0;
        const siempreIncluir = tag === 'thead' || tag === 'tfoot';

        seccion.querySelectorAll(':scope > tr').forEach((fila) => {
            if (!siempreIncluir && !filaTablaEsVisible(fila)) {
                return;
            }
            seccionClon.appendChild(fila.cloneNode(true));
            filasCopiadas += 1;
        });

        if (filasCopiadas > 0) {
            clon.appendChild(seccionClon);
        }
    });

    if (!clon.querySelector('tr')) {
        const tbody = document.createElement('tbody');
        tabla.querySelectorAll('tr').forEach((fila) => {
            const enCabeza = !!(fila.closest('thead'));
            if (!enCabeza && !filaTablaEsVisible(fila)) {
                return;
            }
            tbody.appendChild(fila.cloneNode(true));
        });
        if (tbody.querySelector('tr')) {
            clon.appendChild(tbody);
        }
    }

    return clon;
};

const obtenerFiltrosActivosExportacion = (contenedor) => {
    const partes = [];

    const card = contenedor ? contenedor.closest('.card') : null;
    if (card) {
        card.querySelectorAll('.report-table-filters select, .report-table-filters input[type="search"], .report-table-filters input[type="text"]').forEach((campo) => {
            const valor = String(campo.value || '').trim();
            if (valor === '' || valor === 'todos' || valor === 'all') {
                return;
            }
            const etiqueta = card.querySelector('label[for="' + campo.id + '"]');
            const nombre = etiqueta ? String(etiqueta.textContent || '').trim().replace(/:$/, '') : '';
            let textoValor = valor;
            if (campo.tagName === 'SELECT' && campo.selectedIndex >= 0) {
                textoValor = String(campo.options[campo.selectedIndex].textContent || valor).trim();
            }
            partes.push((nombre !== '' ? nombre + ': ' : '') + textoValor);
        });
    }

    const fechaRef = document.getElementById('fecha_referencia');
    if (fechaRef && String(fechaRef.value || '').trim() !== '') {
        partes.push('Semana consultada: ' + String(fechaRef.value).trim());
    }

    const modalDetalle = document.getElementById('reporteDetalleModal');
    if (modalDetalle && modalDetalle.classList.contains('is-open')) {
        const mapaDetalle = [
            ['reporteDetalleFiltroTexto', 'Buscar'],
            ['reporteDetalleFiltroMinisterio', 'Ministerio'],
            ['reporteDetalleFiltroProceso', 'Proceso']
        ];
        mapaDetalle.forEach(([idCampo, etiqueta]) => {
            const campo = document.getElementById(idCampo);
            if (!campo) {
                return;
            }
            const valor = String(campo.value || '').trim();
            if (valor === '') {
                return;
            }
            let textoValor = valor;
            if (campo.tagName === 'SELECT' && campo.selectedIndex >= 0) {
                textoValor = String(campo.options[campo.selectedIndex].textContent || valor).trim();
            }
            partes.push(etiqueta + ': ' + textoValor);
        });
    }

    return partes;
};

const construirEncabezadoExportacionTabla = (titulo, filtrosActivos) => {
    const caja = document.createElement('div');
    caja.className = 'report-table-export-header';

    const kicker = document.createElement('div');
    kicker.className = 'report-table-export-kicker';
    kicker.textContent = 'MCI Madrid · Reporte de células';
    caja.appendChild(kicker);

    const tituloEl = document.createElement('div');
    tituloEl.className = 'report-table-export-caption';
    tituloEl.textContent = titulo !== '' ? titulo : 'Tabla de células';
    caja.appendChild(tituloEl);

    if (filtrosActivos.length > 0) {
        const filtrosEl = document.createElement('div');
        filtrosEl.className = 'report-table-export-filters';
        filtrosEl.textContent = filtrosActivos.join(' · ');
        caja.appendChild(filtrosEl);
    }

    const fecha = document.createElement('div');
    fecha.className = 'report-table-export-generated';
    fecha.textContent = 'Generado: ' + new Date().toLocaleString('es-CO');
    caja.appendChild(fecha);

    return caja;
};

const resolverTituloExportacionTabla = (contenedor, fallback = '') => {
    if (contenedor) {
        const cardPadre = contenedor.closest('.card, .celula-modal__dialog');
        if (cardPadre) {
            const tituloCard = cardPadre.querySelector('h3, h4, .celula-modal__title');
            const texto = tituloCard ? String(tituloCard.textContent || '').replace(/\s+/g, ' ').trim() : '';
            if (texto !== '') {
                return texto;
            }
        }
    }
    return String(fallback || '').trim();
};

const cssColorARgba = (color) => {
    const valor = String(color || '').trim();
    if (!valor || valor === 'transparent' || valor === 'none') {
        return valor;
    }
    if (!/oklch|oklab|lab\(|lch\(|color\(|color-mix/i.test(valor)) {
        return valor;
    }
    try {
        const canvas = document.createElement('canvas');
        canvas.width = 1;
        canvas.height = 1;
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, 1, 1);
        ctx.fillStyle = '#000000';
        ctx.fillStyle = valor;
        ctx.fillRect(0, 0, 1, 1);
        const px = ctx.getImageData(0, 0, 1, 1).data;
        return 'rgba(' + px[0] + ',' + px[1] + ',' + px[2] + ',' + (px[3] / 255) + ')';
    } catch (e) {
        return '#111111';
    }
};

const sanitizarColoresModernos = (raiz) => {
    if (!raiz || !raiz.querySelectorAll) {
        return;
    }
    const props = ['color', 'backgroundColor', 'borderTopColor', 'borderRightColor', 'borderBottomColor', 'borderLeftColor', 'outlineColor', 'textDecorationColor'];
    const vista = raiz.ownerDocument && raiz.ownerDocument.defaultView ? raiz.ownerDocument.defaultView : window;
    [raiz].concat(Array.from(raiz.querySelectorAll('*'))).forEach((nodo) => {
        if (!nodo || nodo.nodeType !== 1) {
            return;
        }
        const estilo = vista.getComputedStyle(nodo);
        props.forEach((prop) => {
            const actual = estilo[prop];
            if (actual && /oklch|oklab|lab\(|lch\(|color\(|color-mix/i.test(actual)) {
                nodo.style[prop] = cssColorARgba(actual);
            }
        });
    });
};

const calcularEscalaCanvas = (ancho, alto) => {
    const maxLado = 8192;
    const maxPixeles = 14000000;
    let escala = 2;
    escala = Math.min(escala, maxLado / Math.max(ancho, 1), maxLado / Math.max(alto, 1));
    escala = Math.min(escala, Math.sqrt(maxPixeles / Math.max(ancho * alto, 1)));
    return Math.max(0.65, Math.min(2, escala));
};

const descargarCanvasPng = (canvas, nombreArchivo) => new Promise((resolve, reject) => {
    const terminarConUrl = (href) => {
        const enlace = document.createElement('a');
        enlace.href = href;
        enlace.download = nombreArchivo.endsWith('.png') ? nombreArchivo : (nombreArchivo + '.png');
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();
        resolve();
    };

    if (typeof canvas.toBlob === 'function') {
        canvas.toBlob((blob) => {
            if (!blob) {
                try {
                    terminarConUrl(canvas.toDataURL('image/png'));
                } catch (e) {
                    reject(e);
                }
                return;
            }
            const url = URL.createObjectURL(blob);
            terminarConUrl(url);
            setTimeout(() => URL.revokeObjectURL(url), 4000);
        }, 'image/png');
        return;
    }

    try {
        terminarConUrl(canvas.toDataURL('image/png'));
    } catch (e) {
        reject(e);
    }
});

const dibujarTablaEnCanvas = (tabla, encabezadoHtml) => {
    const filas = Array.from(tabla.querySelectorAll('tr')).map((tr) => (
        Array.from(tr.children).map((celda) => String(celda.textContent || '').replace(/\s+/g, ' ').trim())
    )).filter((cols) => cols.some((c) => c !== ''));

    const cols = filas.reduce((max, row) => Math.max(max, row.length), 1);
    const padding = 24;
    const rowH = 28;
    const headerExtra = encabezadoHtml ? 86 : 12;
    const canvasW = Math.min(2200, Math.max(720, cols * 160));
    const canvasH = padding * 2 + headerExtra + (filas.length * rowH) + 8;
    const canvas = document.createElement('canvas');
    const scale = calcularEscalaCanvas(canvasW, canvasH);
    canvas.width = Math.ceil(canvasW * scale);
    canvas.height = Math.ceil(canvasH * scale);
    const ctx = canvas.getContext('2d');
    ctx.scale(scale, scale);
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvasW, canvasH);

    let y = padding;
    ctx.fillStyle = '#1e3a5f';
    ctx.font = 'bold 16px Arial, sans-serif';
    if (encabezadoHtml) {
        const kicker = encabezadoHtml.querySelector('.report-table-export-kicker');
        const caption = encabezadoHtml.querySelector('.report-table-export-caption');
        const filtros = encabezadoHtml.querySelector('.report-table-export-filters');
        const generado = encabezadoHtml.querySelector('.report-table-export-generated');
        ctx.fillStyle = '#3b6ea8';
        ctx.font = 'bold 11px Arial, sans-serif';
        ctx.fillText(String(kicker ? kicker.textContent : 'MCI Madrid · Reporte de células'), padding, y);
        y += 18;
        ctx.fillStyle = '#1e3a5f';
        ctx.font = 'bold 18px Arial, sans-serif';
        ctx.fillText(String(caption ? caption.textContent : 'Tabla'), padding, y);
        y += 22;
        ctx.fillStyle = '#475569';
        ctx.font = '12px Arial, sans-serif';
        if (filtros && filtros.textContent) {
            ctx.fillText(String(filtros.textContent).slice(0, 140), padding, y);
            y += 16;
        }
        ctx.fillStyle = '#94a3b8';
        ctx.font = '11px Arial, sans-serif';
        ctx.fillText(String(generado ? generado.textContent : ''), padding, y);
        y += 18;
    }

    const colW = (canvasW - padding * 2) / cols;
    filas.forEach((colsFila, idx) => {
        ctx.fillStyle = idx === 0 ? '#f8f9fa' : '#ffffff';
        ctx.fillRect(padding, y - 16, canvasW - padding * 2, rowH);
        ctx.strokeStyle = '#dee2e6';
        ctx.strokeRect(padding, y - 16, canvasW - padding * 2, rowH);
        ctx.fillStyle = '#1e293b';
        ctx.font = (idx === 0 ? 'bold ' : '') + '12px Arial, sans-serif';
        colsFila.forEach((texto, c) => {
            const recorte = texto.length > 42 ? (texto.slice(0, 40) + '…') : texto;
            ctx.fillText(recorte, padding + 6 + (c * colW), y);
        });
        y += rowH;
    });

    return canvas;
};

const capturarNodoConHtml2canvas = async (nodo) => {
    const ancho = Math.max(320, Math.ceil(nodo.scrollWidth || nodo.offsetWidth || 900));
    const alto = Math.max(120, Math.ceil(nodo.scrollHeight || nodo.offsetHeight || 200));
    const escala = calcularEscalaCanvas(ancho, alto);
    sanitizarColoresModernos(nodo);
    return html2canvas(nodo, {
        backgroundColor: '#ffffff',
        scale: escala,
        useCORS: true,
        allowTaint: true,
        logging: false,
        imageTimeout: 4000,
        width: ancho,
        height: alto,
        windowWidth: ancho,
        windowHeight: alto,
        scrollX: 0,
        scrollY: 0,
        onclone: (docClon) => {
            const clon = docClon.body ? docClon.body.firstElementChild : null;
            if (clon) {
                sanitizarColoresModernos(clon);
            }
            sanitizarColoresModernos(docClon.body);
        }
    });
};

const capturarEnIframeAislado = async (wrapOrigen) => {
    const iframe = document.createElement('iframe');
    iframe.setAttribute('aria-hidden', 'true');
    iframe.style.cssText = 'position:fixed;left:-14000px;top:0;width:1400px;height:900px;border:0;opacity:1;background:#ffffff;pointer-events:none;';
    document.body.appendChild(iframe);

    try {
        const idoc = iframe.contentDocument || (iframe.contentWindow && iframe.contentWindow.document);
        if (!idoc) {
            throw new Error('No se pudo crear el visor de exportación.');
        }
        idoc.open();
        idoc.write('<!DOCTYPE html><html><head><meta charset="utf-8"><style>html,body{margin:0;padding:0;background:#fff;color:#1e293b;font-family:Arial,Helvetica,sans-serif;}*{box-shadow:none !important;text-shadow:none !important;}</style></head><body></body></html>');
        idoc.close();
        const importado = idoc.importNode(wrapOrigen, true);
        idoc.body.appendChild(importado);
        iframe.style.width = Math.max(900, importado.scrollWidth + 40) + 'px';
        iframe.style.height = Math.max(200, importado.scrollHeight + 40) + 'px';
        await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
        return await capturarNodoConHtml2canvas(importado);
    } finally {
        if (iframe.parentNode) {
            iframe.parentNode.removeChild(iframe);
        }
    }
};

const descargarTablaComoImagen = async ({ tabla, contenedor, baseNombre, boton, titulo = '', exigirVisible = true, mensajeNoVisible = '' }) => {
    if (!tabla || !contenedor) {
        alert('No se encontró la tabla para exportar.');
        return;
    }

    const tablaVisible = !!(tabla.offsetWidth || tabla.offsetHeight || tabla.getClientRects().length);
    if (exigirVisible && !tablaVisible) {
        alert(mensajeNoVisible || 'Para descargar esta tabla, primero hazla visible.');
        return;
    }

    const textoOriginal = boton ? boton.textContent : '';
    let exportHost = null;

    if (boton) {
        boton.disabled = true;
        boton.textContent = 'Generando imagen...';
    }

    try {
        const anchoRealTabla = Math.max(
            tabla.scrollWidth,
            contenedor.scrollWidth,
            contenedor.offsetWidth,
            900
        );

        const host = document.createElement('div');
        exportHost = host;
        host.style.position = 'fixed';
        host.style.left = '0';
        host.style.top = '0';
        host.style.width = (anchoRealTabla + 40) + 'px';
        host.style.zIndex = '-1';
        host.style.pointerEvents = 'none';

        const wrap = document.createElement('div');
        wrap.className = 'report-table-export-wrap';
        wrap.style.background = '#ffffff';
        wrap.style.padding = '20px';
        wrap.style.width = '100%';
        wrap.style.boxSizing = 'border-box';

        const style = document.createElement('style');
        style.textContent = `
            .report-table-export-wrap { width: 100% !important; }
            .report-table-export-wrap table { border-collapse: collapse !important; width: 100% !important; table-layout: auto !important; }
            .report-table-export-wrap thead { display: table-header-group !important; }
            .report-table-export-wrap tbody { display: table-row-group !important; }
            .report-table-export-wrap tfoot { display: table-footer-group !important; }
            .report-table-export-wrap th,
            .report-table-export-wrap td {
                display: table-cell !important;
                position: static !important;
                float: none !important;
                clear: none !important;
                vertical-align: middle !important;
                padding: 6px 10px !important;
                line-height: 1.3 !important;
                box-sizing: border-box !important;
                border: 1px solid #dee2e6 !important;
            }
            .report-table-export-wrap tr { display: table-row !important; }
            .report-table-export-wrap th { white-space: nowrap !important; background: #f8f9fa !important; font-weight: bold !important; }
            .report-table-export-wrap td {
                white-space: normal !important;
                overflow-wrap: anywhere !important;
                word-break: break-word !important;
            }
            .report-table-export-wrap td::before,
            .report-table-export-wrap td::after { content: none !important; display: none !important; }
            .report-table-export-header {
                font-family: Arial, sans-serif;
                margin: 0 0 14px 0;
                padding: 12px 14px 14px;
                border: 1px solid #dbe4f0;
                border-radius: 10px;
                background: linear-gradient(180deg, #f4f8ff 0%, #ffffff 100%);
            }
            .report-table-export-kicker {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #3b6ea8;
                margin-bottom: 4px;
            }
            .report-table-export-caption {
                font-size: 18px;
                font-weight: 800;
                color: #1e3a5f;
                margin: 0 0 6px;
                line-height: 1.25;
            }
            .report-table-export-filters {
                font-size: 12px;
                color: #475569;
                line-height: 1.45;
                margin: 0 0 6px;
            }
            .report-table-export-generated {
                font-size: 11px;
                color: #94a3b8;
            }
        `;

        const cardPadre = contenedor ? contenedor.closest('.card, .celula-modal__dialog') : null;
        const tituloExport = String(titulo || '').trim() || resolverTituloExportacionTabla(contenedor, baseNombre);
        const filtrosActivos = obtenerFiltrosActivosExportacion(contenedor);

        wrap.appendChild(construirEncabezadoExportacionTabla(tituloExport, filtrosActivos));

        const tablaClon = clonarTablaSoloFilasVisibles(tabla);
        if (!tablaClon.querySelector('tr')) {
            alert('No hay filas visibles con los filtros actuales para exportar.');
            return;
        }

        tablaClon.querySelectorAll('button').forEach((btnEl) => {
            const span = document.createElement('span');
            span.textContent = String(btnEl.textContent || '').trim();
            btnEl.replaceWith(span);
        });

        wrap.appendChild(style);
        wrap.appendChild(tablaClon);
        host.appendChild(wrap);
        document.body.appendChild(host);

        await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));

        let canvas = null;
        if (typeof html2canvas === 'function') {
            try {
                canvas = await capturarEnIframeAislado(wrap);
            } catch (errorHtml) {
                console.warn('html2canvas (iframe) falló, intentando captura directa:', errorHtml);
                try {
                    canvas = await capturarNodoConHtml2canvas(wrap);
                } catch (errorDirecto) {
                    console.warn('html2canvas directo falló, usando dibujo de tabla:', errorDirecto);
                }
            }
        }

        if (!canvas) {
            canvas = dibujarTablaEnCanvas(tablaClon, wrap.querySelector('.report-table-export-header'));
        }

        if (host.parentNode) {
            host.parentNode.removeChild(host);
        }
        exportHost = null;

        await descargarCanvasPng(canvas, `${baseNombre}.png`);
    } catch (error) {
        console.error(error);
        alert('No se pudo generar la imagen de la tabla. Prueba filtrar para que tenga menos filas e inténtalo de nuevo.');
    } finally {
        if (exportHost && exportHost.parentNode) {
            exportHost.parentNode.removeChild(exportHost);
        }
        if (boton) {
            boton.disabled = false;
            boton.textContent = textoOriginal;
        }
    }
};

const instalarBotonesDescargaTablas = () => {
    const contenedores = document.querySelectorAll('#reportesVisualContainer .table-container');
    let indice = 1;

    contenedores.forEach((contenedor) => {
        const tabla = contenedor.querySelector('table');
        if (!tabla || contenedor.dataset.exportImageReady === '1') {
            return;
        }
        if (contenedor.querySelector('.js-export-tabla-celulas-imagen, .report-table-export-btn')) {
            contenedor.dataset.exportImageReady = '1';
            return;
        }

        contenedor.dataset.exportImageReady = '1';

        const barra = document.createElement('div');
        barra.className = 'report-table-export-bar';

        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'btn btn-secondary btn-sm report-table-export-btn';
        boton.textContent = 'Descargar tabla como imagen';

        boton.addEventListener('click', async () => {
            const titulo = resolverTituloExportacionTabla(contenedor, 'Tabla de células');
            const baseNombre = slugTexto(titulo) || `tabla_${indice}`;
            await descargarTablaComoImagen({
                tabla,
                contenedor,
                baseNombre,
                titulo,
                boton,
                exigirVisible: tipoReporte !== 'celulas',
                mensajeNoVisible: 'Para descargar esta tabla, primero hazla visible en la vista de tablas.'
            });
        });

        barra.appendChild(boton);
        contenedor.insertBefore(barra, contenedor.firstChild);
        indice += 1;
    });
};

window.descargarTablaComoImagen = descargarTablaComoImagen;
window.instalarBotonesDescargaTablas = instalarBotonesDescargaTablas;
instalarBotonesDescargaTablas();

document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('.js-export-tabla-celulas-imagen');
    if (!boton || typeof window.descargarTablaComoImagen !== 'function') {
        return;
    }
    const tablaId = String(boton.getAttribute('data-tabla-id') || '').trim();
    const tabla = tablaId !== '' ? document.getElementById(tablaId) : null;
    if (!tabla) {
        return;
    }
    const contenedor = tabla.closest('.table-container');
    if (!contenedor) {
        return;
    }
    const titulo = String(boton.getAttribute('data-export-title') || '').trim()
        || resolverTituloExportacionTabla(contenedor, tablaId);
    const baseNombre = slugTexto(titulo) || tablaId;
    window.descargarTablaComoImagen({
        tabla,
        contenedor,
        baseNombre,
        titulo,
        boton,
        exigirVisible: tipoReporte !== 'celulas',
        mensajeNoVisible: 'Para descargar esta tabla, primero hazla visible en la vista de tablas.'
    });
});

const construirTablaSemanasSinReportar = () => {
    const list = document.getElementById('tablaResumenSemanasMinRedBody');
    if (!list) {
        return null;
    }

    const normMin = (typeof window.normFiltroMinisterioCelulas === 'function')
        ? window.normFiltroMinisterioCelulas
        : (valor) => String(valor || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

    let ministerioActivo = '';
    if (typeof window.obtenerMinisterioCelulasActivo === 'function') {
        ministerioActivo = String(window.obtenerMinisterioCelulasActivo('reporteCelulasFiltroMinisterioSemanasRed') || '').trim();
    }
    if (ministerioActivo === '') {
        const local = document.getElementById('reporteCelulasFiltroMinisterioSemanasRed');
        if (local && String(local.value || '').trim() !== '') {
            ministerioActivo = String(local.value).trim();
        } else {
            const global = document.getElementById('filtro_ministerio_celulas');
            if (global && String(global.value || '').trim() !== '' && global.selectedIndex >= 0) {
                ministerioActivo = String(global.options[global.selectedIndex].textContent || '').trim();
            }
        }
    }
    const nMin = normMin(ministerioActivo);

    const escapar = (valor) => String(valor ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const tabla = document.createElement('table');
    tabla.className = 'data-table data-table--compacta-celula table-no-card';
    tabla.innerHTML = '<thead><tr><th>Ministerio</th><th>Célula</th><th>Red</th><th>Sem. sin reportar</th></tr></thead><tbody></tbody>';
    const tbody = tabla.querySelector('tbody');

    list.querySelectorAll('.sem-min-item').forEach((item) => {
        const ministerio = String(item.getAttribute('data-ministerio') || '').trim() || 'Sin ministerio';
        if (nMin !== '' && normMin(ministerio) !== nMin) {
            return;
        }
        if (item.classList.contains('is-report-row-hidden') || item.hidden || item.getAttribute('aria-hidden') === 'true') {
            return;
        }
        const estilo = window.getComputedStyle(item);
        if (estilo.display === 'none' || estilo.visibility === 'hidden') {
            return;
        }

        const filas = item.querySelectorAll('.sem-min-subtabla tbody tr');
        if (!filas.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td>' + escapar(ministerio) + '</td><td colspan="3">No hay células sin reportar</td>';
            tbody.appendChild(tr);
            return;
        }
        filas.forEach((fila) => {
            const celdas = fila.querySelectorAll('td');
            const tr = document.createElement('tr');
            const celula = celdas[0] ? String(celdas[0].textContent || '').trim() : '';
            const red = celdas[1] ? String(celdas[1].textContent || '').trim() : '';
            const semanas = celdas[2] ? String(celdas[2].textContent || '').trim() : '';
            tr.innerHTML = '<td>' + escapar(ministerio) + '</td><td>' + escapar(celula) + '</td><td>' + escapar(red) + '</td><td>' + escapar(semanas) + '</td>';
            tbody.appendChild(tr);
        });
    });

    if (!tbody.querySelector('tr')) {
        return null;
    }
    tabla.dataset.ministerioExport = ministerioActivo;
    return tabla;
};

document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('.js-export-semanas-sin-reportar');
    if (!boton || typeof window.descargarTablaComoImagen !== 'function') {
        return;
    }
    const tabla = construirTablaSemanasSinReportar();
    if (!tabla) {
        alert('No hay filas para exportar con el filtro actual.');
        return;
    }
    const ministerioImg = String(tabla.dataset.ministerioExport || '').trim();
    const tituloImg = ministerioImg !== ''
        ? ('Semanas sin reportar — ' + ministerioImg)
        : 'Semanas sin reportar';
    const baseNombre = ministerioImg !== ''
        ? ('semanas_sin_reportar_' + slugTexto(ministerioImg))
        : 'semanas_sin_reportar';
    const contenedor = boton.closest('.card') || boton.parentElement;
    const host = document.createElement('div');
    host.className = 'table-container';
    host.style.position = 'fixed';
    host.style.left = '-99999px';
    host.appendChild(tabla);
    document.body.appendChild(host);
    window.descargarTablaComoImagen({
        tabla,
        contenedor,
        baseNombre,
        titulo: tituloImg,
        boton,
        exigirVisible: false
    }).finally(() => {
        if (host.parentNode) {
            host.parentNode.removeChild(host);
        }
    });
});

const toggleGanadosSemanaAnteriorBtn = document.getElementById('toggleGanadosSemanaAnteriorBtn');
const reporteGanadosSemanaAnteriorDetalle = document.getElementById('reporteGanadosSemanaAnteriorDetalle');
if (toggleGanadosSemanaAnteriorBtn && reporteGanadosSemanaAnteriorDetalle) {
    toggleGanadosSemanaAnteriorBtn.addEventListener('click', () => {
        const mostrar = reporteGanadosSemanaAnteriorDetalle.style.display === 'none';
        reporteGanadosSemanaAnteriorDetalle.style.display = mostrar ? 'block' : 'none';
        toggleGanadosSemanaAnteriorBtn.textContent = mostrar ? 'Ocultar detalle' : 'Ver detalle';
    });
}

const reporteTarjetaModal = document.getElementById('reporteTarjetaModal');
const reporteTarjetaModalTitle = document.getElementById('reporteTarjetaModalTitle');
const reporteTarjetaModalHead = document.getElementById('reporteTarjetaModalHead');
const reporteTarjetaModalBody = document.getElementById('reporteTarjetaModalBody');
const reporteTarjetaModalTable = document.getElementById('reporteTarjetaModalTable');
const reporteTarjetaModalTableContainer = document.getElementById('reporteTarjetaModalTableContainer');
const reporteTarjetaModalExportBtn = document.getElementById('reporteTarjetaModalExportBtn');

const escapeHtml = (valor) => String(valor ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

const abrirModalTarjeta = (titulo, headers, rows) => {
    if (!reporteTarjetaModal || !reporteTarjetaModalTitle || !reporteTarjetaModalHead || !reporteTarjetaModalBody) {
        return;
    }

    reporteTarjetaModalTitle.textContent = titulo;
    reporteTarjetaModalHead.innerHTML = headers.map((h) => `<th>${escapeHtml(h)}</th>`).join('');

    if (!rows.length) {
        reporteTarjetaModalBody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center">Sin registros para este indicador</td></tr>`;
    } else {
        reporteTarjetaModalBody.innerHTML = rows
            .map((row) => `<tr>${row.map((cell) => `<td>${escapeHtml(cell)}</td>`).join('')}</tr>`)
            .join('');
    }

    reporteTarjetaModal.classList.add('is-open');
    reporteTarjetaModal.setAttribute('aria-hidden', 'false');
};

const cerrarModalTarjeta = () => {
    if (!reporteTarjetaModal) {
        return;
    }
    reporteTarjetaModal.classList.remove('is-open');
    reporteTarjetaModal.setAttribute('aria-hidden', 'true');
};

document.querySelectorAll('[data-reporte-tarjeta-close="1"]').forEach((btn) => {
    btn.addEventListener('click', cerrarModalTarjeta);
});

if (reporteTarjetaModalExportBtn) {
    reporteTarjetaModalExportBtn.addEventListener('click', async () => {
        const titulo = reporteTarjetaModalTitle ? String(reporteTarjetaModalTitle.textContent || '').trim() : '';
        const baseNombre = slugTexto(titulo) || 'detalle_tarjeta';
        await descargarTablaComoImagen({
            tabla: reporteTarjetaModalTable,
            contenedor: reporteTarjetaModalTableContainer,
            baseNombre,
            titulo,
            boton: reporteTarjetaModalExportBtn,
            exigirVisible: false
        });
    });
}

const etiquetaProgramaEscuela = (programaRaw) => {
    const mapa = {
        universidad_vida: 'Universidad de la Vida',
        encuentro: 'Encuentro',
        bautismo: 'Bautismo',
        capacitacion_destino: 'Capacitación Destino',
        capacitacion_destino_nivel_1: 'Capacitación Destino - Nivel 1',
        capacitacion_destino_nivel_2: 'Capacitación Destino - Nivel 2',
        capacitacion_destino_nivel_3: 'Capacitación Destino - Nivel 3'
    };
    const key = String(programaRaw || '');
    return mapa[key] || key;
};

document.querySelectorAll('.js-kpi-modal').forEach((btn) => {
    btn.addEventListener('click', () => {
        const kpi = String(btn.dataset.kpi || '').trim();
        if (!kpi) {
            return;
        }

        if (tipoReporte === 'escuelas') {
            if (kpi === 'consolidar_modulo') {
                const rowsConsolidar = (Array.isArray(inscripcionesEscuelasData) ? inscripcionesEscuelasData : [])
                    .filter((item) => {
                        const prog = String(item.Programa || '');
                        return prog === 'universidad_vida' || prog === 'encuentro' || prog === 'bautismo';
                    })
                    .map((item) => [
                        String(item.Fecha_Registro || '').slice(0, 16),
                        item.Nombre || '',
                        item.Lider || 'Sin líder',
                        item.Nombre_Ministerio || 'Sin ministerio',
                        etiquetaProgramaEscuela(item.Programa || ''),
                        String(item.Asistio_Clase || '') === '1' ? 'Sí' : (String(item.Asistio_Clase || '') === '0' ? 'No' : 'Pendiente')
                    ]);

                abrirModalTarjeta('Escuelas · Módulo Consolidar (Universidad de la Vida)', ['Fecha', 'Nombre', 'Líder', 'Ministerio', 'Programa', 'Asistencia'], rowsConsolidar);
                return;
            }

            if (kpi === 'discipular_modulo') {
                const rowsDiscipular = (Array.isArray(inscripcionesEscuelasData) ? inscripcionesEscuelasData : [])
                    .filter((item) => {
                        const prog = String(item.Programa || '');
                        return prog.indexOf('capacitacion_destino') === 0;
                    })
                    .map((item) => [
                        String(item.Fecha_Registro || '').slice(0, 16),
                        item.Nombre || '',
                        item.Lider || 'Sin líder',
                        item.Nombre_Ministerio || 'Sin ministerio',
                        etiquetaProgramaEscuela(item.Programa || ''),
                        String(item.Asistio_Clase || '') === '1' ? 'Sí' : (String(item.Asistio_Clase || '') === '0' ? 'No' : 'Pendiente')
                    ]);

                abrirModalTarjeta('Escuelas · Módulo Discipular (Capacitación Destino)', ['Fecha', 'Nombre', 'Líder', 'Ministerio', 'Programa', 'Asistencia'], rowsDiscipular);
                return;
            }

            if (kpi === 'uv') {
                const rowsUv = (Array.isArray(reporteEscuelasUv.rows) ? reporteEscuelasUv.rows : []).map((item) => [
                    item.nombre || '',
                    item.ministerio || 'Sin ministerio',
                    item.lider || 'Sin líder',
                    item.celula || 'Sin célula',
                    item.va ? 'Sí' : 'No'
                ]);
                abrirModalTarjeta('Escuelas · Universidad de la Vida', ['Persona', 'Ministerio', 'Líder', 'Célula', 'Asiste'], rowsUv);
                return;
            }

            let filtroPrograma = '';
            if (kpi === 'encuentro') {
                filtroPrograma = 'encuentro';
            } else if (kpi === 'bautismo') {
                filtroPrograma = 'bautismo';
            } else if (kpi === 'capacitacion_destino') {
                filtroPrograma = 'capacitacion_destino';
            }

            if (kpi === 'total_inscripciones') {
                const rowsResumen = [
                    ['Universidad de la Vida', parseInt(resumenEscuelasInscripciones.universidad_vida || 0, 10)],
                    ['Encuentro', parseInt(resumenEscuelasInscripciones.encuentro || 0, 10)],
                    ['Bautismo', parseInt(resumenEscuelasInscripciones.bautismo || 0, 10)],
                    ['Capacitación Destino', parseInt(resumenEscuelasInscripciones.capacitacion_destino || 0, 10)],
                    ['Subtotal registro público', parseInt(escuelasTotalRegistroPublico || 0, 10)],
                    ['Subtotal otra tabla', parseInt(escuelasTotalOtraTabla || 0, 10)],
                    ['TOTAL GENERAL', parseInt(escuelasTotalGeneral || 0, 10)]
                ];
                abrirModalTarjeta('Escuelas · Total de inscripciones', ['Programa', 'Cantidad'], rowsResumen);
                return;
            }

            const rowsPrograma = (Array.isArray(inscripcionesEscuelasData) ? inscripcionesEscuelasData : [])
                .filter((item) => {
                    const prog = String(item.Programa || '');
                    if (filtroPrograma === 'capacitacion_destino') {
                        return prog.indexOf('capacitacion_destino') === 0;
                    }
                    return prog === filtroPrograma;
                })
                .map((item) => [
                    String(item.Fecha_Registro || '').slice(0, 16),
                    item.Nombre || '',
                    item.Lider || 'Sin líder',
                    item.Nombre_Ministerio || 'Sin ministerio',
                    etiquetaProgramaEscuela(item.Programa || ''),
                    String(item.Asistio_Clase || '') === '1' ? 'Sí' : (String(item.Asistio_Clase || '') === '0' ? 'No' : 'Pendiente')
                ]);

            const tituloPrograma = kpi === 'encuentro'
                ? 'Escuelas · Encuentro'
                : (kpi === 'bautismo' ? 'Escuelas · Bautismo' : 'Escuelas · Capacitación Destino');
            abrirModalTarjeta(tituloPrograma, ['Fecha', 'Nombre', 'Líder', 'Ministerio', 'Programa', 'Asistencia'], rowsPrograma);
            return;
        }

        if (tipoReporte === 'celulas') {
            const titulosKpiCelulas = {
                total_celulas: 'Células abiertas',
                nuevas_semestre: 'Células nuevas en el semestre',
                cerradas_semestre: 'Células cerradas en el semestre',
                reportadas_semana: 'Células reportadas en el período',
                no_reportadas_semana: 'Células no reportadas en el período',
                entregaron_sobre_sin_reportar: 'Entregaron sobre sin reportar célula',
                reportaron_sin_entregar_sobre: 'Reportaron pero no entregaron sobre',
                promedio_asistencia: 'Promedio de asistencia'
            };
            const detalleKpi = ((indicadoresCelulas && indicadoresCelulas.detalle) ? indicadoresCelulas.detalle : {})[kpi] || [];
            if (kpi === 'promedio_asistencia') {
                abrirModalTarjeta(titulosKpiCelulas[kpi], ['Indicador', 'Valor'], [['Promedio asistencia', String(<?= json_encode($promedioAsistencia) ?>) + '%']]);
                return;
            }
            const usaFecha = kpi === 'nuevas_semestre' || kpi === 'cerradas_semestre';
            const usaSobre = kpi === 'reportadas_semana' || kpi === 'no_reportadas_semana'
                || kpi === 'entregaron_sobre_sin_reportar' || kpi === 'reportaron_sin_entregar_sobre';
            const headers = ['Célula', 'Ministerio', 'Asistentes'];
            if (usaFecha) {
                headers.push('Fecha');
            }
            if (usaSobre) {
                headers.push('Entregó sobre', 'Observaciones');
            }
            const rows = (Array.isArray(detalleKpi) ? detalleKpi : []).map((item) => {
                const resumenAsistentes = item.resumen_asistentes
                    || ('De ' + String(item.asistentes != null ? item.asistentes : 0) + ', asistieron ' + String(item.asistieron != null ? item.asistieron : 0));
                const fila = [
                    item.celula || 'Sin nombre',
                    item.ministerio || 'Sin ministerio',
                    resumenAsistentes
                ];
                if (usaFecha) {
                    fila.push(item.fecha || '');
                }
                if (usaSobre) {
                    fila.push(item.entrego_sobre || 'No');
                    fila.push(item.observaciones || 'Sin observaciones');
                }
                return fila;
            });
            abrirModalTarjeta(titulosKpiCelulas[kpi] || 'Células', headers, rows);
            return;
        }
    });
});

if (tipoReporte === 'personas') {
    let graficosPersonasRenderizados = false;
    const renderGraficosPersonas = () => {
        if (graficosPersonasRenderizados || typeof ApexCharts === 'undefined') {
            return;
        }

        const chartAlmasMinisterioEl = document.querySelector('#chartAlmasMinisterio');
        if (chartAlmasMinisterioEl) {
            new ApexCharts(chartAlmasMinisterioEl, {
                chart: { type: 'bar', height: 330 },
                series: [{
                    name: 'Total',
                    data: almasGanadas.map(x => parseInt(x.Total || 0, 10))
                }],
                xaxis: { categories: almasGanadas.map(x => x.Nombre_Ministerio || 'Sin ministerio') },
                colors: ['#02a66f']
            }).render();
        }

        const chartResumenGanarEl = document.querySelector('#chartResumenGanar');
        if (chartResumenGanarEl) {
            new ApexCharts(chartResumenGanarEl, {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                series: [{
                    name: 'Personas',
                    data: [
                        parseInt(resumenOrigen.Ganados_Celula || 0, 10),
                        parseInt((resumenOrigen.Ganados_Domingo ?? resumenOrigen.Ganados_Iglesia) || 0, 10),
                        parseInt(resumenOrigen.Ganados_Somos_Uno || 0, 10),
                        parseInt(resumenOrigen.Ganados_Otros || 0, 10),
                        parseInt(resumenOrigen.Asignados || 0, 10)
                    ]
                }],
                xaxis: { categories: ['Ganados en célula', 'Ganados en iglesia', 'Somos Uno', 'Otros', 'Asignados'] },
                dataLabels: { enabled: true },
                colors: ['#3b82f6'],
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    labels: { formatter: (v) => Math.round(v) }
                }
            }).render();
        }

        graficosPersonasRenderizados = true;
    };

    window.__renderReportCharts = renderGraficosPersonas;

    const botonesKpiDetalle = document.querySelectorAll('.js-kpi-detalle');
    const reporteDetalleModal = document.querySelector('#reporteDetalleModal');
    const reporteDetalleModalBody = document.querySelector('#reporteDetalleModalBody');
    const reporteDetalleModalTitle = document.querySelector('#reporteDetalleModalTitle');
    const reporteDetalleModalClose = document.querySelectorAll('[data-reporte-close="1"]');
    const reporteDetalleFiltroTexto = document.querySelector('#reporteDetalleFiltroTexto');
    const reporteDetalleFiltroMinisterio = document.querySelector('#reporteDetalleFiltroMinisterio');
    const reporteDetalleFiltroProceso = document.querySelector('#reporteDetalleFiltroProceso');
    const reporteDetalleFiltroReset = document.querySelector('#reporteDetalleFiltroReset');

    const escaparHtml = (valor) => String(valor || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const etiquetasOrigen = {
        celula: 'Ganados en célula',
        iglesia: 'Ganados en iglesia',
        domingo: 'Ganados en iglesia',
        somos_uno: 'Somos Uno',
        otros: 'Otros',
        asignados: 'Asignados',
        todos: 'Todos los orígenes',
        hombres_anio: 'Ganados en el año (Hombres)',
        mujeres_anio: 'Ganados en el año (Mujeres)'
    };

    const nombresMesMinisterial = {
        0: 'Anual', 1: 'Enero', 2: 'Febrero', 3: 'Marzo', 4: 'Abril', 5: 'Mayo', 6: 'Junio',
        7: 'Julio', 8: 'Agosto', 9: 'Septiembre', 10: 'Octubre', 11: 'Noviembre', 12: 'Diciembre'
    };

    const etiquetasColMinisterial = {
        ganar: { gi: 'Ganados Iglesia', gc: 'Ganados Célula', fv: 'Fonovisitas', v: 'Visitas', total: 'Total' },
        consolidar: { uv: 'Universidad de la Vida', e: 'Encuentro', b: 'Bautismo', total: 'Total' },
        discipular: { cdm12: 'CD-M1-2', cdm34: 'CD-M3-4', cdm56: 'CD-M5-6', total: 'Total' },
        enviar: { celulas: '# Células', total: 'Total' }
    };

    const construirFilaPersona = (item) => {
        const nombre = String(item.nombre || `${item.Nombre || ''} ${item.Apellido || ''}`.trim() || 'Sin nombre');
        const lider = String(item.lider || item.Nombre_Lider || 'Sin líder');
        const redLider = String(item.red_lider || '');
        const liderConRed = redLider === 'hombres'
            ? lider + ' (Red Hombres)'
            : (redLider === 'mujeres' ? lider + ' (Red Mujeres)' : lider);
        const celula = String(item.celula || item.Nombre_Celula || 'Sin célula');
        const ministerio = String(item.ministerio || item.Nombre_Ministerio || 'Sin ministerio');
        const origen = String(item.origen_label || '').trim();
        const procesoBase = String(item.proceso || item.Proceso || '');
        const proceso = origen !== '' ? (origen + (procesoBase !== '' ? ' · ' + procesoBase : '')) : procesoBase;
        const fecha = String(item.fecha_registro || item.Fecha_Registro || '');
        return `<tr><td>${escaparHtml(nombre)}</td><td>${escaparHtml(liderConRed)}</td><td>${escaparHtml(celula)}</td><td>${escaparHtml(ministerio)}</td><td>${escaparHtml(proceso)}</td><td>${escaparHtml(fecha)}</td></tr>`;
    };

    const reconstruirOpcionesFiltrosDetalle = () => {
        if (!reporteDetalleModalBody || !reporteDetalleFiltroMinisterio || !reporteDetalleFiltroProceso) {
            return;
        }

        const ministerios = new Set();
        const procesos = new Set();
        const filas = Array.from(reporteDetalleModalBody.querySelectorAll('tr'));

        filas.forEach((fila) => {
            const celdas = fila.querySelectorAll('td');
            if (celdas.length < 6 || celdas[0].hasAttribute('colspan')) {
                return;
            }
            const ministerio = String(celdas[3].textContent || '').trim();
            const proceso = String(celdas[4].textContent || '').trim();
            if (ministerio !== '') {
                ministerios.add(ministerio);
            }
            if (proceso !== '') {
                procesos.add(proceso);
            }
        });

        const llenarSelect = (selectEl, valores, labelTodos) => {
            const valorActual = String(selectEl.value || '');
            selectEl.innerHTML = '';
            const optTodos = document.createElement('option');
            optTodos.value = '';
            optTodos.textContent = labelTodos;
            selectEl.appendChild(optTodos);

            Array.from(valores).sort((a, b) => a.localeCompare(b, 'es')).forEach((valor) => {
                const opt = document.createElement('option');
                opt.value = valor;
                opt.textContent = valor;
                selectEl.appendChild(opt);
            });

            if (valorActual !== '' && Array.from(valores).includes(valorActual)) {
                selectEl.value = valorActual;
            }
        };

        llenarSelect(reporteDetalleFiltroMinisterio, ministerios, 'Todos');
        llenarSelect(reporteDetalleFiltroProceso, procesos, 'Todos');
    };

    const aplicarFiltrosDetalle = () => {
        if (!reporteDetalleModalBody) {
            return;
        }

        const texto = String(reporteDetalleFiltroTexto ? reporteDetalleFiltroTexto.value : '').trim().toLowerCase();
        const ministerioFiltro = String(reporteDetalleFiltroMinisterio ? reporteDetalleFiltroMinisterio.value : '').trim();
        const procesoFiltro = String(reporteDetalleFiltroProceso ? reporteDetalleFiltroProceso.value : '').trim();

        let visibles = 0;
        const filas = Array.from(reporteDetalleModalBody.querySelectorAll('tr'));
        filas.forEach((fila) => {
            if (fila.getAttribute('data-filter-empty') === '1') {
                fila.remove();
                return;
            }

            const celdas = fila.querySelectorAll('td');
            if (celdas.length < 6 || celdas[0].hasAttribute('colspan')) {
                return;
            }

            const textoFila = String(fila.textContent || '').toLowerCase();
            const ministerioFila = String(celdas[3].textContent || '').trim();
            const procesoFila = String(celdas[4].textContent || '').trim();

            const coincideTexto = texto === '' || textoFila.includes(texto);
            const coincideMinisterio = ministerioFiltro === '' || ministerioFila === ministerioFiltro;
            const coincideProceso = procesoFiltro === '' || procesoFila === procesoFiltro;
            const mostrar = coincideTexto && coincideMinisterio && coincideProceso;

            fila.style.display = mostrar ? '' : 'none';
            if (mostrar) {
                visibles += 1;
            }
        });

        const filasDatos = Array.from(reporteDetalleModalBody.querySelectorAll('tr')).filter((fila) => {
            const celdas = fila.querySelectorAll('td');
            return celdas.length >= 6 && !celdas[0].hasAttribute('colspan');
        });

        if (filasDatos.length > 0 && visibles === 0) {
            const vacio = document.createElement('tr');
            vacio.setAttribute('data-filter-empty', '1');
            vacio.innerHTML = '<td colspan="6" class="text-center">Sin resultados con los filtros aplicados</td>';
            reporteDetalleModalBody.appendChild(vacio);
        }
    };

    const prepararFiltrosDetalleModal = () => {
        if (reporteDetalleFiltroTexto) {
            reporteDetalleFiltroTexto.value = '';
        }
        if (reporteDetalleFiltroMinisterio) {
            reporteDetalleFiltroMinisterio.value = '';
        }
        if (reporteDetalleFiltroProceso) {
            reporteDetalleFiltroProceso.value = '';
        }
        reconstruirOpcionesFiltrosDetalle();
        aplicarFiltrosDetalle();
    };

    const abrirDetalleKpi = (origen) => {
        if (!reporteDetalleModal || !reporteDetalleModalBody || !reporteDetalleModalTitle) {
            return;
        }

        let filas = [];
        if (origen === 'todos') {
            const combinadas = [
                ...(Array.isArray(detalleOrigenGanados.celula) ? detalleOrigenGanados.celula : []),
                ...(Array.isArray(detalleOrigenGanados.iglesia) ? detalleOrigenGanados.iglesia : []),
                ...(Array.isArray(detalleOrigenGanados.somos_uno) ? detalleOrigenGanados.somos_uno : []),
                ...(Array.isArray(detalleOrigenGanados.otros) ? detalleOrigenGanados.otros : []),
                ...(Array.isArray(detalleOrigenGanados.asignados) ? detalleOrigenGanados.asignados : [])
            ];

            const unicos = new Map();
            combinadas.forEach((item) => {
                const idPersona = String(item.Id_Persona || item.id_persona || '').trim();
                const llave = idPersona !== ''
                    ? `id:${idPersona}`
                    : `row:${String(item.Nombre || '')}:${String(item.Apellido || '')}:${String(item.Fecha_Registro || '')}`;
                if (!unicos.has(llave)) {
                    unicos.set(llave, item);
                }
            });
            filas = Array.from(unicos.values());
        } else {
            filas = Array.isArray(detalleOrigenGanados[origen]) ? detalleOrigenGanados[origen] : [];
        }
        reporteDetalleModalTitle.textContent = etiquetasOrigen[origen] || 'Detalle del reporte';

        if (!filas.length) {
            reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin registros para este rango</td></tr>';
        } else {
            reporteDetalleModalBody.innerHTML = filas.map((item) => {
                const persona = escaparHtml(`${item.Nombre || ''} ${item.Apellido || ''}`.trim() || 'Sin nombre');
                const lider = escaparHtml(item.Nombre_Lider || 'Sin líder');
                const celula = escaparHtml(item.Nombre_Celula || 'Sin célula');
                const ministerio = escaparHtml(item.Nombre_Ministerio || 'Sin ministerio');
                const proceso = escaparHtml(item.Proceso || '');
                const fecha = escaparHtml(item.Fecha_Registro || '');

                return `<tr><td>${persona}</td><td>${lider}</td><td>${celula}</td><td>${ministerio}</td><td>${proceso}</td><td>${fecha}</td></tr>`;
            }).join('');
        }

        prepararFiltrosDetalleModal();

        reporteDetalleModal.classList.add('is-open');
        reporteDetalleModal.setAttribute('aria-hidden', 'false');
    };

    const cerrarDetalleKpi = () => {
        if (!reporteDetalleModal) {
            return;
        }
        reporteDetalleModal.classList.remove('is-open');
        reporteDetalleModal.setAttribute('aria-hidden', 'true');
    };

    botonesKpiDetalle.forEach((boton) => {
        boton.addEventListener('click', () => {
            abrirDetalleKpi(String(boton.dataset.origen || ''));
        });
    });

    document.querySelectorAll('.js-ganados-fin-ministerio').forEach((boton) => {
        boton.addEventListener('click', () => {
            const ministerio = String(boton.dataset.ministerio || 'Sin ministerio');
            let filas = Array.isArray(detallesGanadosFinSemana[ministerio]) ? detallesGanadosFinSemana[ministerio] : [];
            if (filtroGeneroGanadosFin !== 'todos') {
                filas = filas.filter((item) => String(item.red_lider || item.genero_clave || '') === filtroGeneroGanadosFin);
            }
            reporteDetalleModalTitle.textContent = `Ganados fin de semana - ${ministerio}`;
            if (!filas.length) {
                reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin personas para este ministerio</td></tr>';
            } else {
                reporteDetalleModalBody.innerHTML = filas.map(construirFilaPersona).join('');
            }

            prepararFiltrosDetalleModal();

            reporteDetalleModal.classList.add('is-open');
            reporteDetalleModal.setAttribute('aria-hidden', 'false');
        });
    });

    let filtroGeneroGanadosFin = 'todos';
    const tbodyLideres12Ganados = document.getElementById('tablaGanadosLideres12SemanaBody');
    const lideres12Abiertos = {};

    const etiquetaRedGanados = (red) => {
        if (red === 'hombres') {
            return 'Red Hombres';
        }
        if (red === 'mujeres') {
            return 'Red Mujeres';
        }
        return 'Sin red';
    };

    const listaLideres12Filtrada = () => {
        const lista = Array.isArray(arbolLideres12GanadosFinSemana) ? arbolLideres12GanadosFinSemana : [];
        if (filtroGeneroGanadosFin === 'todos') {
            return lista.filter((nodo) => (intSafe(nodo.ganados) > 0));
        }
        return lista.filter((nodo) => String(nodo.red || '') === filtroGeneroGanadosFin && intSafe(nodo.ganados) > 0);
    };

    const intSafe = (valor) => {
        const n = parseInt(valor, 10);
        return Number.isFinite(n) ? n : 0;
    };

    const pintarTablaLideres12Ganados = () => {
        if (!tbodyLideres12Ganados) {
            return;
        }
        const lista = listaLideres12Filtrada();
        if (!lista.length) {
            tbodyLideres12Ganados.innerHTML = '<tr><td colspan="6" class="text-center">Sin ganados de iglesia ni célula para este filtro.</td></tr>';
            return;
        }

        tbodyLideres12Ganados.innerHTML = lista.map((nodo) => {
            const clave = String(nodo.key || '');
            const abierto = !!lideres12Abiertos[clave];
            const nombre = escaparHtml(nodo.nombre || 'Líder de 12');
            const ministerio = escaparHtml(nodo.ministerio || 'Sin ministerio');
            const red = etiquetaRedGanados(String(nodo.red || ''));
            const chevron = abierto ? '▾' : '▸';
            let html = `<tr class="rpt-ganados-12-row" data-key="${escaparHtml(clave)}">
                <td>
                    <button type="button" class="report-link-button js-ganados-fin-12" data-key="${escaparHtml(clave)}">${chevron} ${nombre}</button>
                </td>
                <td>${ministerio}</td>
                <td>${escaparHtml(red)}</td>
                <td><strong>${intSafe(nodo.ganados)}</strong></td>
                <td>${intSafe(nodo.ganados_iglesia)}</td>
                <td>${intSafe(nodo.ganados_celula)}</td>
            </tr>`;
            if (abierto) {
                const subs = Array.isArray(nodo.sublideres) ? nodo.sublideres : [];
                if (!subs.length) {
                    html += `<tr class="rpt-ganados-sub-row"><td colspan="6" class="rpt-ganados-sub-vacio">Sin sublíderes con ganados</td></tr>`;
                } else {
                    html += subs.map((sub) => {
                        const claveSub = escaparHtml(sub.key || '');
                        return `<tr class="rpt-ganados-sub-row">
                            <td class="rpt-ganados-sub-nombre">
                                <button type="button" class="report-link-button js-ganados-fin-sub" data-key="${claveSub}">${escaparHtml(sub.nombre || 'Sublíder')}</button>
                            </td>
                            <td></td>
                            <td></td>
                            <td>${intSafe(sub.ganados)}</td>
                            <td>${intSafe(sub.ganados_iglesia)}</td>
                            <td>${intSafe(sub.ganados_celula)}</td>
                        </tr>`;
                    }).join('');
                }
            }
            return html;
        }).join('');
    };

    const buscarSubliderPorClave = (clave) => {
        const lista = Array.isArray(arbolLideres12GanadosFinSemana) ? arbolLideres12GanadosFinSemana : [];
        for (let i = 0; i < lista.length; i += 1) {
            const subs = Array.isArray(lista[i].sublideres) ? lista[i].sublideres : [];
            for (let j = 0; j < subs.length; j += 1) {
                if (String(subs[j].key || '') === clave) {
                    return { doce: lista[i], sub: subs[j] };
                }
            }
        }
        return null;
    };

    document.querySelectorAll('.rpt-ganados-filtro').forEach((boton) => {
        boton.addEventListener('click', () => {
            filtroGeneroGanadosFin = String(boton.getAttribute('data-genero') || 'todos');
            document.querySelectorAll('.rpt-ganados-filtro').forEach((otro) => {
                otro.classList.toggle('is-active', otro === boton);
            });
            pintarTablaLideres12Ganados();
        });
    });

    if (tbodyLideres12Ganados) {
        tbodyLideres12Ganados.addEventListener('click', (evento) => {
            const boton12 = evento.target.closest('.js-ganados-fin-12');
            if (boton12) {
                const clave = String(boton12.getAttribute('data-key') || '');
                lideres12Abiertos[clave] = !lideres12Abiertos[clave];
                pintarTablaLideres12Ganados();
                return;
            }
            const botonSub = evento.target.closest('.js-ganados-fin-sub');
            if (!botonSub || !reporteDetalleModalBody) {
                return;
            }
            const hallado = buscarSubliderPorClave(String(botonSub.getAttribute('data-key') || ''));
            const filas = hallado && Array.isArray(hallado.sub.personas) ? hallado.sub.personas : [];
            const titulo12 = hallado ? hallado.doce.nombre : '';
            const tituloSub = hallado ? hallado.sub.nombre : 'Sublíder';
            reporteDetalleModalTitle.textContent = `Ganados · ${tituloSub} (bajo ${titulo12})`;
            if (!filas.length) {
                reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin personas</td></tr>';
            } else {
                reporteDetalleModalBody.innerHTML = filas.map(construirFilaPersona).join('');
            }
            prepararFiltrosDetalleModal();
            reporteDetalleModal.classList.add('is-open');
            reporteDetalleModal.setAttribute('aria-hidden', 'false');
        });
        pintarTablaLideres12Ganados();
    }

    document.querySelectorAll('.js-open-ministerial').forEach((boton) => {
        boton.addEventListener('click', () => {
            const tabla = String(boton.dataset.tabla || '');
            const col = String(boton.dataset.col || '');
            const mes = parseInt(boton.dataset.mes || '0', 10);
            const datos = ((detallesTablasMinisterial[tabla] || {})[col] || {});
            const filas = mes === 0 ? Object.values(datos).flat() : (datos[mes] || []);
            const etiquetaCol = ((etiquetasColMinisterial[tabla] || {})[col]) || col;
            reporteDetalleModalTitle.textContent = `${String(tabla || '').toUpperCase()} - ${etiquetaCol} - ${nombresMesMinisterial[mes] || ''}`;
            if (!filas.length) {
                reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin personas para este filtro</td></tr>';
            } else {
                reporteDetalleModalBody.innerHTML = filas.map(construirFilaPersona).join('');
            }
            prepararFiltrosDetalleModal();
            reporteDetalleModal.classList.add('is-open');
            reporteDetalleModal.setAttribute('aria-hidden', 'false');
        });
    });

    document.querySelectorAll('.js-open-ganancia-main').forEach((boton) => {
        boton.addEventListener('click', () => {
            const ministerio = String(boton.dataset.ministerio || '');
            const col = String(boton.dataset.col || '');
            const mes = parseInt(boton.dataset.mes || '0', 10);
            let filas;
            if (ministerio === '__todos__') {
                const allMins = Object.values(detallesGananciaMinisterial);
                const allCols = allMins.map((m) => (m[col] || {}));
                filas = mes === 0 ? allCols.flatMap((c) => Object.values(c)).flat() : allCols.flatMap((c) => (c[mes] || []));
            } else {
                const datos = ((detallesGananciaMinisterial[ministerio] || {})[col] || {});
                filas = mes === 0 ? Object.values(datos).flat() : (datos[mes] || []);
            }
            const etiquetaCol = col === 'celula' ? 'Ganados Célula' : (col === 'iglesia' ? 'Ganados Iglesia' : 'Total');
            const etiquetaMinisterio = ministerio === '__todos__' ? 'Todos los ministerios' : ministerio;
            reporteDetalleModalTitle.textContent = `GANANCIA - ${etiquetaMinisterio} - ${etiquetaCol} - ${nombresMesMinisterial[mes] || ''}`;
            if (!filas.length) {
                reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin personas para este filtro</td></tr>';
            } else {
                reporteDetalleModalBody.innerHTML = filas.map(construirFilaPersona).join('');
            }
            prepararFiltrosDetalleModal();
            reporteDetalleModal.classList.add('is-open');
            reporteDetalleModal.setAttribute('aria-hidden', 'false');
        });
    });

    const etiquetasEscalera = {
        Ganar: 'Ganar',
        Consolidar: 'Consolidar',
        Discipular: 'Discipular',
        Enviar: 'Enviar',
        sin_etapa: 'Sin etapa'
    };

    const abrirDetalleEscalera = (titulo, filas) => {
        if (!reporteDetalleModal || !reporteDetalleModalBody || !reporteDetalleModalTitle) {
            return;
        }

        reporteDetalleModalTitle.textContent = titulo;

        if (!Array.isArray(filas) || !filas.length) {
            reporteDetalleModalBody.innerHTML = '<tr><td colspan="6" class="text-center">Sin personas para este filtro</td></tr>';
        } else {
            reporteDetalleModalBody.innerHTML = filas.map((item) => {
                const persona = escaparHtml(`${item.Nombre || ''} ${item.Apellido || ''}`.trim() || 'Sin nombre');
                const lider = escaparHtml(item.Nombre_Lider || 'Sin líder');
                const celula = escaparHtml(item.Nombre_Celula || 'Sin célula');
                const ministerio = escaparHtml(item.Nombre_Ministerio || 'Sin ministerio');
                const proceso = escaparHtml(item.Proceso || '');
                const fecha = escaparHtml(item.Fecha_Registro || '');
                return `<tr><td>${persona}</td><td>${lider}</td><td>${celula}</td><td>${ministerio}</td><td>${proceso}</td><td>${fecha}</td></tr>`;
            }).join('');
        }

        prepararFiltrosDetalleModal();

        reporteDetalleModal.classList.add('is-open');
        reporteDetalleModal.setAttribute('aria-hidden', 'false');
    };

    if (reporteDetalleFiltroTexto) {
        reporteDetalleFiltroTexto.addEventListener('input', aplicarFiltrosDetalle);
    }
    if (reporteDetalleFiltroMinisterio) {
        reporteDetalleFiltroMinisterio.addEventListener('change', aplicarFiltrosDetalle);
    }
    if (reporteDetalleFiltroProceso) {
        reporteDetalleFiltroProceso.addEventListener('change', aplicarFiltrosDetalle);
    }
    if (reporteDetalleFiltroReset) {
        reporteDetalleFiltroReset.addEventListener('click', () => {
            if (reporteDetalleFiltroTexto) {
                reporteDetalleFiltroTexto.value = '';
            }
            if (reporteDetalleFiltroMinisterio) {
                reporteDetalleFiltroMinisterio.value = '';
            }
            if (reporteDetalleFiltroProceso) {
                reporteDetalleFiltroProceso.value = '';
            }
            aplicarFiltrosDetalle();
        });
    }

    document.querySelectorAll('.js-escalera-detalle-etapa').forEach((boton) => {
        boton.addEventListener('click', () => {
            const etapa = String(boton.dataset.etapa || '');
            const filas = Array.isArray(detalleEscaleraEtapa[etapa]) ? detalleEscaleraEtapa[etapa] : [];
            abrirDetalleEscalera(`Escalera del Éxito - ${etiquetasEscalera[etapa] || etapa}`, filas);
        });
    });

    document.querySelectorAll('.js-escalera-detalle-peldano').forEach((boton) => {
        boton.addEventListener('click', () => {
            const etapa = String(boton.dataset.etapa || '');
            const peldano = String(boton.dataset.peldano || '');
            const filas = Array.isArray((detalleEscaleraPeldanos[etapa] || {})[peldano]) ? (detalleEscaleraPeldanos[etapa] || {})[peldano] : [];
            abrirDetalleEscalera(`Escalera - ${etapa} / ${peldano}`, filas);
        });
    });

    reporteDetalleModalClose.forEach((boton) => {
        boton.addEventListener('click', cerrarDetalleKpi);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && reporteDetalleModal && reporteDetalleModal.classList.contains('is-open')) {
            cerrarDetalleKpi();
        }
    });

    const botonesMinisterioGanar = document.querySelectorAll('.js-ministerio-ganar');
    const panelDetalleGanar = document.querySelector('#detalleMinisterioGanar');
    const bodyDetalleGanar = document.querySelector('#detalleMinisterioGanarBody');
    const tituloDetalleGanar = document.querySelector('#detalleMinisterioGanarTitulo');
    const cerrarDetalleGanar = document.querySelector('#detalleMinisterioGanarCerrar');

    const mostrarDetalleMinisterioGanar = (ministerio) => {
        if (!panelDetalleGanar || !bodyDetalleGanar || !tituloDetalleGanar) {
            return;
        }

        const detalle = detalleLideresGanar[ministerio] || [];
        tituloDetalleGanar.textContent = `Líderes con ganados - ${ministerio}`;

        if (!detalle.length) {
            bodyDetalleGanar.innerHTML = '<tr><td colspan="2" class="text-center">Sin ganados para este ministerio</td></tr>';
        } else {
            bodyDetalleGanar.innerHTML = detalle.map((item) => {
                const lider = String(item.lider || 'Sin líder')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
                const cantidad = parseInt(item.cantidad || 0, 10);
                return `<tr><td>${lider}</td><td><strong>${cantidad}</strong></td></tr>`;
            }).join('');
        }

        panelDetalleGanar.style.display = 'block';
        panelDetalleGanar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    botonesMinisterioGanar.forEach((boton) => {
        boton.addEventListener('click', () => {
            mostrarDetalleMinisterioGanar(String(boton.dataset.ministerio || 'Sin ministerio'));
        });
    });

    if (cerrarDetalleGanar && panelDetalleGanar) {
        cerrarDetalleGanar.addEventListener('click', () => {
            panelDetalleGanar.style.display = 'none';
        });
    }
} else if (tipoReporte === 'escuelas') {
    const chartEscuelas = document.querySelector('#chartEscuelasProgramas');
    if (chartEscuelas && typeof ApexCharts !== 'undefined') {
        new ApexCharts(chartEscuelas, {
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            series: [{
                name: 'Inscripciones',
                data: [
                    parseInt(resumenEscuelasInscripciones.universidad_vida || 0, 10),
                    parseInt(resumenEscuelasInscripciones.encuentro || 0, 10),
                    parseInt(resumenEscuelasInscripciones.bautismo || 0, 10),
                    parseInt(resumenEscuelasInscripciones.capacitacion_destino || 0, 10)
                ]
            }],
            xaxis: { categories: ['Universidad de la Vida', 'Encuentro', 'Bautismo', 'Capacitación Destino'] },
            dataLabels: { enabled: true },
            colors: ['#1d4ed8']
        }).render();
    }
} else {
    const tot = indicadoresCelulas.totales || {};

    const chartIndicadoresEl = document.querySelector('#chartIndicadoresCelulas');
    if (chartIndicadoresEl && typeof ApexCharts !== 'undefined') {
        try {
            new ApexCharts(chartIndicadoresEl, {
        chart: { type: 'bar', height: 300, toolbar: { show: false } },
        series: [{
            name: 'Células',
            data: [
                parseInt(tot.total_celulas || 0, 10),
                parseInt(tot.reportadas_semana || 0, 10),
                parseInt(tot.no_reportadas_semana || 0, 10),
                parseInt(tot.nuevas_semestre || 0, 10),
                parseInt(tot.cerradas_semestre || 0, 10)
            ]
        }],
        xaxis: { categories: ['Total', 'Reportadas', 'No reportadas', 'Nuevas S.', 'Cerradas S.'] },
        dataLabels: { enabled: true },
        colors: ['#2a9d8f']
            }).render();
        } catch (e) {
            console.error('No se pudo renderizar el gráfico de indicadores de células.', e);
        }
    }

    const chartAsistenciaEl = document.querySelector('#chartAsistencia');
    if (chartAsistenciaEl && typeof ApexCharts !== 'undefined') {
        try {
            new ApexCharts(chartAsistenciaEl, {
                chart: { type: 'line', height: 290, toolbar: { show: false } },
                series: [
                    {
                        name: 'Esperadas',
                        type: 'column',
                        data: asistencia.map(x => parseInt(x.Asistencias_Esperadas || 0, 10))
                    },
                    {
                        name: 'Reales',
                        type: 'column',
                        data: asistencia.map(x => parseInt(x.Asistencias_Reales || 0, 10))
                    }
                ],
                xaxis: {
                    categories: etiquetasCelulas,
                    labels: {
                        rotate: -18,
                        hideOverlappingLabels: true,
                        trim: false,
                        style: {
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    labels: {
                        formatter: function(value) {
                            return Math.round(value);
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '44%'
                    }
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center'
                },
                tooltip: {
                    x: {
                        formatter: function(_, { dataPointIndex }) {
                            return nombresCelulas[dataPointIndex] || 'Sin célula';
                        }
                    }
                },
                colors: ['#f59e0b', '#2563eb']
            }).render();
        } catch (e) {
            console.error('No se pudo renderizar el gráfico de asistencia de células.', e);
        }
    }

    const botonesMinisterio = document.querySelectorAll('.js-ministerio-celula');
    const panelDetalle = document.querySelector('#detalleMinisterioCelulas');
    const bodyDetalle = document.querySelector('#detalleMinisterioCelulasBody');
    const tituloDetalle = document.querySelector('#detalleMinisterioCelulasTitulo');
    const cerrarDetalle = document.querySelector('#detalleMinisterioCelulasCerrar');

    const mostrarDetalleMinisterio = (ministerio) => {
        if (!panelDetalle || !bodyDetalle || !tituloDetalle) {
            return;
        }

        const detalle = detalleLideresAperturas[ministerio] || [];
        tituloDetalle.textContent = `Líderes que abrieron células - ${ministerio}`;

        if (!detalle.length) {
            bodyDetalle.innerHTML = '<tr><td colspan="4" class="text-center">Sin aperturas para este ministerio</td></tr>';
        } else {
            let totalCelulas = 0;
            let totalAsistentes = 0;
            let totalNuevas = 0;
            const filas = detalle.map((item) => {
                const lider = String(item.lider || 'Sin líder')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
                const cantidad = parseInt(item.cantidad || 0, 10);
                const asistentes = parseInt(item.asistentes || 0, 10);
                const nuevas = parseInt(item.nuevas || 0, 10);
                totalCelulas += cantidad;
                totalAsistentes += asistentes;
                totalNuevas += nuevas;
                return `<tr><td>${lider}</td><td><strong>${cantidad}</strong></td><td>${asistentes}</td><td>${nuevas}</td></tr>`;
            });
            filas.push(`<tr class="reporte-metas-total-row"><td><strong>TOTAL</strong></td><td><strong>${totalCelulas}</strong></td><td><strong>${totalAsistentes}</strong></td><td><strong>${totalNuevas}</strong></td></tr>`);
            bodyDetalle.innerHTML = filas.join('');
        }

        panelDetalle.style.display = 'block';
        panelDetalle.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    botonesMinisterio.forEach((boton) => {
        boton.addEventListener('click', () => {
            mostrarDetalleMinisterio(String(boton.dataset.ministerio || 'Sin ministerio'));
        });
    });

    if (cerrarDetalle && panelDetalle) {
        cerrarDetalle.addEventListener('click', () => {
            panelDetalle.style.display = 'none';
        });
    }

    const botonesRedCelulas = document.querySelectorAll('.js-red-celulas');
    const normalizarRed = (valor) => String(valor || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();

    const abrirDetalleRedCelulas = (redNombre, totalRed) => {
        const redNorm = normalizarRed(redNombre);
        const filas = (Array.isArray(tablaLideresPorRedTipoData) ? tablaLideresPorRedTipoData : [])
            .filter((item) => normalizarRed(item.red || '') === redNorm)
            .map((item) => ({
                lider: String(item.lider || 'Sin líder'),
                total: parseInt(item.total_celulas || 0, 10),
                jovenes: parseInt(item.celulas_jovenes || 0, 10) + parseInt(item.celulas_rocas || 0, 10),
                kids: parseInt(item.celulas_kids || 0, 10),
                sinClasificar: parseInt(item.celulas_sin_clasificar || 0, 10)
            }))
            .sort((a, b) => {
                const cmpTotal = b.total - a.total;
                if (cmpTotal !== 0) {
                    return cmpTotal;
                }
                return a.lider.localeCompare(b.lider);
            })
            .map((item) => [item.lider, item.total, item.jovenes, item.kids, item.sinClasificar]);

        abrirModalTarjeta(
            `Células por red · ${redNombre} (Total: ${parseInt(totalRed || 0, 10)})`,
            ['Líder', 'Total células', 'Jóvenes (incluye rocas)', 'Kids', 'Sin clasificar'],
            filas
        );
    };

    botonesRedCelulas.forEach((boton) => {
        boton.addEventListener('click', () => {
            abrirDetalleRedCelulas(String(boton.dataset.red || 'Sin red'), parseInt(boton.dataset.total || '0', 10));
        });
    });
}
</script>
<?php
$jsFiltrosCelulas = ROOT . '/public/assets/js/reportes-celulas-filtros.js';
$vFiltrosCelulas = is_file($jsFiltrosCelulas) ? (string)filemtime($jsFiltrosCelulas) : '1';
?>
<script src="<?= PUBLIC_URL ?>assets/js/reportes-celulas-filtros.js?v=<?= htmlspecialchars($vFiltrosCelulas, ENT_QUOTES, 'UTF-8') ?>"></script>

<style>
.report-switcher {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.report-switcher-tab {
    display: inline-flex;
    align-items: center;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #d5dfeb;
    background: #ffffff;
    color: #355070;
    font-weight: 700;
    text-decoration: none;
}

.report-switcher-tab.is-active {
    background: #17324d;
    border-color: #17324d;
    color: #ffffff;
}

.report-table-filters {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.report-table-filters--estado > div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.report-table-filters label {
    font-size: 12px;
    color: #526581;
    font-weight: 600;
}

.report-select-ministerio {
    min-width: 170px;
    border: 1px solid #c7d5e6;
    border-radius: 8px;
    padding: 6px 10px;
    color: #17324d;
    background: #fff;
}

.report-inline-list {
    margin: 0;
    padding-left: 16px;
}

.report-inline-list li {
    margin: 0 0 4px 0;
}

.report-red-groups {
    display: grid;
    gap: 8px;
}

.report-red-group {
    padding: 6px 8px;
    border: 1px dashed #d8e2ef;
    border-radius: 8px;
    background: #f9fcff;
}

.report-red-group__title {
    display: inline-block;
    margin-bottom: 4px;
    font-size: 12px;
    font-weight: 700;
    color: #355070;
}

.report-estado-kpis {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.report-estado-kpi {
    border-radius: 10px;
    padding: 7px 10px;
    font-size: 13px;
    border: 1px solid transparent;
}

.report-estado-kpi--si {
    background: #e8f8ef;
    color: #146c43;
    border-color: #b9e8ce;
}

.report-estado-kpi--no {
    background: #feefef;
    color: #a81f30;
    border-color: #f3c7cd;
}

.estado-group-row td {
    background: #f3f6fb;
    color: #2f4c6d;
    font-weight: 700;
}

.estado-pill {
    display: inline-block;
    border-radius: 999px;
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid transparent;
}

.estado-pill--si {
    background: #e8f8ef;
    color: #146c43;
    border-color: #b9e8ce;
}

.estado-pill--no {
    background: #f2f4f7;
    color: #5f6f85;
    border-color: #d9e1ec;
}

.estado-pill--alerta {
    background: #fff6e8;
    color: #9a5a00;
    border-color: #f0d29b;
}

.report-kpi-button.js-kpi-modal {
    cursor: pointer;
}

#reportesVisualContainer .table-container,
#reportesVisualContainer details {
    display: none;
}

#reportesVisualContainer .table-container.table-container--always-visible {
    display: block !important;
}

#reportesVisualContainer .ganar-extra-section,
#reportesVisualContainer .report-table-only {
    display: none;
}

#reportesVisualContainer .report-chart-only {
    display: none;
}

html.show-report-tables .report-toolbar-card {
    display: none !important;
}

html.show-report-tables #reportesVisualContainer > * {
    display: none !important;
}

html.show-report-tables #reportesVisualContainer .report-table-only {
    display: block !important;
}

html.show-report-tables #reportesVisualContainer .table-container,
html.show-report-tables #reportesVisualContainer details {
    display: block;
}

html.show-report-tables #reportesVisualContainer .report-table-export-bar {
    display: flex !important;
}

html.show-report-tables #reportesVisualContainer .ganar-extra-section {
    display: block !important;
}

.celula-modal .table-container {
    display: block !important;
}

#reportesVisualContainer .btn-chart-toggle,
#reportesVisualContainer .rpt-chart-wrap,
#reportesVisualContainer [id^="chart"] {
    display: none !important;
}

.report-card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    border: 1px solid #e1e9f3;
    box-shadow: 0 10px 26px rgba(17, 42, 72, 0.08);
}

.report-shell-head {
    background: linear-gradient(90deg, #1a4f87 0%, #2f6fae 100%);
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #194a7e;
}

.report-shell-head h2 {
    color: #ffffff;
    margin-bottom: 2px;
}

.report-shell-subtitle {
    color: rgba(235, 243, 255, 0.9);
}

.report-shell-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.report-shell-date {
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 12px;
    font-weight: 700;
}

.report-shell-head .btn.btn-secondary {
    background: #f3f8ff;
    border: 1px solid #d5e4f8;
    color: #1a4f87;
}

.report-top-strip {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    border-bottom: 2px solid #d8e3f2;
    padding-bottom: 8px;
}

.report-top-strip-tab {
    border: 1px solid #b8d0ea;
    background: #eaf3ff;
    color: #1c466f;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 700;
    cursor: default;
}

.report-top-strip-tab.is-active {
    background: #2b6ba7;
    border-color: #255f95;
    color: #ffffff;
}

.report-back-reportes {
    margin-left: auto;
    display: inline-flex;
}

.report-toolbar-card {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 12px;
    flex-wrap: wrap;
}

.report-toolbar-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.report-table-export-bar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 8px;
}

.report-table-export-btn {
    font-size: 12px;
}

.report-icon-btn {
    appearance: none;
    border: 1px solid #c9d8ea;
    background: #ffffff;
    color: #1d446f;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(17, 42, 72, 0.08);
}

.report-icon-btn:hover {
    background: #eef5ff;
}

.report-page-header {
    margin-bottom: 16px;
}

.report-compact-form {
    display: flex;
    align-items: end;
    gap: 14px;
    flex-wrap: wrap;
}

.report-date-group {
    min-width: 280px;
    max-width: 360px;
}

.report-compact-form .filters-actions {
    margin-left: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.report-metas-card {
    padding: 14px;
}

.rpt-mini-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

@media (max-width: 1280px) {
    .rpt-mini-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .rpt-mini-grid {
        grid-template-columns: 1fr;
    }
}

.rpt-min-table {
    width: max-content;
    min-width: 100%;
    border-collapse: collapse;
    table-layout: auto;
}

.rpt-min-table th {
    background: #1e4a89;
    color: #ffffff;
    font-size: 12px;
    padding: 8px 10px;
    border: 1px solid #16397a;
    text-align: center;
    white-space: nowrap;
    line-height: 1.35;
    vertical-align: middle;
}

.rpt-min-table td {
    border: 1px solid #dde4f0;
    text-align: center;
    padding: 7px 10px;
    font-size: 13px;
    line-height: 1.35;
    vertical-align: middle;
}

.rpt-min-table .col-mes {
    min-width: 84px;
}

.rpt-min-table .col-mes-label {
    text-align: left;
    font-weight: 700;
    font-size: 12px;
    background: #f5f8fe;
    white-space: nowrap;
    word-break: normal;
    overflow-wrap: normal;
    writing-mode: horizontal-tb;
    text-orientation: mixed;
}

.rpt-min-table tfoot td {
    background: #eef3fb;
    font-weight: 700;
}

.rpt-ganancia-table {
    border-collapse: collapse;
    width: max-content;
    min-width: 980px;
    table-layout: auto !important;
}

.rpt-ganancia-table th,
.rpt-ganancia-table td {
    white-space: nowrap !important;
    word-break: normal !important;
    overflow-wrap: normal !important;
}

.rpt-ganancia-table th {
    background: #1e4a89;
    color: #ffffff;
    font-weight: 700;
    text-align: center;
    padding: 6px 8px;
    border: 1px solid #16397a;
    font-size: 12px;
    line-height: 1.3;
    vertical-align: middle;
}

.rpt-ganancia-table td {
    text-align: center;
    padding: 6px 8px;
    border: 1px solid #dde4f0;
    font-size: 12px;
    line-height: 1.3;
    vertical-align: middle;
}

.rpt-ganancia-table .col-num-sm {
    width: 26px;
}

.rpt-ganancia-table .col-ministerio {
    width: 130px;
    min-width: 130px;
    max-width: 130px;
    text-align: left !important;
}

.rpt-ganancia-table .col-ministerio-label {
    text-align: left !important;
    font-weight: 600;
    font-size: 12px;
    padding-left: 8px !important;
    white-space: normal !important;
    word-break: keep-all !important;
    overflow-wrap: break-word !important;
}

.rpt-ganancia-table .col-mes-group {
    min-width: 72px;
}

.rpt-ganancia-table .col-sub {
    min-width: 44px;
    font-size: 11px;
    padding: 6px 6px !important;
}

.rpt-ganancia-table .col-anual-head {
    background: #0c2a54 !important;
    color: #e0eaff !important;
    border-color: #091e3d !important;
}

.rpt-ganancia-table tfoot td {
    background: #eef3fb;
    font-weight: 700;
}

.rpt-cero {
    color: #97a6bd;
}

.reporte-metas-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.report-link-button,
.report-link-btn {
    white-space: nowrap;
}

@media (max-width: 900px) {
    .rpt-min-table { min-width: 640px; }

    .rpt-ganancia-table {
        min-width: 1080px;
    }

    .rpt-min-table th,
    .rpt-min-table td,
    .rpt-ganancia-table th,
    .rpt-ganancia-table td {
        font-size: 11px;
    }
}

.report-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.report-kpi-grid--ganar {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.report-kpi-grid--celulas {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.sem-min-accordion {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.sem-min-item {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
}
.sem-min-toggle {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 0;
    background: #eef2ff;
    color: #1e293b;
    font: inherit;
    text-align: left;
    cursor: pointer;
}
.sem-min-toggle:hover { background: #e0e7ff; }
.sem-min-meta {
    margin-left: 8px;
    color: #64748b;
    font-weight: 600;
    font-size: .84rem;
}
.sem-min-chevron {
    display: inline-block;
    width: 1em;
    margin-right: 6px;
    transition: transform .15s ease;
    color: #6366f1;
}
.sem-min-item.is-open .sem-min-chevron {
    transform: rotate(90deg);
}
.sem-min-body {
    display: none;
    padding: 0 0 8px;
    background: #fff;
}
.sem-min-item.is-open .sem-min-body {
    display: block !important;
}
.sem-min-subtabla {
    margin: 0;
    width: 100%;
}

.report-kpi-grid--celulas-min-red {
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 14px;
}

.kpi-celula-min-red {
    min-height: 0;
    gap: 8px;
}

.kpi-celula-min-red--verde { border-top: 4px solid #4cbf6e; }
.kpi-celula-min-red--naranja { border-top: 4px solid #e6a93e; }
.kpi-celula-min-red--rojo { border-top: 4px solid #ef4444; }

.cel-min-red-meta {
    font-size: .78rem;
    color: #64748b;
}

.cel-min-red-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.cel-min-red-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    grid-template-rows: auto auto;
    column-gap: 8px;
    align-items: center;
    padding: 8px 10px;
    border: 1px solid #e3ebf5;
    border-radius: 8px;
    background: #f8fbff;
}

.cel-min-red-name {
    font-weight: 700;
    color: #12335a;
    font-size: .86rem;
}

.cel-min-red-count {
    grid-column: 1;
    font-size: .74rem;
    color: #64748b;
}

.cel-min-red-semanas {
    grid-row: 1 / span 2;
    grid-column: 2;
    font-size: 1.05rem;
    font-weight: 800;
    padding: 4px 8px;
    border-radius: 8px;
    white-space: nowrap;
}

.cel-min-red-semanas.seg-cel-verde { background: #dcfce7; color: #166534; }
.cel-min-red-semanas.seg-cel-naranja { background: #ffedd5; color: #c2410c; }
.cel-min-red-semanas.seg-cel-rojo { background: #fee2e2; color: #b91c1c; }

.report-kpi-grid--escalera {
    grid-template-columns: repeat(5, minmax(0, 1fr));
}

.report-escalera-head {
    display:flex;
    justify-content:space-between;
    gap:12px;
    align-items:flex-start;
    flex-wrap:wrap;
    margin-bottom:12px;
}

.escalera-total-pill {
    background: #f4f7fb;
    border: 1px solid #d7e0ee;
    padding: 8px 12px;
    border-radius: 10px;
    color: #314766;
}

.report-escalera-help {
    margin: -2px 0 14px;
    font-size: 13px;
    color: #53657f;
}

.escalera-stage-visual-grid {
    display:grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.escalera-stage-panel {
    border: 1px solid #dbe3f4;
    border-radius: 14px;
    background: #fff;
    padding: 14px;
}

.escalera-stage-panel--ganar { background: linear-gradient(180deg, #fffdf4 0%, #ffffff 100%); }
.escalera-stage-panel--consolidar { background: linear-gradient(180deg, #f7fff8 0%, #ffffff 100%); }
.escalera-stage-panel--discipular { background: linear-gradient(180deg, #f7fbff 0%, #ffffff 100%); }
.escalera-stage-panel--enviar { background: linear-gradient(180deg, #fff8fb 0%, #ffffff 100%); }

.escalera-stage-panel-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:10px;
}

.escalera-stage-panel-head--button {
    width: 100%;
    border: 0;
    background: transparent;
    padding: 0;
    cursor: pointer;
    text-align: left;
}

.escalera-stage-progress {
    width:100%;
    height:10px;
    border-radius:999px;
    background:#edf2f7;
    overflow:hidden;
    margin-bottom:6px;
}

.escalera-stage-progress span {
    display:block;
    height:100%;
    border-radius:999px;
    background: linear-gradient(90deg, #2f65b5 0%, #6ea8fe 100%);
}

.escalera-stage-progress-label {
    display:block;
    color:#60708a;
    margin-bottom:10px;
}

.escalera-peldano-list {
    display:grid;
    gap:8px;
}

.escalera-peldano-item {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    width: 100%;
    padding:8px 10px;
    border:1px solid #e5ebf5;
    border-radius:10px;
    background:#f9fbff;
    cursor: pointer;
    text-align: left;
}

.escalera-peldano-item:hover,
.escalera-stage-panel-head--button:hover {
    filter: brightness(0.98);
}

.escalera-etapa-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 110px;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
}

.etapa-ganar {
    background: #fff7dd;
    color: #8a6500;
}

.etapa-consolidar {
    background: #eaf9ee;
    color: #187a35;
}

.etapa-discipular {
    background: #eef5ff;
    color: #1e73be;
}

.etapa-enviar {
    background: #fff0f6;
    color: #c2185b;
}

.report-kpi-card {
    border-radius: 12px;
    padding: 14px;
    color: #10233d;
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-height: 118px;
    background: #ffffff;
    border: 1px solid #dce7f4;
    box-shadow: 0 8px 20px rgba(14, 39, 67, 0.08);
}

.report-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    margin-bottom: 2px;
    background: linear-gradient(180deg, #f0f8ff, #ffffff);
    border: 1px solid #cddff4;
    color: #25588f;
}

.report-kpi-button {
    appearance: none;
    width: 100%;
    border-width: 1px;
    border-style: solid;
    text-align: left;
    cursor: pointer;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.report-kpi-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(15, 35, 61, 0.08);
}

.report-kpi-button:focus-visible {
    outline: 3px solid rgba(37, 99, 235, 0.22);
    outline-offset: 2px;
}

.kpi-celula { border-top: 4px solid #4a9ee8; }
.kpi-domingo { border-top: 4px solid #e6a93e; }
.kpi-somos { border-top: 4px solid #0f766e; }
.kpi-otros { border-top: 4px solid #64748b; }
.kpi-escalera { border-top: 4px solid #4cbf6e; }
.kpi-asistencia { border-top: 4px solid #7f88e6; }

@media (max-width: 1100px) {
    .report-kpi-grid--escalera {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .escalera-stage-visual-grid {
        grid-template-columns: 1fr;
    }
}

.report-kpi-label { font-size: .82rem; color: #4f6279; font-weight: 600; }
.report-kpi-value { font-size: 1.9rem; font-weight: 800; color: #12335a; }

.report-kpi-grid .report-kpi-card {
    transition: transform .18s ease, box-shadow .18s ease;
}

.report-kpi-grid .report-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(12, 36, 62, 0.12);
}

#toggleGanadosSemanaAnteriorBtn {
    border-radius: 8px;
    font-weight: 700;
}

.report-list-items {
    display: grid;
    gap: 8px;
}

.report-list-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    border: 1px solid #e3ebf5;
    border-radius: 8px;
    background: #f8fbff;
}

.report-list-item--button {
    width: 100%;
    border: 1px solid #e3ebf5;
    font: inherit;
    color: inherit;
    cursor: pointer;
    text-align: left;
}

.report-list-item--button:hover {
    background: #eef5ff;
    border-color: #cfdff5;
}

.report-link-button {
    border: 0;
    background: transparent;
    color: #1f3f74;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
    padding: 0;
    text-align: left;
}

.report-link-button:hover {
    color: #0f2748;
}

.rpt-ganados-semana-filtros {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 0 0 8px 0;
}

.rpt-ganados-filtro {
    border: 1px solid #cfdff5;
    background: #fff;
    color: #1f3f74;
    border-radius: 999px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.rpt-ganados-filtro.is-active {
    background: #1f3f74;
    border-color: #1f3f74;
    color: #fff;
}

.rpt-ganados-semana-ayuda {
    color: #60708a;
    font-size: 13px;
    margin: 0 0 12px 0;
}

.rpt-ganados-sub-row td {
    background: #f4f7fb;
    font-weight: 500;
}

.rpt-ganados-sub-nombre {
    padding-left: 28px !important;
}

.rpt-ganados-sub-vacio {
    padding-left: 28px !important;
    color: #64748b;
}

#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table {
    table-layout: auto;
    width: max-content;
    min-width: 100%;
}

#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table th:nth-child(1),
#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table td:nth-child(1) {
    white-space: nowrap;
    width: auto;
    min-width: max-content;
    overflow: visible;
}

#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table .report-link-button {
    white-space: nowrap;
    display: inline-block;
    max-width: none;
    overflow: visible;
    text-decoration: none;
}

#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table th:nth-child(n+4),
#tablaGanadosLideres12Semana.rpt-ganados-lideres12-table td:nth-child(n+4) {
    white-space: nowrap;
    width: 1%;
    text-align: center;
}

.report-subpanel {
    border: 1px solid #dbe7f5;
    border-radius: 10px;
    background: #f9fcff;
    padding: 12px;
}

.celula-modal {
    position: fixed;
    inset: 0;
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.2s ease;
}

.celula-modal.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.celula-modal__overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 27, 46, 0.58);
    backdrop-filter: blur(2px);
    opacity: 0;
    transition: opacity 0.2s ease;
}

.celula-modal__dialog {
    position: relative;
    width: min(1100px, calc(100vw - 36px));
    max-height: calc(100vh - 36px);
    margin: 18px auto;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 18px 45px rgba(20, 39, 72, 0.24);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transform: translateY(22px) scale(0.985);
    opacity: 0;
    transition: transform 0.24s ease, opacity 0.24s ease;
}

.celula-modal.is-open .celula-modal__overlay {
    opacity: 1;
}

.celula-modal.is-open .celula-modal__dialog {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.celula-modal__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px;
    border-bottom: 1px solid #d9e4f2;
    background: linear-gradient(180deg, #f8fbff 0%, #eef4ff 100%);
}

.celula-modal__title {
    margin: 0;
    color: #21457e;
    font-size: 20px;
    font-weight: 700;
}

.celula-modal__close {
    border: 0;
    background: #dbe6f8;
    color: #1e4a89;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
}

.celula-modal__body {
    padding: 14px 18px 18px;
    overflow: auto;
}

.reporte-celulas-abiertas-table {
    min-width: 1520px;
    table-layout: auto;
}

.reporte-celulas-abiertas-table thead tr:nth-child(2) th {
    min-width: 56px;
    font-size: 11px;
    white-space: nowrap;
}

.report-empty-state {
    border: 1px dashed #cdd8e8;
    background: #f8fbff;
    border-radius: 10px;
    padding: 18px;
    color: #334155;
    text-align: center;
}

.data-table--compacta-celula th,
.data-table--compacta-celula td {
    padding: 7px 8px;
    font-size: 13px;
    line-height: 1.25;
}

.data-table--compacta-celula th {
    white-space: nowrap;
}

.data-table--compacta-celula td:nth-child(1) {
    max-width: 220px;
    white-space: normal;
    word-break: break-word;
}

.data-table--compacta-celula td:nth-child(2) {
    max-width: 140px;
    white-space: normal;
    word-break: break-word;
}

#reporteTarjetaModalTable td {
    white-space: normal;
    word-break: break-word;
    vertical-align: top;
}

#reporteTarjetaModalTable td:last-child {
    max-width: 320px;
}

.report-celulas-tabla-compacta {
    padding: 10px 12px;
}

.data-table--seguimiento-celulas th,
.data-table--seguimiento-celulas td {
    padding: 5px 6px;
    font-size: 12px;
    line-height: 1.15;
}

.data-table--seguimiento-celulas td strong {
    font-size: 12px;
}

.seg-cel-row.seg-cel-verde td { background: #f0fdf4; }
.seg-cel-row.seg-cel-naranja td { background: #fff7ed; }
.seg-cel-row.seg-cel-rojo td { background: #fef2f2; }

.seg-cel-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.seg-cel-badge.seg-cel-verde { background: #dcfce7; color: #166534; }
.seg-cel-badge.seg-cel-naranja { background: #ffedd5; color: #c2410c; }
.seg-cel-badge.seg-cel-rojo { background: #fee2e2; color: #b91c1c; }

.seg-cel-leyenda {
    display: inline-block;
    padding: 1px 7px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    margin-right: 2px;
}
.seg-cel-leyenda.seg-cel-verde { background: #dcfce7; color: #166534; }
.seg-cel-leyenda.seg-cel-naranja { background: #ffedd5; color: #c2410c; }
.seg-cel-leyenda.seg-cel-rojo { background: #fee2e2; color: #b91c1c; }

.data-table tr.is-report-row-hidden,
.table tr.is-report-row-hidden {
    display: none !important;
}

details summary {
    cursor: pointer;
    color: #1f3f74;
    font-weight: 600;
}

.reporte-metas-wrap {
    overflow-x: auto;
}

.reporte-metas-table {
    min-width: 1180px;
    border-collapse: separate;
    border-spacing: 0;
}

.reporte-metas-table--compacta {
    min-width: 820px;
}

.reporte-metas-table thead tr:first-child th {
    background: #f0f3f8;
    text-align: center;
    font-weight: 800;
    font-size: 13px;
    white-space: nowrap;
    word-break: normal;
    overflow-wrap: normal;
    writing-mode: horizontal-tb;
    text-orientation: mixed;
    letter-spacing: 0.2px;
}

.reporte-metas-table thead tr:nth-child(2) th {
    background: #f8fafc;
    text-align: center;
    font-weight: 700;
    font-size: 12px;
    white-space: nowrap;
    word-break: normal;
    overflow-wrap: normal;
}

.reporte-metas-table td {
    text-align: center;
    vertical-align: middle;
    padding: 7px 8px;
    font-size: 14px;
}

.reporte-metas-table td:nth-child(2),
.reporte-metas-table th:nth-child(2) {
    text-align: left;
    min-width: 210px;
    white-space: normal;
    word-break: keep-all;
    overflow-wrap: break-word;
    line-height: 1.25;
}

.reporte-metas-table tbody tr:nth-child(even):not(.reporte-metas-total-row) {
    background: #fafcff;
}

.meta-pill-cell {
    display: inline-flex;
    min-width: 52px;
    justify-content: center;
    align-items: center;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 700;
}

.ganado-ok {
    background: #d9fbe5;
    color: #116738;
}

.ganado-medio {
    background: #fff176;
    color: #3f2f00;
}

.ganado-bajo {
    background: #ff4d4f;
    color: #ffffff;
}

.pendiente-ok {
    background: #d9fbe5;
    color: #116738;
}

.pendiente-medio {
    background: #fff6cc;
    color: #7f6000;
}

.pendiente-alto {
    background: #ffe0e0;
    color: #8f1d1d;
}

.reporte-metas-total-row {
    background: #000000;
}

.reporte-metas-total-row td {
    color: #ffffff;
    font-weight: 800;
}

@media (max-width: 1000px) {
    .report-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .report-kpi-grid--escalera {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .report-compact-form {
        align-items: stretch;
    }

    .report-date-group {
        min-width: 100%;
        max-width: 100%;
    }
}
}

@media (max-width: 640px) {
    .report-kpi-grid { grid-template-columns: 1fr; }

    .celula-modal__dialog {
        width: calc(100vw - 16px);
        max-height: calc(100vh - 16px);
        margin: 8px auto;
    }

    .celula-modal__header,
    .celula-modal__body {
        padding-left: 12px;
        padding-right: 12px;
    }

    .celula-modal__title {
        font-size: 18px;
    }
}

</style>

<?php include VIEWS . '/layout/footer.php'; ?>
