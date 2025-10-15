<?php
namespace Modules\DailyWorkers\Repositories\Interfaces;
use Illuminate\Http\Request;

interface DailyWorkersRepositoryInterface{

    public function all(Request $request);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getAll(Request $request);
    public function getAllData();

}
?>