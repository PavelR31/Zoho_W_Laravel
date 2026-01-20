<?php

namespace App\Http\Controllers;

use App\Services\ZohoService;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    protected $zoho;
    protected $reportName = 'Articulos_Report'; // Nombre del Reporte en Zoho
    protected $formName = 'Articulos';     // Nombre del Formulario en Zoho

    public function __construct(ZohoService $zoho)
    {
        $this->zoho = $zoho;
    }


    public function index()
    {
        $response = $this->zoho->get($this->reportName);
        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Transformamos tu JSON simple al formato horrible de Zoho aquí mismo
        // Así tú solo envías "nombre", "precio", "codigo" y te olvidas de la estructura.

        $data = $request->validate([
            'nombre' => 'required',
            'precio' => 'required',
            'codigo' => 'nullable',
        ]);

        $zohoPayload = [
            'Name' => [
                'first_name' => $data['nombre'], // Probamos first_name
                'last_name' => ''
            ],
            'precio1' => $data['precio'],
            'codigo' => $data['codigo'] ?? 'SIN-CODIGO'
        ];

        $response = $this->zoho->post($this->formName, $zohoPayload);
        return response()->json($response);
    }


    public function show(string $id)
    {
        $response = $this->zoho->getRecord($this->reportName, $id);
        return response()->json($response);
    }


    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required',
            'precio' => 'sometimes|required',
            'codigo' => 'nullable',
        ]);

        // Mapeo directo de campos simples
        $zohoPayload = array_filter([
            'precio1' => $data['precio'] ?? null,
            'codigo' => $data['codigo'] ?? null,
        ], fn($v) => !is_null($v));

        // Mapeo específico para campos compuestos (solo si existe en request)
        if ($request->has('nombre')) {
            $zohoPayload['Name'] = [
                'first_name' => $data['nombre'],
                'last_name' => '' // O mantenemos el que estaba? Asumimos replace
            ];
        }

        if (empty($zohoPayload)) {
            return response()->json(['message' => 'No data to update'], 422);
        }

        $response = $this->zoho->update($this->reportName, $id, $zohoPayload);
        return response()->json($response);
    }


    public function destroy(string $id)
    {
        $response = $this->zoho->delete($this->reportName, $id);
        return response()->json($response);
    }
}
