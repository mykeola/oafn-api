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
            // Retrieve URLs from your populated .env
            $qrCoreUrl = env('QR_CORE_URL', 'https://qr.oafn.bio'); 
            
            // The frontend Next.js URL consumers will scan
            $destinationUrl = env('FRONTEND_URL', 'https://oafn.bio') . '/products/' . $product->slug;

            // Make the secure Server-to-Server authenticated request
            $response = Http::withToken(env('QR_SERVICE_API_KEY'))
                ->post("{$qrCoreUrl}/api/v1/qrcore/generate", [
                    'destination_url' => $destinationUrl,
                    // 'client_id' => "OAFN Bio"
                ]);

            if ($response->successful()) {
                // Save the payload returned by your secure QR generator
                $product->update([
                    'qr_short_url' => $response->json('data.short_url'),
                    'qr_image_svg' => $response->json('data.qr_image')
                ]);
            } else {
                Log::error("QR Core failed for Product ID: {$product->id}", [
                    'status' => $response->status(),
                    'error' => $response->json()
                ]);
            }
        } catch (\Exception $e) {
            Log::error("QR Core Connection Error: " . $e->getMessage());
        }
    }
}
