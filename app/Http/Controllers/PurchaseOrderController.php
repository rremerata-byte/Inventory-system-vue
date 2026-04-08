<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = PurchaseOrder::with(['product', 'orderedBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    protected function ensureAdmin()
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $order = PurchaseOrder::create([
            'product_id' => $validated['product_id'],
            'supplier_name' => $validated['supplier_name'],
            'quantity' => $validated['quantity'],
            'status' => 'pending',
            'ordered_by' => Auth::id(),
            'notes' => $validated['notes'] ?? null,
            'ordered_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Purchase Order Created',
            'details' => "Created PO #{$order->id} for product {$order->product->name} ({$order->quantity})",
            'color_class' => 'badge-success',
        ]);

        return response()->json(['message' => 'Purchase order created', 'data' => $order]);
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $order = PurchaseOrder::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,received',
        ]);

        $oldStatus = $order->status;
        $order->status = $validated['status'];

        if ($validated['status'] === 'received' && $order->status !== 'received') {
            $order->received_at = now();
            $order->product->increment('stock', $order->quantity);
        }

        $order->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Purchase Order Status Updated',
            'details' => "Updated status of PO #{$order->id} from {$oldStatus} to {$order->status}",
            'color_class' => 'badge-info',
        ]);

        return response()->json(['message' => 'Purchase order updated', 'data' => $order]);
    }

    public function receive(Request $request, $id)
    {
        $this->ensureAdmin();

        $order = PurchaseOrder::findOrFail($id);

        if ($order->status === 'received') {
            return response()->json(['message' => 'Order already received'], 422);
        }

        $order->status = 'received';
        $order->received_at = now();
        $order->save();

        $order->product->increment('stock', $order->quantity);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Purchase Order Received',
            'details' => "Received PO #{$order->id}; product {$order->product->name} stock increased by {$order->quantity}",
            'color_class' => 'badge-success',
        ]);

        return response()->json(['message' => 'Purchase order marked as received', 'data' => $order]);
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        $order = PurchaseOrder::findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Only pending orders can be deleted'], 403);
        }

        $order->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Purchase Order Deleted',
            'details' => "Deleted pending PO #{$id}",
            'color_class' => 'badge-danger',
        ]);

        return response()->json(['message' => 'Purchase order deleted']);
    }
}