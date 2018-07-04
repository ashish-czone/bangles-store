<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 31/10/17
 * Time: 12:55 PM
 */

namespace Czone\Sales\Models;


class Invoice extends \Eloquent
{

    public $timestamps = true;

    protected $fillable =   ["order_id","created_at","updated_at","transaction_id"];

    public static function boot()
    {
        parent::boot();
        static::saved(function(Invoice $invoice){
            //$invoice->generateInvoice();
        });
        static::deleted(function (Invoice $invoice){
            //$invoice->removeInvoice();
        });
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class);
    }

    public function generateInvoice(){
        $this->removeInvoice();
        $filePath = public_path('storage'.DIRECTORY_SEPARATOR.'invoices'.DIRECTORY_SEPARATOR.'invoice_'.$this->getKey().'.pdf');
        $pdf_settings = config('tcpdf');

        $pdf = new \Elibyy\TCPDF\TCPDF($pdf_settings['page_orientation'], $pdf_settings['page_units'], $pdf_settings['page_format'], true, 'UTF-8', false);

        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage();
        $pdf->writeHTML(view('sales::invoice', ['invoice' => $this])->render());
        $pdf->output($filePath, 'F');
    }

    public function removeInvoice(){
        $filePath = public_path('storage'.DIRECTORY_SEPARATOR.'invoices'.DIRECTORY_SEPARATOR.'invoice_'.$this->getKey().'.pdf');
        if(\Storage::exists($filePath)){
            \Storage::delete($filePath);
        }
    }
}