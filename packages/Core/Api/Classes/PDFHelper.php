<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 22/12/17
 * Time: 6:10 PM
 */

namespace Czone\Core\Api\Classes;


class PDFHelper
{

    public static function fromViewToPDF($viewTemplates, array $data, $pdfName, $output = null){
        if(!is_array($viewTemplates)){
            $viewTemplates = [$viewTemplates];
        }
        if(config('pdf.driver', 'dompdf') === 'dompdf'){
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadView($viewTemplates[0], $data);
            return $pdf->output();
        }elseif(config('pdf.driver', 'dompdf') === 'tcpdf'){
            $pdf_settings = config('tcpdf');
            $pdf = new \Elibyy\TCPDF\TCPDF($pdf_settings['page_orientation'], $pdf_settings['page_units'], $pdf_settings['page_format'], true, 'UTF-8', false);

            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);

            foreach ($viewTemplates as $viewTemplate){
                $pdf->AddPage();
                $pdf->writeHTML(view($viewTemplate, $data)->render());
            }

            return $pdf->output($pdfName, $output);
        }


    }

    public static function fromHtmlToPDF($html, $pdfName, $output = null){

        if(config('pdf.driver', 'dompdf') === 'dompdf'){
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHtml($html);
            return $pdf->output();
        }elseif(config('pdf.driver', 'dompdf') === 'tcpdf'){
            $pdf_settings = config('tcpdf');
            $pdf = new \Elibyy\TCPDF\TCPDF($pdf_settings['page_orientation'], $pdf_settings['page_units'], $pdf_settings['page_format'], true, 'UTF-8', false);

            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);

            $pdf->AddPage();
            $pdf->writeHTML($html);


            return $pdf->output($pdfName, $output);
        }


    }
}