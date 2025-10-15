<?php

namespace Modules\DailyWorkers\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Efficiency\Entities\Efficiency;
use Illuminate\Contracts\Support\Renderable;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkersRepositoryInterface;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkLineRepositoryInterface;

class DailyWorkLineController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $dailyWorkersRepository;
    protected $dailyWorkLineRepository;

    public function __construct(DailyWorkersRepositoryInterface $dailyWorkersRepository,
                                DailyWorkLineRepositoryInterface $dailyWorkLineRepository)
    {
        $this->dailyWorkersRepository = $dailyWorkersRepository;
        $this->dailyWorkLineRepository = $dailyWorkLineRepository;
    }
    public function index()
    {
        return view('dailyworkers::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('dailyworkers::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    
    public function fetchTableData(Request $request)
    {
        return response()->json($this->dailyWorkLineRepository->all($request));
    }

    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('dailyworkers::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('dailyworkers::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request)
{
    
}


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
