<?php

namespace Modules\Products\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Products\Events\ProductCreated;

class GenerateProductQrCode implements ShouldQueue
{
    public function handle(ProductCreated $event): void
    {
        $product = $event->product;

        try {
            // Call your Laravel QR Core backend
            $qrCoreUrl = env('QR_CORE_URL', 'http://127.0.0.1:8000'); 
            
            // The frontend Next.js URL consumers will scan
            $destinationUrl = env('FRONTEND_URL', 'https://oafn.bio') . '/products/' . $product->slug;

            $response = Http::post("{$qrCoreUrl}/api/v1/qrcore/generate", [
                'destination_url' => $destinationUrl,
                'client_id'       => 'oafn.bio', // Identifier for your billing listener
            ]);

            if ($response->successful()) {
                // Save the short URL returned by your QR generator
                $product->update([
                    'qr_short_url' => $response->json('data.short_url'),
                    'qr_image_svg' => $response->json('data.qr_image')
                ]);
            } else {
                Log::error("QR Core failed for Product ID: {$product->id}", $response->json());
            }
        } catch (\Exception $e) {
            Log::error("QR Core Connection Error: " . $e->getMessage());
        }
    }
}