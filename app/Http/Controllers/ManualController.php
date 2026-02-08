<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class ManualController extends Controller
{
    public function index()
    {
        return view('manual');
    }

    public function pdf()
    {
        $pdf = Pdf::loadView('manual.pdf');
        return $pdf->download('manual-vencify.pdf');
    }
}
