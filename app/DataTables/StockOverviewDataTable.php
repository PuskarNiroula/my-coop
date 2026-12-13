<?php

namespace App\DataTables;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\DB;

class StockOverviewDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('stock_out', function ($stock) {
                return number_format($stock->stock_in - $stock->available_stock, 2);
            })
            ->editColumn('stock_in', function ($stock) {
                return number_format($stock->stock_in, 2);
            })
            ->editColumn('available_stock', function ($stock) {
                return number_format($stock->available_stock, 2);
            })
            ->setRowId('stock_id');
    }

    public function query(Stock $model): QueryBuilder
    {
        return $model->newQuery()->stockOverview();
    }


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('stock_over_view-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'responsive' => false,
                'autoWidth' => false,
                'pageLength' => 10,
                'lengthMenu' => [10, 25, 50, 100],
                'dom' => '<"data-table-controls"lf>rt<"data-table-footer"ip>',
                'language' => [
                    'search' => '',
                    'searchPlaceholder' => 'Search product...',
                    'lengthMenu' => 'Show _MENU_ entries',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ products',
                    'infoEmpty' => 'No products found',
                    'emptyTable' => 'No stock records available',
                    'zeroRecords' => 'No matching products found',
                    'processing' => 'Loading stock records...',
                ],
            ])
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('SN')
                ->searchable(false)
                ->orderable(false)
                ->width(60),

            Column::make('product')
                ->title('Product Name'),

            Column::make('unit')
                ->title('Unit'),

            Column::make('stock_in')
                ->title('Stock In'),

            Column::computed('stock_out')
                ->title('Stock Out')
                ->searchable(false),

            Column::make('available_stock')
                ->title('Available Stock')
                ->searchable(false),

        ];
    }

    protected function filename(): string
    {
        return 'StockOverview_' . date('YmdHis');
    }
}
