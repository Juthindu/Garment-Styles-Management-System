<?php
namespace Modules\Efficiency\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\Efficiency\Entities\Efficiency;
use Modules\Efficiency\Repositories\Interfaces\EfficiencyRepositoryInterface;
use Modules\WorkingLine\Entities\WorkingLine;
use Illuminate\Support\Facades\Schema;

class EfficiencyRepository implements EfficiencyRepositoryInterface{
    use ApiCrudTrait;

    protected $model;

    public function __construct(Efficiency $efficiency)
    {
        $this->model = $efficiency;
    }

        public function all($request)
    {
        $query = $this->model->with('line', 'style')->newQuery();

        if ($request) {
            $pageSize = $request->input('page.pagesize', 10);
            $search = $request->input('search');
            $styleNumber = $request->input('style_number');
            $etf = $request->input('etf');
            $date = $request->input('date');
            $sortColumn = $request->input('sort_column', 'id');
            $sortDirection = $request->input('sort_direction', 'asc');

            if (!empty($search)) {
                $columns = Schema::getColumnListing($this->model->getTable());

                $query->where(function ($q) use ($columns, $search) {
                    foreach ($columns as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                });
            }else {

            if (!empty($etf)) {
                $query->where('etf_no', 'like', "%{$etf}%");
            }

            if (!empty($styleNumber)) {
                $query->whereHas('style', function ($q) use ($styleNumber) {
                    $q->where('style_number', 'like', "%{$styleNumber}%");
                });
            }

            if (!empty($date)) {
                $query->whereDate('date', $date); 
            }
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

    public function getAllData(){
        return $this->model;
    }

}
?>