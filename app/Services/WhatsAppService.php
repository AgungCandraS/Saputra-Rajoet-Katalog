<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;

class WhatsAppService
{
    /**
     * Your business WhatsApp number (with country code, no + or spaces)
     * e.g., '6281234567890' for Indonesia
     */
    protected $businessNumber;

    public function __construct()
    {
        $this->businessNumber = Setting::get('whatsapp_number', config('whatsapp.business_number', '6281234567890'));
    }

    /**
     * Generate a simple product inquiry message for catalog.
     */
    public function generateProductInquiryMessage($product, $variant = null)
    {
        $message = "Halo *Fashion Rajut Shop*, saya tertarik dengan produk ini:\n\n";
        $message .= "• *{$product->name}*\n";
        $message .= '  Harga: Rp '.number_format($product->price, 0, ',', '.')."\n";
        if ($variant) {
            $message .= '  Varian: '.($variant->size ?? '-').' / '.($variant->color ?? '-')."\n";
        }
        $message .= '  Link: '.route('product.show', $product->slug)."\n\n";
        $message .= 'Apakah stok masih tersedia?';

        $message = urlencode($message);

        return "https://wa.me/{$this->businessNumber}?text={$message}";
    }

    /**
     * Generate a formatted message for the order.
     */
    public function generateOrderMessage(Order $order)
    {
        $message = "Halo *Fashion Rajut Shop*, saya ingin pesan:\n\n";
        $message .= "*Order ID:* #{$order->order_number}\n";
        $message .= "------------------------------------------\n";

        foreach ($order->items as $item) {
            $message .= "• *{$item->product->name}*\n";
            if ($item->variant) {
                $message .= "  Ukuran: {$item->variant->size}\n";
                $message .= "  Warna: {$item->variant->color}\n";
            }
            $message .= "  Qty: {$item->quantity} x Rp ".number_format($item->unit_price, 0, ',', '.')."\n\n";
        }

        $message .= "------------------------------------------\n";
        $message .= '*Subtotal:* Rp '.number_format($order->subtotal, 0, ',', '.')."\n";
        $message .= "*Ongkir:* (Akan dikonfirmasi oleh admin)\n";
        $message .= '*Total:* *Rp '.number_format($order->total_amount, 0, ',', '.')."*\n\n";

        $message .= "*Data Pengiriman:*\n";
        $message .= "Nama: {$order->customer_name}\n";
        $message .= "Alamat: {$order->shipping_address_street}, {$order->shipping_address_city}, {$order->shipping_address_postal_code}\n";
        $message .= 'Catatan: '.($order->customer_notes ?? '-')."\n\n";

        $message .= 'Mohon konfirmasi ketersediaan stok dan biaya ongkir. Terima kasih!';

        return $message;
    }

    /**
     * Generate a WhatsApp click-to-chat link.
     */
    public function generateWhatsAppLink(Order $order)
    {
        $message = urlencode($this->generateOrderMessage($order));

        return "https://wa.me/{$this->businessNumber}?text={$message}";
    }

    /**
     * Update order with message details and mark as notified.
     */
    public function sendOrderNotification(Order $order)
    {
        $order->update([
            'whatsapp_message' => $this->generateOrderMessage($order),
            'whatsapp_sent_at' => now(),
        ]);

        return $order;
    }
}
