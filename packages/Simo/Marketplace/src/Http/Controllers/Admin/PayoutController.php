<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Repositories\PayoutRepository;
use Webkul\Admin\Http\Controllers\Controller;

class PayoutController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected PayoutRepository $payoutRepository
    ) {}

    /**
     * List all payout requests.
     */
    public function index()
    {
        $payouts = $this->payoutRepository->all()->sortByDesc('id');

        return view('marketplace::admin.payouts.index', [
            'payouts' => $payouts,
        ]);
    }

    /**
     * Approve a pending payout request.
     */
    public function approve(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', 'Only a pending payout can be approved.');
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_APPROVED], $id);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', 'Payout approved.');
    }

    /**
     * Mark an approved payout as paid.
     */
    public function pay(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_APPROVED) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', 'Only an approved payout can be marked as paid.');
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_PAID], $id);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', 'Payout marked as paid.');
    }

    /**
     * Reject a pending payout request.
     */
    public function reject(int $id)
    {
        $payout = $this->payoutRepository->findOrFail($id);

        if ($payout->status !== Payout::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.payouts.index')
                ->with('error', 'Only a pending payout can be rejected.');
        }

        $this->payoutRepository->update(['status' => Payout::STATUS_REJECTED], $id);

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', 'Payout rejected. The amount returns to the seller balance.');
    }
}
