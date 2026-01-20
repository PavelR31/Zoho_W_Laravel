<?php

namespace App\Http\Controllers;

use App\Services\ZohoService;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    protected $zoho;
    protected $reportName = 'Clientes_Report';
    protected $formName = 'Clientes';

    public function __construct(ZohoService $zoho)
    {
        $this->zoho = $zoho;
    }

    public function index()
    {
        return response()->json($this->zoho->get($this->reportName));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'email' => 'required|email',
            'telefono' => 'required',
        ]);

        $zohoPayload = [
            'Nombre' => [
                'first_name' => '',
                'last_name' => $data['nombre']
            ],
            'Email' => $data['email'],
            'Phone_Number' => $data['telefono']
        ];

        return response()->json($this->zoho->post($this->formName, $zohoPayload));
    }

    public function show(string $id)
    {
        return response()->json($this->zoho->getRecord($this->reportName, $id));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required',
            'email' => 'sometimes|required|email',
            'telefono' => 'sometimes|required',
        ]);

        $zohoPayload = array_filter([
            'Email' => $data['email'] ?? null,
            'Phone_Number' => $data['telefono'] ?? null,
        ], fn($v) => !is_null($v));

        if ($request->has('nombre')) {
            $zohoPayload['Nombre'] = [
                'first_name' => '',
                'last_name' => $data['nombre']
            ];
        }

        if (empty($zohoPayload)) {
            return response()->json(['message' => 'No data to update'], 422);
        }

        return response()->json($this->zoho->update($this->reportName, $id, $zohoPayload));
    }

    public function destroy(string $id)
    {
        return response()->json($this->zoho->delete($this->reportName, $id));
    }
}
