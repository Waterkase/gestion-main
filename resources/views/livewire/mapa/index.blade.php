<div class="main-content mt-4">
    <div class="content" id="page-content-wrapper">
        <div class="container card bg-white p-4 shadow-sm">
            <div class="section">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        {{-- <h3 class="text-info fw-semibold mb-1">MAPA TERRITORIAL: GEOPOLÍGONOS Y PUNTOS</h3> --}}
                        <p class="text-muted small mb-0">
                            Comunas: <strong>{{ $totalPoligonos }}</strong> |
                            Puntos: <strong>{{ $totalPuntos }}</strong>
                        </p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="toggle-capa-poligonos" checked>
                            <label class="form-check-label small" for="toggle-capa-poligonos">Polígonos</label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="toggle-capa-puntos" checked>
                            <label class="form-check-label small" for="toggle-capa-puntos">Puntos</label>
                        </div>
                        <button type="button" wire:click="cargarCapas" class="btn btn-primary btn-sm mb-0">Actualizar Capas</button>
                    </div>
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
                    {{-- <small class="text-uppercase text-primary fw-semibold d-block">Tabla: geopoligono</small> --}}
                    <h5 id="titulo-modal-poligono" class="mb-0 fw-bold">Información de la Comuna</h5>
                </div>
                <button type="button" id="btn-cerrar-poligono-x" class="btn-close" aria-label="Cerrar"></button>
            </div>

            <div class="small">
                {{-- <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">ID:</span>
                    <span id="pol-campo-id" class="fw-semibold font-monospace">-</span>
                </div> --}}
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Comuna:</span>
                    <span id="pol-campo-comucircu" class="fw-semibold text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Parroquia:</span>
                    <span id="pol-parroquia" class="text-end">-</span>
                </div>
                {{-- <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Creado:</span>
                    <span id="pol-campo-created" class="text-end">-</span>
                </div> --}}
                {{-- <div class="d-flex justify-content-between py-2">
                    <span class="text-muted fw-medium">Actualizado:</span>
                    <span id="pol-campo-updated" class="text-end">-</span>
                </div> --}}
            </div>

            <div class="d-flex justify-content-end mt-3 pt-2">
                <button type="button" id="btn-cerrar-poligono" class="btn btn-primary btn-sm mb-0">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- Ventana emergente al seleccionar un punto -->
    <div id="modal-detalle-punto" style="display: none; position: fixed; inset: 0; z-index: 1050; background: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; padding: 16px;" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-punto">
        <div class="bg-white rounded-3 shadow-lg p-4" style="width: 100%; max-width: 480px;">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
                <div>
                    {{-- <small class="text-uppercase text-success fw-semibold d-block">Tabla: geopuntos</small> --}}
                    <h5 id="titulo-modal-punto" class="mb-0 fw-bold">Información del Punto</h5>
                </div>
                <button type="button" id="btn-cerrar-punto-x" class="btn-close" aria-label="Cerrar"></button>
            </div>

            <div class="small">
                {{-- <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">ID:</span>
                    <span id="pto-campo-id" class="fw-semibold font-monospace">-</span>
                </div> --}}
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Nombre:</span>
                    <span id="pto-campo-nombre" class="fw-semibold text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Categoría:</span>
                    <span id="pto-campo-categoria" class="text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Parroquia:</span>
                    <span id="pto-campo-parroquia" class="text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Comuna:</span>
                    <span id="pto-campo-comuna" class="text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Eje:</span>
                    <span id="pto-campo-eje" class="text-end">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-medium">Dirección:</span>
                    <span id="pto-campo-direccion" class="text-end">-</span>
                </div>
                <div class="py-2 border-bottom">
                    <span class="text-muted fw-medium d-block mb-1">Descripción:</span>
                    <span id="pto-campo-descripcion" class="d-block">-</span>
                </div>
                {{-- <div class="d-flex justify-content-between py-2">
                    <span class="text-muted fw-medium">Coordenadas:</span>
                    <span id="pto-campo-coords" class="font-monospace text-end">-</span>
                </div> --}}
            </div>

            <div class="d-flex justify-content-end mt-3 pt-2">
                <button type="button" id="btn-cerrar-punto" class="btn btn-success btn-sm mb-0">Cerrar</button>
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
        let capaPuntos = null;
        let poligonoSeleccionado = null;

        const togglePoligonos = document.getElementById('toggle-capa-poligonos');
        const togglePuntos = document.getElementById('toggle-capa-puntos');

        // Modal Polígono
        const modalPoligono = document.getElementById('modal-detalle-poligono');
        function abrirModalPoligono(props) {
           // document.getElementById('pol-campo-id').textContent = props.id ?? 'N/A';
           document.getElementById('pol-parroquia').textContent = props.parroquia ?? 'Sin nombre';
            document.getElementById('pol-campo-comucircu').textContent = props.comucircu ?? 'Sin nombre';
           // document.getElementById('pol-campo-created').textContent = props.created_at ?? 'No registrado';
           // document.getElementById('pol-campo-updated').textContent = props.updated_at ?? 'No registrado';
            modalPoligono.style.display = 'flex';
        }
        function cerrarModalPoligono() {
            modalPoligono.style.display = 'none';
            if (poligonoSeleccionado && capaPoligonos) {
                capaPoligonos.resetStyle(poligonoSeleccionado);
                poligonoSeleccionado = null;
            }
        }
        document.getElementById('btn-cerrar-poligono-x').addEventListener('click', cerrarModalPoligono);
        document.getElementById('btn-cerrar-poligono').addEventListener('click', cerrarModalPoligono);
        modalPoligono.addEventListener('click', (e) => {
            if (e.target === modalPoligono) cerrarModalPoligono();
        });

        // Modal Punto
        const modalPunto = document.getElementById('modal-detalle-punto');
        function abrirModalPunto(pto) {
            //document.getElementById('pto-campo-id').textContent = pto.id ?? 'N/A';
            document.getElementById('pto-campo-nombre').textContent = pto.nombre ?? 'Sin nombre';
            document.getElementById('pto-campo-categoria').textContent = pto.categoria ?? 'N/A';
            document.getElementById('pto-campo-parroquia').textContent = pto.parroquia ?? 'N/A';
            document.getElementById('pto-campo-comuna').textContent = pto.comuna ?? 'N/A';
            document.getElementById('pto-campo-eje').textContent = pto.eje ?? 'N/A';
            document.getElementById('pto-campo-direccion').textContent = pto.direccion ?? 'No registrada';
            document.getElementById('pto-campo-descripcion').textContent = pto.descripcion ?? 'Sin descripción';
            //document.getElementById('pto-campo-coords').textContent = `${pto.latitud}, ${pto.longitud}`;
            modalPunto.style.display = 'flex';
        }
        function cerrarModalPunto() {
            modalPunto.style.display = 'none';
        }
        document.getElementById('btn-cerrar-punto-x').addEventListener('click', cerrarModalPunto);
        document.getElementById('btn-cerrar-punto').addEventListener('click', cerrarModalPunto);
        modalPunto.addEventListener('click', (e) => {
            if (e.target === modalPunto) cerrarModalPunto();
        });

        // Estilos y comportamiento de polígonos
        function estiloBasePoligono() {
            return {
                fillColor: '#2563eb',
                weight: 2,
                opacity: 1,
                color: '#1e3a8a',
                dashArray: '3',
                fillOpacity: 0.30
            };
        }
        function estiloHoverPoligono() {
            return {
                weight: 3,
                color: '#f59e0b',
                fillOpacity: 0.55
            };
        }
        function estiloSeleccionPoligono() {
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
                        target.setStyle(estiloHoverPoligono());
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
                    poligonoSeleccionado.setStyle(estiloSeleccionPoligono());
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
                style: estiloBasePoligono,
                onEachFeature: configurarPoligono
            });
            if (togglePoligonos.checked) {
                capaPoligonos.addTo(map);
            }
        }

        function dibujarPuntos(puntosData) {
            cerrarModalPunto();
            if (capaPuntos) {
                map.removeLayer(capaPuntos);
            }

            const marcadores = (Array.isArray(puntosData) ? puntosData : []).map((pto) => {
                const marker = L.circleMarker([pto.latitud, pto.longitud], {
                    radius: 7,
                    fillColor: '#16a34a',
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                });

                marker.bindTooltip(
                    `<div><strong>${pto.nombre}</strong><br><small>${pto.categoria}</small></div>`,
                    { direction: 'top' }
                );

                marker.on('click', (e) => {
                    L.DomEvent.stopPropagation(e);
                    abrirModalPunto(pto);
                });

                return marker;
            });

            capaPuntos = L.layerGroup(marcadores);
            if (togglePuntos.checked) {
                capaPuntos.addTo(map);
            }
        }

        function ajustarVista() {
            const bounds = L.latLngBounds([]);
            if (capaPoligonos && togglePoligonos.checked && capaPoligonos.getLayers().length > 0) {
                bounds.extend(capaPoligonos.getBounds());
            }
            if (capaPuntos && togglePuntos.checked && capaPuntos.getLayers().length > 0) {
                capaPuntos.eachLayer((layer) => {
                    if (layer.getLatLng) {
                        bounds.extend(layer.getLatLng());
                    }
                });
            }
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [25, 25] });
            }
        }

        togglePoligonos.addEventListener('change', () => {
            if (!capaPoligonos) return;
            if (togglePoligonos.checked) {
                capaPoligonos.addTo(map);
            } else {
                map.removeLayer(capaPoligonos);
            }
        });

        togglePuntos.addEventListener('change', () => {
            if (!capaPuntos) return;
            if (togglePuntos.checked) {
                capaPuntos.addTo(map);
            } else {
                map.removeLayer(capaPuntos);
            }
        });

        // Carga inicial
        dibujarPoligonos(@json(json_decode($geoJsonPoligonos)));
        dibujarPuntos(@json($puntosMapa));
        ajustarVista();

        // Eventos Livewire
        Livewire.on('capas-actualizadas', ({ poligonos, puntos }) => {
            dibujarPoligonos(poligonos);
            dibujarPuntos(puntos);
            ajustarVista();
        });

        Livewire.on('poligonos-actualizados', ({ geojson }) => {
            dibujarPoligonos(geojson);
            ajustarVista();
        });

        Livewire.on('puntos-actualizados', ({ puntos }) => {
            dibujarPuntos(puntos);
            ajustarVista();
        });
    });
</script>
@endpush