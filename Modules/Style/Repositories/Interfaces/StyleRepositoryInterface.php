<?php
namespace Modules\Style\Repositories\Interfaces;
use Illuminate\Http\Request;

interface StyleRepositoryInterface{

    public function all(Request $request);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getAllData();
}
?>