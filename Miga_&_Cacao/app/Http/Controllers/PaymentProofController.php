<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Support\AdminPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentProofController extends Controller
{
    public function show(Request $request, Order $order, OrderPayment $payment): BinaryFileResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->id, 404);

        $user = $request->user();

        $isOwner = $user && (int) $order->user_id === (int) $user->id;
        $isStaff = $user && $user->can(AdminPermissions::ORDERS_VIEW);

        abort_unless($isOwner || $isStaff, 403);

        abort_if(blank($payment->proof_path), 404);

        $disk = $this->resolveDisk($payment);

        abort_if($disk === null, 404);

        $extension = pathinfo($payment->proof_path, PATHINFO_EXTENSION);
        $filename = 'comprobante-'.$order->number.($extension ? ".{$extension}" : '');
        $absolutePath = Storage::disk($disk)->path($payment->proof_path);
        $headers = [
            'Content-Type' => Storage::disk($disk)->mimeType($payment->proof_path) ?: 'application/octet-stream',
        ];

        if ($request->boolean('download')) {
            return response()->download($absolutePath, $filename, $headers);
        }

        return response()
            ->file($absolutePath, $headers)
            ->setContentDisposition('inline', $filename);
    }

    private function resolveDisk(OrderPayment $payment): ?string
    {
        foreach ([$payment->proofDisk(), 'public'] as $candidate) {
            if (Storage::disk($candidate)->exists($payment->proof_path)) {
                return $candidate;
            }
        }

        return null;
    }
}
