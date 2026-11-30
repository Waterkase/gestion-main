<div class="main-content mt-4">
    <div class="content" id="page-content-wrapper">
        <div class="container card bg-white p-4 shadow-sm">
            <div class="section">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h3 class="text-info fw-semibold mb-1">MAPA DE GEOPOLÍGONOS</h3>
                        <p class="text-muted small mb-0">
                            Polígonos cargados: <strong>{{ $totalPoligonos ?? 0 }}</strong>
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="cargarPoligonos"
                        class="btn btn-primary btn-sm mb-0"
                    >
                        Actualizar Capa
                    </button>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div wire:ignore>
                            <div id="mapa-geopoligonos" style="width: 100%; height: 600px; border-radius: 8px; z-index: 1;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ventana emergente al seleccionar un polígono -->
    <div
        id="modal-detalle-poligono"
        style="display: none; position: fixed; inset: 0; z-index: 1050; background: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; padding: 16px;"
        role="dialog"
        aria-modal="true"
        aria-labelledby="titulo-modal-poligono"
    >
        <div class="bg-white rounded-3 shadow-lg p-4" style="width: 100%; max-width: 440px;">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
                <div>
                    <small class="text-uppercase text-primary fw-semibold d-block">Tabla: geopoligono</small>
                    <h5 id="titulo-modal-poligono" class="mb-0 fw-bold">Información del Polígono</h5>
                </div>
                <button
                    type="button"
                    id="btn-cerrar-x"
                    class="btn-close"
                    aria-label="Cerrar"
                ></button>
            </div>

            <div class="small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">ID:</span>
                    <span id="campo-id" class="fw-semibold font-monospace">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">ComuCircu:</span>
                    <span id="campo-comucircu" class="fw-semibold text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Creado:</span>
                    <span id="campo-created" class="text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted fw-medium">Actualizado:</span>
                    <span id="campo-updated" class="text-end">-</span>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3 pt-2 border-top">
                <button type="button" id="btn-cerrar-modal" class="btn btn-primary btn-sm mb-0">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        const mapElement = document.getElementById('mapa-geopoligonos');
        if (!mapElement || typeof L === 'undefined') return;

        const map = L.map('mapa-geopoligonos').setView([10.4806, -66.9036], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let capaPoligonos = null;
        let poligonoSeleccionado = null;

        const modal = document.getElementById('modal-detalle-poligono');
        const campoId = document.getElementById('campo-id');
        const campocomucircu = document.getElementById('campo-comucircu');
        const campoCreated = document.getElementById('campo-created');
        const campoUpdated = document.getElementById('campo-updated');

        function abrirModalPoligono(props) {
            campoId.textContent = props.id ?? 'N/A';
            campocomucircu.textContent = props.comucircu ?? 'Sin nombre';
            campoCreated.textContent = props.created_at ?? 'No registrado';
            campoUpdated.textContent = props.updated_at ?? 'No registrado';
            modal.style.display = 'flex';
        }

        function cerrarModalPoligono() {
            modal.style.display = 'none';
            if (poligonoSeleccionado && capaPoligonos) {
                capaPoligonos.resetStyle(poligonoSeleccionado);
                poligonoSeleccionado = null;
            }
        }

        document.getElementById('btn-cerrar-x').addEventListener('click', cerrarModalPoligono);
        document.getElementById('btn-cerrar-modal').addEventListener('click', cerrarModalPoligono);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                cerrarModalPoligono();
            }
        });

        function estiloBase() {
            return {
                fillColor: '#2563eb',
                weight: 2,
                opacity: 1,
                color: '#1e3a8a',
                dashArray: '3',
                fillOpacity: 0.35
            };
        }

        function estiloHover() {
            return {
                weight: 3,
                color: '#f59e0b',
                fillOpacity: 0.6
            };
        }

        function estiloSeleccion() {
            return {
                fillColor: '#f59e0b',
                weight: 3,
                opacity: 1,
                color: '#b45309',
                dashArray: '',
                fillOpacity: 0.55
            };
        }

        function configurarPoligono(feature, layer) {
            const props = feature.properties || {};
            const nombre = props.comucircu || 'Sin nombre';

            layer.bindTooltip(
                `<div><strong>${nombre}</strong><br><small>Clic para ver detalles</small></div>`,
                { sticky: true, direction: 'top' }
            );

            layer.on({
                mouseover: (e) => {
                    const target = e.target;
                    if (target !== poligonoSeleccionado) {
                        target.setStyle(estiloHover());
                    }
                    target.bringToFront();
                },
                mouseout: (e) => {
                    const target = e.target;
                    if (capaPoligonos && target !== poligonoSeleccionado) {
                        capaPoligonos.resetStyle(target);
                    }
                },
                click: (e) => {
                    L.DomEvent.stopPropagation(e);

                    if (poligonoSeleccionado && capaPoligonos && poligonoSeleccionado !== e.target) {
                        capaPoligonos.resetStyle(poligonoSeleccionado);
                    }

                    poligonoSeleccionado = e.target;
                    poligonoSeleccionado.setStyle(estiloSeleccion());
                    poligonoSeleccionado.bringToFront();

                    abrirModalPoligono(props);
                }
            });
        }

        function dibujarPoligonos(geoJsonData) {
            cerrarModalPoligono();

            if (capaPoligonos) {
                map.removeLayer(capaPoligonos);
            }

            capaPoligonos = L.geoJSON(geoJsonData, {
                style: estiloBase,
                onEachFeature: configurarPoligono
            }).addTo(map);

            if (geoJsonData && Array.isArray(geoJsonData.features) && geoJsonData.features.length > 0) {
                map.fitBounds(capaPoligonos.getBounds(), { padding: [20, 20] });
            }
        }

        const datosIniciales = @json(json_decode($geoJsonPoligonos ?? '{"type":"FeatureCollection","features":[]}'));
        dibujarPoligonos(datosIniciales);

        Livewire.on('poligonos-actualizados', ({ geojson }) => {
            dibujarPoligonos(geojson);
        });
    });
</script>
@endpush
