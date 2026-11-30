<?php

return [
    [
        'key' => 'marketplace',
        'name' => 'Marketplace',
        'route' => 'admin.marketplace.sellers.index',
        'sort' => 3,
    ], [
        'key' => 'marketplace.sellers',
        'name' => 'Sellers',
        'route' => 'admin.marketplace.sellers.index',
        'sort' => 1,
    ], [
        'key' => 'marketplace.payouts',
        'name' => 'Payouts',
        'route' => 'admin.marketplace.payouts.index',
        'sort' => 2,
    ], [
        'key' => 'marketplace.returns',
        'name' => 'Cancel / Return Requests',
        'route' => 'admin.marketplace.returns.index',
        'sort' => 5,
    ], [
        'key' => 'marketplace.coupons',
        'name' => 'Coupons',
        'route' => 'admin.marketplace.coupons.index',
        'sort' => 3,
    ], [
        'key' => 'marketplace.sections',
        'name' => 'Homepage Sections',
        'route' => 'admin.marketplace.sections.index',
        'sort' => 4,
    ], [
        'key' => 'marketplace.operations',
        'name' => 'Operations',
        'route' => 'admin.marketplace.operations.dashboard',
        'sort' => 5,
    ], [
        'key' => 'marketplace.operations.dashboard',
        'name' => 'Dashboard',
        'route' => 'admin.marketplace.operations.dashboard',
        'sort' => 1,
    ], [
        'key' => 'marketplace.operations.crm',
        'name' => 'COD CRM',
        'route' => 'admin.marketplace.operations.crm.index',
        'sort' => 2,
    ], [
        'key' => 'marketplace.operations.dispatch',
        'name' => 'Dispatch',
        'route' => 'admin.marketplace.operations.dispatch.board',
        'sort' => 3,
    ], [
        'key' => 'marketplace.operations.couriers',
        'name' => 'Couriers & Drivers',
        'route' => 'admin.marketplace.operations.couriers.index',
        'sort' => 4,
    ], [
        'key' => 'marketplace.operations.settlement',
        'name' => 'Cash Settlement',
        'route' => 'admin.marketplace.operations.settlement.index',
        'sort' => 5,
    ], [
        'key' => 'marketplace.operations.pos',
        'name' => 'POS',
        'route' => 'admin.marketplace.operations.pos.registers',
        'sort' => 6,
    ],
];
