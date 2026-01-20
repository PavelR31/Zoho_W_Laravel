<?php

namespace App\Http\Controllers;

use App\Services\ZohoService;
use Illuminate\Http\Request;

class ZohoCreatorController extends Controller
{
    protected $zoho;

    public function __construct(ZohoService $zoho)
    {
        $this->zoho = $zoho;
    }

    // --- LISTA DE ARTÍCULOS EN JSON ---
    public function indexArticulos()
    {
        // Si no te sale nada, verifica que en Zoho el reporte se llame así
        $res = $this->zoho->get('Articulos_Report');
        return response()->json($res);
    }

    // --- LISTA DE CLIENTES EN JSON ---
    public function indexClientes()
    {
        $res = $this->zoho->get('Clientes_Report');
        return response()->json($res);
    }

    // --- LISTA DE FACTURAS EN JSON ---
    public function indexFacturas()
    {
        $res = $this->zoho->get('Facturas_Report');
        return response()->json($res);
    }
}