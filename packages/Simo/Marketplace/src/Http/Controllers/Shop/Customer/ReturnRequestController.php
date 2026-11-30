<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Simo\Marketplace\Models\ReturnRequest;
use Simo\Marketplace\Repositories\ReturnRequestRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Customer cancel / return requests: list, file a request for one of the
 * customer's own orders, with the reason. The eligibility rules live on
 * the ReturnRequest model (cancel only before shipping / delivery, return
 * only for delivered orders); a second pending request of the same type
 * for the same order is refused.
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
     * List the customer's own requests, newest first.
     */
    public function index()
    {
        $customer = auth('customer')->user();

        $requests = $this->returnRequestRepository
            ->scopeQuery(fn ($query) => $query->with('order')->where('customer_id', $customer->id)->orderByDesc('id'))
            ->paginate(10);

        return view('marketplace::customer.returns.index', [
            'customer' => $customer,
            'requests' => $requests,
        ]);
    }

    /**
     * Show the request form for one order. The type is fixed by the order
     * state: an unshipped order can only be cancelled, a delivered order
     * can only be returned.
     */
    public function create(int $orderId)
    {
        $customer = auth('customer')->user();

        $order = $this->orderRepository->findOneWhere([
            'customer_id' => $customer->id,
            'id' => $orderId,
        ]);

        abort_if(! $order, 404);

        $order->load('items');

        $type = ReturnRequest::allowedType($order);

        if (! $type) {
            return redirect()->route('shop.customers.account.orders.view', $order->id)
                ->with('error', 'This order can no longer be cancelled or returned.');
        }

        if (ReturnRequest::pendingFor($order->id, $type)) {
            return redirect()->route('shop.marketplace.customer.returns.index')
                ->with('error', 'You already have a pending '.($type === ReturnRequest::TYPE_CANCEL ? 'cancellation' : 'return').' request for this order.');
        }

        return view('marketplace::customer.returns.create', [
            'customer' => $customer,
            'order' => $order,
            'type' => $type,
        ]);
    }

    /**
     * Store a new request for one of the customer's own orders.
     */
    public function store(int $orderId)
    {
        $customer = auth('customer')->user();

        $order = $this->orderRepository->findOneWhere([
            'customer_id' => $customer->id,
            'id' => $orderId,
        ]);

        abort_if(! $order, 404);

        $order->load('items');

        $data = request()->validate([
            'type' => 'required|in:cancel,return',
            'reason' => 'required|string|max:1000',
        ]);

        if (ReturnRequest::allowedType($order) !== $data['type']) {
            return redirect()->route('shop.customers.account.orders.view', $order->id)
                ->with('error', 'This order cannot be '.($data['type'] === 'cancel' ? 'cancelled' : 'returned').' right now.');
        }

        if (ReturnRequest::pendingFor($order->id, $data['type'])) {
            return redirect()->route('shop.marketplace.customer.returns.index')
                ->with('error', 'You already have a pending request for this order.');
        }

        $this->returnRequestRepository->create([
            'customer_id' => $customer->id,
            'order_id' => $order->id,
            'type' => $data['type'],
            'reason' => $data['reason'],
            'status' => ReturnRequest::STATUS_PENDING,
        ]);

        return redirect()->route('shop.marketplace.customer.returns.index')
            ->with('success', 'Your '.($data['type'] === 'cancel' ? 'cancellation' : 'return').' request was sent. The store will review it and update your order.');
    }
}
