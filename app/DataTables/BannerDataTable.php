<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use App\Models\Banner;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BannerDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', fn ($banner) =>
                Carbon::parse($banner->created_at)->format('Y-m-d h:i A')
            )
            ->editColumn('image', fn ($banner) =>
                '<div class="avatar avatar-lg me-2">
                    <img loading="lazy" src="' . $banner->image . '" alt="Banner" class="rounded" width="80">
                </div>'
            )
            ->editColumn('status', fn ($banner) =>
                "<div class='badge " . ($banner->status == Banner::ACTIVE ? "bg-success" : "bg-danger") . "'>"
                . ($banner->status == Banner::ACTIVE ? 1 : 0) .
                "</div>"
            )
            ->addColumn('action', function ($banner) {
                return view('admin.banner.action', compact('banner'))->render();
            })
            ->rawColumns(['image', 'status', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Banner $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('created_at', 'desc');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('banners-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom(TablePartials::domStyle())
            ->selectStyleSingle()
            ->buttons(TablePartials::buttonsList());
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('image')->title('Banner')->addClass('text-center'),
            Column::make('url')->title('Redirect URL'),
            Column::make('is_internal')->title('Internal Link'),
            Column::make('status')->title('Status'),
            Column::make('created_at')->title('Created'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(80)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'banners_' . date('YmdHis');
    }
}
