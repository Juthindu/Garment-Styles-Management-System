<?php
namespace Modules\DailyWorkers\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkersRepositoryInterface;

class DailyWorkersRepository implements DailyWorkersRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(DailyWorkers $dailyWorkers)
    {
        $this->model = $dailyWorkers;
    }
    
    public function getAll($request){
         $query = $this->model->newQuery();

        if ($request) {
            $results = $query->get();
            return [
                'data' => $results,
            ];
        }
        return $query->get();
    }


    public function all($request)
    {
         $query = $this->model->with('line')->newQuery();
        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('page.search', '');
            $sortColumn = $request->input('page.sort_column', 'id');
            $sortDirection = $request->input('page.sort_direction', 'desc');

            if (!empty($search)) {
                $query->where('name', 'like', "%{$search}%");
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
    
    public function deleteWhere(array $conditions)
    {
        return $this->model->where($conditions)->delete();
    }

   
    
}
?>