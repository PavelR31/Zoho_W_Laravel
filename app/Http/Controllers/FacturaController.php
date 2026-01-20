<?php

namespace App\Http\Controllers;

use App\Services\ZohoService;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    protected $zoho;
    protected $reportName = 'Facturas_Report';
    protected $formName = 'Facturas';

    public function __construct(ZohoService $zoho)
    {
        $this->zoho = $zoho;
    }

    public function index()
    {
        return response()->json($this->zoho->get($this->reportName));
    }

    /**
     * CREAR FACTURA
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'required',
            'fecha' => 'required',
            'estado' => 'nullable',
            'iva' => 'nullable',
            'descuento' => 'nullable',
            'subtotal_general' => 'required',
            'iva_monto' => 'required',
            'total_final' => 'required',
            'monto_descuento' => 'nullable',
            'items' => 'required|array',
        ]);

        $payload = $this->transformToZoho($data);
        return response()->json($this->zoho->post($this->formName, $payload));
    }

    /**
     * ACTUALIZAR FACTURA
     */
    public function update(Request $request, string $id)
    {
        // Usamos 'sometimes' para permitir actualizaciones parciales
        $data = $request->validate([
            'cliente_id' => 'sometimes|required',
            'fecha' => 'sometimes|required',
            'estado' => 'nullable',
            'iva' => 'nullable',
            'descuento' => 'nullable',
            'subtotal_general' => 'sometimes|required',
            'iva_monto' => 'sometimes|required',
            'total_final' => 'sometimes|required',
            'monto_descuento' => 'nullable',
            'items' => 'sometimes|required|array',
        ]);

        $payload = $this->transformToZoho($data);
        return response()->json($this->zoho->update($this->reportName, $id, $payload));
    }

    /**
     * TRANSFORMACIÓN DE DATOS (El puente entre tu JSON y Zoho)
     */
    private function transformToZoho(array $data): array
    {
        // Mapa de nombres: 'Tu_JSON' => 'Link_Name_Zoho'
        $mapping = [
            'cliente_id' => 'Clientes',
            'fecha' => 'Date_field',
            'estado' => 'Estado',
            'iva' => 'IVA',
            'descuento' => 'Descuento',
            'subtotal_general' => 'Subtotal_General',
            'iva_monto' => 'IVA_Monto',
            'total_final' => 'Total_Final',
            'monto_descuento' => 'Monto_Descuento',
            'items' => 'Items_Factura',
        ];

        $payload = [];

        foreach ($data as $key => $value) {
            if (isset($mapping[$key])) {
                $zohoKey = $mapping[$key];

                // Aplicamos formatos especiales según el tipo de campo
                $payload[$zohoKey] = match ($key) {
                    // Fuerza el formato dd-MMM-yyyy que confirmamos en tus capturas
                    'fecha' => date('d-M-Y', strtotime($value)),
                    // Asegura que el ID de cliente sea String para el Lookup
                    'cliente_id' => (string) $value,
                    // Mapea la tabla de artículos
                    'items' => $this->mapItems($value),
                    // Todo lo demás pasa directo (números, estados, etc.)
                    default => $value,
                };
            }
        }

        return $payload;
    }

    /**
     * MAPEADO DE SUBFORMULARIO (Artículos)
     */
    private function mapItems(array $items): array
    {
        return array_map(fn($item) => [
            'Articulos' => (string) $item['articulo_id'],
            'Cantidad' => $item['cantidad'],
            'Precio' => $item['precio'],
            'Subtotal' => $item['subtotal']
        ], $items);
    }

    public function show(string $id)
    {
        return response()->json($this->zoho->getRecord($this->reportName, $id));
    }

    public function destroy(string $id)
    {
        return response()->json($this->zoho->delete($this->reportName, $id));
    }
}