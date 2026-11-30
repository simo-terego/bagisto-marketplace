<?php

namespace Simo\Marketplace\DataGrids;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class SellerDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        return DB::table('sellers')
            ->select(
                'sellers.id',
                'sellers.shop_name',
                'sellers.slug',
                'sellers.email',
                'sellers.phone',
                'sellers.status',
                'sellers.commission_rate',
                'sellers.created_at',
                DB::raw('(SELECT COUNT(*) FROM products WHERE products.seller_id = sellers.id) as products_count')
            );
    }

    /**
     * Add columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'shop_name',
            'label' => 'Shop',
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'email',
            'label' => 'Email',
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'phone',
            'label' => 'Phone',
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'products_count',
            'label' => 'Products',
            'type' => 'integer',
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'commission_rate',
            'label' => 'Commission %',
            'type' => 'decimal',
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => 'Status',
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'dropdown',
            'filterable_options' => [
                ['label' => 'Pending', 'value' => 'pending'],
                ['label' => 'Approved', 'value' => 'approved'],
                ['label' => 'Rejected', 'value' => 'rejected'],
                ['label' => 'Suspended', 'value' => 'suspended'],
            ],
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => 'Created',
            'type' => 'datetime',
            'sortable' => true,
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        $this->addAction([
            'index' => 'edit',
            'icon' => 'icon-edit',
            'title' => 'Edit',
            'method' => 'GET',
            'url' => fn ($row) => route('admin.marketplace.sellers.edit', $row->id),
        ]);

        $this->addAction([
            'index' => 'approve',
            'icon' => 'icon-check',
            'title' => 'Approve',
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.approve', $row->id),
            'condition' => fn ($row) => in_array($row->status, ['pending', 'suspended']),
        ]);

        $this->addAction([
            'index' => 'reject',
            'icon' => 'icon-cancel',
            'title' => 'Reject',
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.reject', $row->id),
            'condition' => fn ($row) => $row->status === 'pending',
        ]);

        $this->addAction([
            'index' => 'suspend',
            'icon' => 'icon-pause',
            'title' => 'Suspend',
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.suspend', $row->id),
            'condition' => fn ($row) => $row->status === 'approved',
        ]);
    }
}
