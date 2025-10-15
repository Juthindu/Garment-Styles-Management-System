<?php
namespace Modules\Style\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\Style\Entities\Style;
use Modules\Style\Repositories\Interfaces\StyleRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class StyleRepository implements StyleRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(Style $style)
    {
        $this->model = $style;
    }

      public function all($request)
    {
        $query = $this->model->newQuery();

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
    
}
?>