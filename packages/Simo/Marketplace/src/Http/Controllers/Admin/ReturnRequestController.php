<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Models\ReturnRequest;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\ReturnRequestRepository;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;

/**
 * Admin review of customer cancel / return requests. Approving a cancel
 * request cancels the order through Bagisto core (which also returns the
 * stock); approving a return closes the order and marks any delivered
 * marketplace shipment returned. Rejection leaves the order untouched.
 */
class ReturnRequestController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ReturnRequestRepository $returnRequestRepository,
        protected OrderRepository $orderRepository
    ) {}

    /**
     * List all requests, newest first, with the order and customer.
     */
    public function index()
    {
        $requests = $this->returnRequestRepository
            ->scopeQuery(fn ($query) => $query->with(['order', 'customer'])->orderByDesc('id'))
            ->paginate(15);

        return view('marketplace::admin.returns.index', [
            'requests' => $requests,
        ]);
    }

    /**
     * Approve a pending request and update the order accordingly.
     */
    public function approve(int $id)
    {
        $request = $this->returnRequestRepository->findOrFail($id);

        if ($request->status !== ReturnRequest::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.returns.index')
                ->with('error', 'Only a pending request can be approved.');
        }

        $order = $this->orderRepository->findOrFail($request->order_id);
        $order->load('items');

        if ($request->type === ReturnRequest::TYPE_CANCEL) {
            if (! $this->orderRepository->cancel($order)) {
                return redirect()->route('admin.marketplace.returns.index')
                    ->with('error', 'The order could not be cancelled (it may already be invoiced or shipped). Reject the request instead, or cancel it from the order page.');
            }
        } else {
            $this->orderRepository->update(['status' => Order::STATUS_CLOSED], $order->id);

            Shipment::query()
                ->where('order_id', $order->id)
                ->where('status', Shipment::STATUS_DELIVERED)
                ->update(['status' => Shipment::STATUS_RETURNED]);
        }

        $this->returnRequestRepository->update([
            'status' => ReturnRequest::STATUS_APPROVED,
            'resolved_by' => auth('admin')->id(),
            'resolved_at' => now(),
        ], $id);

        return redirect()->route('admin.marketplace.returns.index')
            ->with('success', 'Request approved and the order was updated.');
    }

    /**
     * Reject a pending request, optionally with a note for the customer.
     */
    public function reject(int $id)
    {
        $request = $this->returnRequestRepository->findOrFail($id);

        if ($request->status !== ReturnRequest::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.returns.index')
                ->with('error', 'Only a pending request can be rejected.');
        }

        $data = request()->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $this->returnRequestRepository->update([
            'status' => ReturnRequest::STATUS_REJECTED,
            'admin_note' => $data['admin_note'] ?? null,
            'resolved_by' => auth('admin')->id(),
            'resolved_at' => now(),
        ], $id);

        return redirect()->route('admin.marketplace.returns.index')
            ->with('success', 'Request rejected. The order is unchanged.');
    }
}
