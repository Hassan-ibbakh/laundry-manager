<?php

namespace App\Support;

use App\Models\Order;
use TCPDF;

/**
 * Génération des documents PDF d'une commande (arabe, de droite à gauche).
 */
class OrderPdf
{
    /** Bon de commande A4. */
    public static function a4(Order $order): string
    {
        return self::render($order, 'laundry.orders.pdf', 'A4', 12, 10, 'Commande ');
    }

    /** Ticket pour imprimante thermique 80 mm. */
    public static function ticket(Order $order): string
    {
        return self::render($order, 'laundry.orders.ticket', [80, 220], 4, 8, 'Ticket ');
    }

    public static function a4Filename(Order $order): string
    {
        return 'commande-' . $order->order_number . '.pdf';
    }

    public static function ticketFilename(Order $order): string
    {
        return 'ticket-' . $order->order_number . '.pdf';
    }

    private static function render(Order $order, string $view, string|array $format, int $margin, int $fontSize, string $titlePrefix): string
    {
        $order->loadMissing(['client', 'items', 'laundry']);

        $pdf = new TCPDF('P', 'mm', $format, true, 'UTF-8', false);
        $pdf->setRTL(true);
        $pdf->SetCreator(config('app.name'));
        $pdf->SetTitle($titlePrefix . $order->order_number);
        $pdf->SetMargins($margin, $margin, $margin);
        $pdf->SetAutoPageBreak(true, $margin);
        $pdf->AddPage();
        $pdf->SetFont('dejavusans', '', $fontSize);
        $pdf->writeHTML(view($view, compact('order'))->render(), true, false, true, false, '');

        return $pdf->Output('', 'S');
    }
}
