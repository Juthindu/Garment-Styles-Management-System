<?php
namespace Modules\WorkingLine\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\WorkingLine\Entities\WorkingLine;
use Modules\WorkingLine\Repositories\Interfaces\WorkingLineRepositoryInterface;
use Illuminate\Support\Facades\Schema;
class WorkingLineRepository implements WorkingLineRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(WorkingLine $workingLine)
    {
        
        $this->model = $workingLine;
       
    }
    
    public function all($request)
    {
        $query = $this->model->with('line', 'style')->newQuery();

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

                    $q->orWhereHas('line', function ($lineQuery) use ($search) {
                        $lineQuery->where('line_number', 'like', "%{$search}%");
                    });

                    $q->orWhereHas('style', function ($lineQuery) use ($search) {
                        $lineQuery->where('style_number', 'like', "%{$search}%");
                    });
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

     public function find($id)
    {
        // $query = $this->model->with('line','style')->newQuery();

        return $this->model->with('line','style')->findOrFail($id);

    }
    
}
?>