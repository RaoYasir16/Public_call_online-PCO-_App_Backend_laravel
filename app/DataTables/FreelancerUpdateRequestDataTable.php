<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use App\Enums\Freelancer\RequestStatusEnum;
use App\Models\FreelancerProfileUpdateRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FreelancerUpdateRequestDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', fn ($query) => Carbon::parse($query->created_at)->format('Y-m-d H:i a'))
            ->editColumn('updated_at', fn ($query) => Carbon::parse($query->updated_at)->format('Y-m-d H:i a'))
            ->editColumn('status', fn ($query) => "<div class='badge {$query->status->color()}'>{$query->status->label()}</div>")
            ->addColumn('details', fn ($query) => view('admin.freelancer-update-requests.details', compact('query')))
            ->addColumn('action', fn ($query) => RequestStatusEnum::APPROVED !== $query->status ? view('admin.freelancer-update-requests.action') : '')
            ->addColumn('freelancer', fn ($query) => $this->basicDetails($query->user))
            ->rawColumns(['action', 'status', 'details', 'freelancer'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(FreelancerProfileUpdateRequest $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['user'])
            ->where('status', '!=', RequestStatusEnum::APPROVED)
            ->orderBy('id', 'DESC');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('freelancers-update-request-table')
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
            Column::computed('id', '#'),
            Column::computed('freelancer', 'Freelancer'),
            Column::computed('details', 'New Details')->width('25%'),
            Column::computed('status'),
            Column::computed('created_at', 'Requested At'),
            Column::computed('updated_at', "Last Updated"),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'freelancers_update_requests_' . date('YmdHis');
    }

    /**
     * @param $query
     * @return string
     */
    private function basicDetails($query): string
    {
        return "
                <div class='d-flex align-items-center'>
                    <div class='avatar avatar-lg me-2'>
                        <img loading='lazy' src='{$query->profile_picture_url}' alt='Avatar' class='rounded-circle' />
                    </div>
                    <div>
                        <p class='mb-0'><b>ID: </b> {$query->freelancer_id}</p>
                        <p class='mb-0'><b>Name: </b> {$query->name}</p>
                        <p class='mb-0'><b>Phone: </b> {$query->phone}</p>
                        <p class='mb-0'><b>Email: </b> {$query->email}</p>
                    </div>
                </div>";
    }
}
