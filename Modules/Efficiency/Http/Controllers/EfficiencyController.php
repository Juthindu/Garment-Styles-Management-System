<?php

namespace Modules\Efficiency\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\Efficiency\Repositories\Interfaces\EfficiencyRepositoryInterface;
use Modules\WorkingLine\Entities\WorkingLine;

class EfficiencyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $efficiencyRepository;

    public function __construct(EfficiencyRepositoryInterface $efficiencyRepository)
    {
        $this->efficiencyRepository = $efficiencyRepository;
    }

    public function efficiencyManagement()
    {
        return Inertia::render('Modules/Efficiency/EfficiencyManagement');
    }
    
    public function index()
    {
        return view('efficiency::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function fetchTableData(Request $request)
    {

        return response()->json($this->efficiencyRepository->all($request));
    }

    public function create()
    {
        // return view('efficiency::create');
        return Inertia::render('Modules/Efficiency/CreateEfficiency');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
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
        return view('efficiency::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
       
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request)
    {
        //
       
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request)
    {
        try{
            $this->efficiencyRepository->delete($request->id);
            return response()->json([
                'success' => true,
                'message' => 'Efficiency Delete Successfully'
            ]);
        }catch(\Exception $error)
        {
            Log::error('Efficiency Delete Fail'. $error->getMessage());
        }
    }

public function export()
{
    try {
        $data = [];

        $this->efficiencyRepository
            ->getAllData()
            ->chunk(100, function ($efficiencies) use (&$data) {
                foreach ($efficiencies as $efficiency) {
                    $data[] = [
                        'date'         => $efficiency->date,
                        'etf_no'       => $efficiency->etf_no,
                        'line_number'  => optional($efficiency->line)->line_number,
                        'style_number' => optional($efficiency->style)->style_number,
                        'amount'       => $efficiency->amount,
                        'employee'     => ($emp = $efficiency->employee) ? $emp->first_name . ' ' . $emp->last_name : null,

                    ];
                }
            });
        return view('Module/Efficiency/efficiency-export', compact('data'));

    } catch (\Exception $error) {
        Log::error('Efficiency export failed: ' . $error->getMessage());
        return back()->with('error', 'Failed to export efficiency.');
    }
}


}
