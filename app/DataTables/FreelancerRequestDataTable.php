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
                $categoryName = $query->category_name ?? ($query->data['other_category'] ?? 'N/A');
                return '<div><b>Category:</b> ' . $categoryName . '</div>' .
                    '<div><b>About:</b> ' . ($query->data['about'] ?? 'N/A') . '</div>';
            })
            // 👇 Ye new line add karo
            ->editColumn('price', function ($query) {
                // JSON data me se price nikalo (agar exist kare)
                $price = $query->data['price'] ?? null;
    
                // Agar price nahi mila ya empty hai → 0 return karo
                return $price ? number_format($price) : '0';
            })
            ->editColumn('per_side', function ($query) {
                // JSON data me se price nikalo (agar exist kare)
                $price = $query->data['per_side'] ?? null;
    
                // Agar price nahi mila ya empty hai → 0 return karo
                return $price ? number_format($price) : '0';
            })
            // ->addColumn('action', fn ($query) => RequestStatusEnum::APPROVED !== $query->status ? view('admin.freelancer-requests.action') : '')
            ->addColumn('action', fn ($query) => view('admin.freelancer-requests.action'))
            ->filterColumn('user_name', function ($query, $keyword): void {
                $query->where('users.name', 'like', "%{$keyword}%");
            })
            // user_phone search
            ->filterColumn('user_phone', function($query, $keyword) {
                $query->where('users.phone', 'like', "%{$keyword}%");
            })
            // user_email search
            ->filterColumn('user_email', function($query, $keyword) {
                $query->where('users.email', 'like', "%{$keyword}%");
            })
            // category_name search
            // ->filterColumn('category_name', function($query, $keyword) {
            //     $query->where('freelancer_categories.name', 'like', "%{$keyword}%");
            // })

            ->filterColumn('category_name', function($query, $keyword) {

                $query->where(function ($q) use ($keyword) {
            
                    $q->where('freelancer_categories.name', 'like', "%{$keyword}%");
            
                    $q->orWhereRaw(
                        "JSON_UNQUOTE(JSON_EXTRACT(freelancer_requests.data, '$.other_category')) LIKE ?",
                        ["%{$keyword}%"]
                    );
            
                });
            
            })

            ->editColumn('category_name', function ($query) {

                if (!empty($query->category_name)) {
                    return $query->category_name;
                }
            
                if (!empty($query->data['other_category'])) {
                    return '<span class="badge bg-info">Other: ' . $query->data['other_category'] . '</span>';
                }
            
                return 'N/A';
            })
            
            // price search (JSON field)
            ->filterColumn('price', function($query, $keyword) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(freelancer_requests.data, '$.price')) LIKE ?", ["%{$keyword}%"]);
            })
            ->filterColumn('per_side', function($query, $keyword) {
                $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(freelancer_requests.data, '$.per_side')) LIKE ?", ["%{$keyword}%"]);
            })
            ->rawColumns(['action', 'status', 'details', 'category_name'])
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
            Column::make('price')
                ->title('Price')
                ->searchable(true)
                ->orderable(true),
            Column::make('per_side')
                ->title('Per Side')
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
