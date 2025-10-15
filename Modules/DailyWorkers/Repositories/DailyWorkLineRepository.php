<?php
namespace Modules\DailyWorkers\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\DailyWorkers\Entities\DailyWorkLine;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkLineRepositoryInterface;

class DailyWorkLineRepository implements DailyWorkLineRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(DailyWorkLine $dailyWorkLine)
    {
        $this->model = $dailyWorkLine;
    }

    public function all($request)
    {
        $query = $this->model->with('workers','line','employee')->newQuery();

        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('search');
            $sortColumn = $request->input('sort_column', 'id');
            $sortDirection = $request->input('sort_direction', 'asc');

        if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('date', 'like', "%{$search}%")
                        ->orWhereHas('line', function ($lineQuery) use ($search) {
                            $lineQuery->where('line_number', 'like', "%{$search}%");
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
}
?>