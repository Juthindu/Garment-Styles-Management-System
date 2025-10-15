<?php
namespace Modules\Line\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\Line\Entities\Line;
use Illuminate\Support\Facades\Schema;
use Modules\Line\Repositories\Interfaces\LineRepositoryInterface;

class LineRepository implements LineRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(Line $line)
    {
        $this->model = $line;
    }

    public function all($request)
    {
        $query = $this->model->newQuery();

        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('search');
            $sortColumn = $request->input('sort_column', 'id');
            $sortDirection = $request->input('sort_direction', 'asc');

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
}

?>