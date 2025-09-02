<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use App\Enums\Freelancer\RequestStatusEnum;
use App\Models\FreelancerRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FreelancerRequestDataTable extends DataTable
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
            ->addColumn('details', function ($query) {
                $categoryName = $query->category_name ?? 'N/A';
                return '<div><b>Category:</b> ' . $categoryName . '</div>' .
                    '<div><b>About:</b> ' . ($query->data['about'] ?? '') . '</div>';
            })
            ->addColumn('action', fn ($query) => RequestStatusEnum::APPROVED !== $query->status ? view('admin.freelancer-requests.action') : '')
            ->filterColumn('user_name', function ($query, $keyword): void {
                $query->where('users.name', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_phone', function ($query, $keyword): void {
                $query->where('users.phone', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_email', function ($query, $keyword): void {
                $query->where('users.email', 'like', "%{$keyword}%");
            })
            ->filterColumn('category_name', function ($query, $keyword): void {
                $query->where('freelancer_categories.name', 'like', "%{$keyword}%");
            })
            ->filterColumn('status', function ($query, $keyword): void {
                $query->where('freelancer_requests.status', 'like', "%{$keyword}%");
            })
            ->filterColumn('created_at', function ($query, $keyword): void {
                $query->where('freelancer_requests.created_at', 'like', "%{$keyword}%");
            })
            ->filterColumn('updated_at', function ($query, $keyword): void {
                $query->where('freelancer_requests.updated_at', 'like', "%{$keyword}%");
            })
            ->rawColumns(['action', 'status', 'details'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(FreelancerRequest $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['user'])
            ->leftJoin('users', 'freelancer_requests.user_id', '=', 'users.id')
            ->leftJoin('freelancer_categories', function ($join): void {
                $join->on('freelancer_categories.id', '=', DB::raw("JSON_UNQUOTE(JSON_EXTRACT(freelancer_requests.data, '$.category_id'))"));
            })
            ->select([
                'freelancer_requests.*',
                'users.name as user_name',
                'users.phone as user_phone',
                'users.email as user_email',
                'freelancer_categories.name as category_name'
            ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('freelancers-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom(TablePartials::domStyle())
            ->selectStyleSingle()
            ->buttons(TablePartials::buttonsList())
            ->orderBy(0, 'desc'); // Order by first column (user_name) descending
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('user_name')
                ->title('Name')
                ->searchable(true)
                ->orderable(true),
            Column::make('user_phone')
                ->title('Phone')
                ->searchable(true)
                ->orderable(true),
            Column::make('user_email')
                ->title('Email')
                ->searchable(true)
                ->orderable(true),
            Column::make('category_name')
                ->title('Category')
                ->searchable(true)
                ->orderable(true),
            Column::computed('details')
                ->title('Details')
                ->width('25%')
                ->searchable(false)
                ->orderable(false),
            Column::make('status')
                ->title('Status')
                ->searchable(true)
                ->orderable(true),
            Column::make('created_at')
                ->title('Requested At')
                ->searchable(true)
                ->orderable(true),
            Column::make('updated_at')
                ->title('Last Updated')
                ->searchable(true)
                ->orderable(true),
            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'freelancers_requests_' . date('YmdHis');
    }
}
