
@extends('layouts.app')

@section('title', 'Stock Overview')
@section('page-title', 'Stock Overview')

@section('content')
    <div class="members-page">

        <div class="members-heading">
            <div>
                <h1>Stock Overview</h1>
                <p>Monitor inventory levels and track available stock.</p>
            </div>

            <a href="{{ route('stock.create') }}" class="member-add-btn">
                <i class="fa-solid fa-plus"></i>
                <span>Add Stock</span>
            </a>
        </div>

        <div class="stock-summary-grid">
            <div class="stock-summary-card">
                <div class="stock-summary-icon">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <span>Total Items</span>
                    <strong>{{ number_format($totalItems) }}</strong>
                </div>
            </div>

            <div class="stock-summary-card">
                <div class="stock-summary-icon stock-icon-green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div>
                    <span>In Stock</span>
                    <strong>{{ number_format($inStock) }}</strong>
                </div>
            </div>

            <div class="stock-summary-card">
                <div class="stock-summary-icon stock-icon-orange">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span>Low Stock</span>
                    <strong>{{ number_format($lowStock) }}</strong>
                </div>
            </div>

            <div class="stock-summary-card">
                <div class="stock-summary-icon stock-icon-red">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <span>Out of Stock</span>
                    <strong>{{ number_format($outOfStock) }}</strong>
                </div>
            </div>
        </div>

        <div class="data-table-card">
            <div class="data-table-header">
                <div class="data-table-heading">
                    <h2>Inventory List</h2>
                    <p>View and manage your current stock records.</p>
                </div>
            </div>

            <div class="data-table-body">
                <div class="data-table-wrapper">
                    {{ $dataTable->table(['class' => 'app-data-table w-100']) }}
                </div>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    @vite(['resources/css/member-table.css', 'resources/css/data-table.css'])
    @include('inventory.stock.style')
@endpush

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush
