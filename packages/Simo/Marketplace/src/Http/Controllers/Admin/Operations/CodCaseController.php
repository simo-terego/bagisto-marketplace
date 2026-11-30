<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Support\Operations\CodPipeline;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Sales\Repositories\OrderRepository;

class CodCaseController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CodCaseRepository $codCaseRepository,
        protected CustomerRepository $customerRepository,
        protected OrderRepository $orderRepository
    ) {}

    /**
     * Kanban board of all COD cases grouped by pipeline stage.
     */
    public function index()
    {
        $cases = $this->codCaseRepository->all()->sortByDesc('id');

        $grouped = $cases->groupBy('status');

        return view('marketplace::admin.operations.crm.index', [
            'grouped' => $grouped,
            'stages' => CodPipeline::STAGE_LABELS,
        ]);
    }

    /**
     * Call queue: new and calling cases, oldest first.
     */
    public function queue()
    {
        $cases = $this->codCaseRepository
            ->findWhereIn('status', [CodCase::STAGE_NEW, CodCase::STAGE_CALLING])
            ->sortBy('created_at');

        return view('marketplace::admin.operations.crm.queue', [
            'cases' => $cases,
        ]);
    }

    /**
     * Case view: customer, items, call history, outcome buttons.
     */
    public function show(int $id)
    {
        $case = $this->codCaseRepository->findOrFail($id);

        return view('marketplace::admin.operations.crm.show', [
            'case' => $case,
            'order' => $case->order,
            'callLogs' => $case->callLogs,
            'outcomes' => CodCase::OUTCOMES,
            'stages' => CodPipeline::STAGE_LABELS,
            'allowedTransitions' => CodPipeline::ALLOWED_TRANSITIONS[$case->status] ?? [],
        ]);
    }

    /**
     * Record a confirmation-call outcome.
     */
    public function callOutcome(Request $request, int $id)
    {
        $data = $request->validate([
            'outcome' => 'required|in:'.implode(',', CodCase::OUTCOMES),
            'note' => 'nullable|string|max:1000',
            'next_call_at' => 'nullable|date',
        ]);

        $case = $this->codCaseRepository->findOrFail($id);

        try {
            $case = CodPipeline::recordCallOutcome(
                $case,
                $data['outcome'],
                auth('admin')->id(),
                $data['note'] ?? null,
                $data['next_call_at'] ?? null
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.crm.show', $id)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.crm.show', $id)
            ->with('success', 'Call recorded. Case is now '.CodPipeline::STAGE_LABELS[$case->status].'.');
    }

    /**
     * Move a case to another pipeline stage manually.
     */
    public function move(Request $request, int $id)
    {
        $data = $request->validate([
            'stage' => 'required|in:'.implode(',', CodCase::STAGES),
            'cash_collected' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ]);

        $case = $this->codCaseRepository->findOrFail($id);

        try {
            $case = CodPipeline::transition(
                $case,
                $data['stage'],
                auth('admin')->id(),
                $data['note'] ?? null,
                ['cash_collected' => $data['cash_collected'] ?? 0]
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.crm.show', $id)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.crm.show', $id)
            ->with('success', 'Case moved to '.CodPipeline::STAGE_LABELS[$case->status].'.');
    }

    /**
     * Customers: order history and total spent per customer.
     */
    public function customers()
    {
        $customers = $this->customerRepository->all();

        $rows = [];

        foreach ($customers as $customer) {
            $orders = $this->orderRepository->findWhere(['customer_id' => $customer->id]);

            $rows[] = [
                'customer' => $customer,
                'orders_count' => $orders->count(),
                'total_spent' => (float) $orders->sum('grand_total'),
                'last_order_at' => $orders->max('created_at'),
            ];
        }

        usort($rows, fn ($a, $b) => $b['total_spent'] <=> $a['total_spent']);

        return view('marketplace::admin.operations.crm.customers', [
            'rows' => $rows,
        ]);
    }
}
