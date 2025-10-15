<?php

namespace Modules\Employee\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\Employee\Entities\Employee;
use Modules\Employee\Repositories\Interfaces\EmployeeRepositoryInterface;
use Illuminate\Support\Facades\Schema;
class EmployeeRepository implements EmployeeRepositoryInterface
{
    use ApiCrudTrait;

    protected $model;

    public function __construct(Employee $employee)
    {
        $this->model = $employee;
    }

    public function all($request)
    {
        $query = $this->model->newQuery();

        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('search');
            $sortColumn = $request->input('sort_column', 'etf_no');
            $sortDirection = $request->input('sort_direction', 'desc');

            if (!empty($search)) {
                $columns = Schema::getColumnListing($this->model->getTable());
                $query->where(function ($q) use ($columns, $search) {
                        foreach ($columns as $column) {
                            $q->orWhere($column, 'like', "%{$search}%");
                        }
                    });
            }

            $query->orderBy($sortColumn, $sortDirection);

            $results = $query->paginate($pageSize, ['*'], 'page', $request->input('page.current_page', 1));

            return [
                'data' => $results->items(),
                'total' => $results->total(),
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
            ];
        }

        return $query->get();
    }

    public function newAll($request)
    {
        $query = $this->model->newQuery();
        $query->where('status', 'Temporary');

        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('search');
            $sortColumn = $request->input('sort_column', 'id');
            $sortDirection = $request->input('sort_direction', 'desc');

            if (!empty($search)) {
                $columns = Schema::getColumnListing($this->model->getTable());
                $query->where(function ($q) use ($columns, $search) {
                        foreach ($columns as $column) {
                            $q->orWhere($column, 'like', "%{$search}%");
                        }
                    });
            }

            $query->orderBy($sortColumn, $sortDirection);

            $results = $query->paginate($pageSize, ['*'], 'page', $request->input('page.current_page', 1));

            return [
                'data' => $results->items(),
                'total' => $results->total(),
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
            ];
        }

        return $query->get();
    }

    public function employee($request)
    {
        $query = $this->model->newQuery();

        if ($request) {
            $results = $query->get();
            return [
                'data' => $results,
            ];
        }

        return $query->get();
    }

    public function allData()
    {
        return $this->model->query();
    }
    
}






