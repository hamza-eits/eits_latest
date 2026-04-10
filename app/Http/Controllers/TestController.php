<?php

namespace App\Http\Controllers;

use ArPHP\I18N\Arabic;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facade;
use Illuminate\Http\Response;

use Barryvdh\Snappy\Facades\SnappyPdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TestController extends Controller
{
    /*
    public function test(Request $request)
    {
      
        $pdf = Pdf::loadView('test')
            ->setOption('fontDir', public_path('fonts'))
            ->setOption('fontCache', public_path('fonts'))
            ->setOption('defaultFont', 'Biro')
            ->setOption('isHtml5ParserEnabled', true)  
            ->setOption('isPhpEnabled', true); 


            return $pdf->stream();
    }
     */

     public function test(Request $request)
    {
      
        $pdf = Pdf::loadView('test.test2')
            ->setOption('fontDir', public_path('fonts'))
            ->setOption('fontCache', public_path('fonts'))
            ->setOption('defaultFont', 'Biro')
            ->setOption('isHtml5ParserEnabled', true)  
            ->setOption('isPhpEnabled', true); 


            return $pdf->stream();
    }
    
}
