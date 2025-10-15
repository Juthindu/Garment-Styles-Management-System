<?php
namespace Modules\Cutting\Repositories\Interfaces;
use Illuminate\Http\Request;

interface CuttingNumberingRepositoryInterface{

    public function all(Request $request);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    // public function employee(Request $request);
    // public function allData();
    
}
?>