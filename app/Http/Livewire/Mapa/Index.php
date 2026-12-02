<?php

namespace App\Http\Livewire\Mapa;

use App\Models\geopoligono;
use App\Models\Geopunto;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public string $geoJsonPoligonos = '';
    public array $puntosMapa = [];
    public int $totalPoligonos = 0;
    public int $totalPuntos = 0;

    public function mount(): void
    {
        $this->cargarCapas();
    }

    public function cargarCapas(): void
    {
        $this->cargarPoligonos(emitirEvento: false);
        $this->cargarPuntos(emitirEvento: false);

        $this->dispatch(
            'capas-actualizadas',
            poligonos: json_decode($this->geoJsonPoligonos),
            puntos: $this->puntosMapa
        );
    }

    public function cargarPoligonos(bool $emitirEvento = true): void
    {
        $this->totalPoligonos = geopoligono::whereNotNull('geom')->count();

        $resultado = DB::selectOne("
            SELECT jsonb_build_object(
                'type', 'FeatureCollection',
                'features', COALESCE(jsonb_agg(feature), '[]'::jsonb)
            ) AS geojson
            FROM (
                SELECT jsonb_build_object(
                    'type', 'Feature',
                    'id', id,
                    'geometry', ST_AsGeoJSON(geom)::jsonb,
                    'properties', jsonb_build_object(
                        'id', id,
                        'comucircu', \"comucircu\",
                        'parroquia', \"parroquia\"
                    )
                ) AS feature
                FROM geopoligono
                WHERE geom IS NOT NULL
            ) features;
        ");

        $this->geoJsonPoligonos = $resultado->geojson ?? '{"type":"FeatureCollection","features":[]}';

        if ($emitirEvento) {
            $this->dispatch('poligonos-actualizados', geojson: json_decode($this->geoJsonPoligonos));
        }
    }

    public function cargarPuntos(bool $emitirEvento = true): void
    {
        $puntos = Geopunto::with(['eje', 'parroquia', 'comuna', 'categoria'])
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->get()
            ->filter(function ($punto) {
                return is_numeric($punto->latitud) && is_numeric($punto->longitud);
            })
            ->map(function ($punto) {
                return [
                    'id' => $punto->id,
                    'nombre' => $punto->nombre ?? 'Sin nombre',
                    'direccion' => $punto->direccion ?? 'No registrada',
                    'descripcion' => $punto->descripcion ?? 'Sin descripción',
                    'latitud' => (float) $punto->latitud,
                    'longitud' => (float) $punto->longitud,
                    'eje' => optional($punto->eje)->nombre ?? 'N/A',
                    'parroquia' => optional($punto->parroquia)->nombre ?? 'N/A',
                    'comuna' => optional($punto->comuna)->nombre ?? 'N/A',
                    'categoria' => optional($punto->categoria)->nombre ?? 'N/A',
                    'created_at' => optional($punto->created_at)->format('Y-m-d H:i:s') ?? 'No registrado',
                    'updated_at' => optional($punto->updated_at)->format('Y-m-d H:i:s') ?? 'No registrado',
                ];
            })
            ->values()
            ->all();

        $this->puntosMapa = $puntos;
        $this->totalPuntos = count($puntos);

        if ($emitirEvento) {
            $this->dispatch('puntos-actualizados', puntos: $this->puntosMapa);
        }
    }

    public function render()
    {
        return view('livewire.mapa.index');
    }
}