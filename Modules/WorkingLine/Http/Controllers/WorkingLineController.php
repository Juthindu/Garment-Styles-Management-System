<?php

namespace Modules\WorkingLine\Http\Controllers;

use Carbon\Carbon;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Modules\Style\Entities\Style;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Efficiency\Entities\Efficiency;
use Illuminate\Contracts\Support\Renderable;
use Modules\WorkingLine\Entities\WorkingLine;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\DailyWorkers\Entities\DailyWorkLine;
use Modules\Efficiency\Repositories\Interfaces\EfficiencyRepositoryInterface;
use Modules\WorkingLine\Repositories\Interfaces\WorkingLineRepositoryInterface;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkersRepositoryInterface;

class WorkingLineController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    protected $workingLineRepository;
    protected $efficiencyRepository;
    protected $dailyWorkerRepository;

    public function __construct(WorkingLineRepositoryInterface $workingLineRepository,
                                EfficiencyRepositoryInterface $efficiencyRepository,
                                DailyWorkersRepositoryInterface $dailyWorkerRepository)
    {
        $this->workingLineRepository = $workingLineRepository;
        $this->efficiencyRepository = $efficiencyRepository;
        $this->dailyWorkerRepository = $dailyWorkerRepository;

    }
    public function index()
    {
        return view('workingline::index');
    }

    public function workingLineManagement()
    {
        return Inertia::render('Modules/WorkingLine/WorkingLineManagement');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
     public function fetchTableData(Request $request)
    {      
        return response()->json($this->workingLineRepository->all($request));
    }

    public function allLine(){
         return response()->json($this->workingLineRepository->getAllData());
    }

    public function create()
    {
        return Inertia::render('Modules/WorkingLine/CreateWorkingLine');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    public function store(Request $request)
        {
            $validatedData = $request->validate([
                    'date' => 'required|date',
                    'line_id' => 'required',
                    'style_id' => 'required',
                    'today_quantity' => 'nullable',
                    'today_efficiency' => 'nullable',
                    'smv' => 'required|min:0',

                ]);
                
            try {
                    $workerExists = DailyWorkers::where('date', $validatedData['date'])
                    ->where('line_id', $validatedData['line_id'])
                    ->exists();

            if (!$workerExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Can not find data for this date. Please check the date and line. ',
                ], 422); 
            }
                
                $today = Carbon::parse($validatedData['date']);
                $yesterday = $today->copy()->subDay();
                $beforeYesterday = $today->copy()->subDays(2);

                $yesterdayRecode = WorkingLine::where('line_id', $validatedData['line_id'])
                ->where('date', $yesterday->toDateString())
                ->orderBy('date', 'desc') 
                ->first();

                if ($yesterdayRecode && $yesterdayRecode->style_id == $validatedData['style_id']) {
                    $allDayCount = $yesterdayRecode->date_count ;
                    $date_count = $allDayCount + 1;
                } else {
                    $date_count = 1;
                }


                $validatedData['date_count'] = $date_count;

                $style =  Style::findOrFail($validatedData['style_id']);  
                $newQuantity = $style->complete_quantity + $validatedData['today_quantity'];
                $style->complete_quantity = $newQuantity;
                $style->save();

                // Create daily working line
                $this->workingLineRepository->create($validatedData);

                return response()->json([
                    'success' => true,
                    'message' => 'Daily Style Created Successfully.',
                    'redirect' => route('workingLine.management'),
                ]);
            } catch (\Exception $e) {
                Log::error('Daily Style creation failed: ' . $e->getMessage());

                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong while creating the Working Line.',
                ], 500);
            }
        }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('workingline::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        try{
            $data = $this->workingLineRepository->find($id);
            return Inertia::render('Modules/WorkingLine/EditWorkingLine',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Working Line Find Failed: ' . $error->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    


public function update(Request $request)
{
        $validatedData = $request->validate([
            'id' => 'required|integer|exists:working_lines,id',
            'date' => 'required|date',
            'line_id' => 'required',
            'style_id' => 'required|integer',
            'today_quantity' => 'required|integer',
            'today_efficiency' => 'nullable|numeric|min:0',
            'smv' => 'nullable|min:0',
        ]);

    try {
        $workingLine = WorkingLine::findOrFail($validatedData['id']);

        DB::beginTransaction();
        if($workingLine->date != $validatedData['date']){
            $today = Carbon::parse($validatedData['date']);
            $yesterday = $today->copy()->subDay();
            $beforeYesterday = $today->copy()->subDays(2);

             $yesterdayRecode = WorkingLine::where('line_id', $validatedData['line_id'])
                ->where('date', $yesterday->toDateString()) 
                ->orderBy('date', 'desc') // latest date first
                ->first();

                 if ($yesterdayRecode && $yesterdayRecode->style_id == $validatedData['style_id']) {
                    $allDayCount = $yesterdayRecode->date_count ;
                    $date_count = $allDayCount + 1;
                } else {
                    $date_count = 1;
                }

                $validatedData['date_count'] = $date_count;
        }
        if($workingLine->today_quantity != $validatedData['today_quantity']){
            $style =  Style::findOrFail($validatedData['style_id']);  
            $newQuantity = ($style->complete_quantity - $workingLine->today_quantity ) + $validatedData['today_quantity'];
            $style->complete_quantity = $newQuantity;
            $style->save();
        }

        $this->workingLineRepository->update($workingLine->id, $validatedData);

        $dailyWorkers = DailyWorkers::where('line_id', $validatedData['line_id'])->where('date',$validatedData['date'])->get(); 
        $dailyWorkerLine = DailyWorkLine::where('line_id', $validatedData['line_id'])->where('date',$validatedData['date'])->get(); 

        $allWorkers = $dailyWorkers->merge($dailyWorkerLine);

        if ($dailyWorkers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the Working Line.'
            ], 422);
        }

        foreach ($allWorkers as $worker) {

        Efficiency::where('employee_id', $worker->employee_id)
                ->where('date', $validatedData['date'])
                ->delete();

            $amount = 0;
            $eff = $validatedData['today_efficiency'] ?? 0;
            $count = $validatedData['date_count'] ?? $workingLine->date_count; 

                if ($count == 1 && $eff >= 40) {
                    $amount = 110;
                } elseif ($count == 1 && $eff >= 35) {
                    $amount = 100;
                } elseif ($count == 2 && $eff >= 50) {
                    $amount = 130;
                } elseif ($count == 2 && $eff > 45) {
                    $amount = 120;
                } elseif ($count == 3 && $eff >= 60) {
                    $amount = 150;
                } elseif ($count == 3 && $eff >= 55) {
                    $amount = 140;
                } elseif ($count == 4 && $eff >= 70) {
                    $amount = 170;
                } elseif ($count == 4 && $eff >= 65) {
                    $amount = 160;
                } elseif ($count == 5 && $eff >= 70) {
                    $amount = 170;
                } elseif ($count == 5 && $eff >= 65) {
                    $amount = 160;
                } elseif ($count == 6 && $eff >= 75) {
                    $amount = 190;
                } elseif ($count == 6 && $eff >= 70) {
                    $amount = 180;
                } elseif ($count == 7 && $eff >= 80) {
                    $amount = 210;
                } elseif ($count == 7 && $eff >= 75) {
                    $amount = 200;
                } elseif (in_array($count, [8, 9]) && $eff >= 85) {
                    $amount = 230;
                } elseif (in_array($count, [8, 9]) && $eff >= 80) {
                    $amount = 220;
                } elseif (in_array($count, [10,11,12]) && $eff > 90) {
                    $amount = 250;
                } elseif (in_array($count, [10,11,12]) && $eff > 85) {
                    $amount = 240;
                } elseif (in_array($count, [13,14,15]) && $eff > 95) {
                    $amount = 270;
                } elseif (in_array($count, [13,14,15]) && $eff > 90) {
                    $amount = 260;
                } elseif (in_array($count, [16,17,18,19]) && $eff > 100) {
                    $amount = 290;
                } elseif (in_array($count, [16,17,18,19]) && $eff > 95) {
                    $amount = 280;
                } elseif (in_array($count, [20,21,22,23,24]) && $eff > 105) {
                    $amount = 310;
                } elseif (in_array($count, [20,21,22,23,24]) && $eff > 100) {
                    $amount = 300;
                }

                Efficiency::create([
                    'date' => $validatedData['date'],
                    'employee_id' => $worker->employee_id,
                    'etf_no' => $worker->employee->etf_no,
                    'line_id' => $validatedData['line_id'],
                    'style_id' => $validatedData['style_id'],
                    'day_efficiency' => $eff,
                    'amount' => $amount,
                ]);

            }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Daily Style and Efficiencies Successfully Updated.',
                    'redirect' => route('workingLine.management'),
                ]);

            } catch (\Exception $e) {
                Log::error('Daily Style update failed: ' . $e->getMessage());

                return response()->json([
                    'success' => false,
                    'error_message' => 'Daily Style and Efficiencies Update Fail',
                    'message' => 'Something went wrong while updating the Working Line.',
                ], 500);
            }
}

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request)
    {
        //
        try{
            $this->workingLineRepository->delete($request->id);
            return response()->json([
                'success' => true,
                'message' => 'Daily Style Delete Successfully'
            ]);
        }catch(\Exception $error)
        {
            Log::error('Working Line Delete Fail' .$error->getMessage());
        }
    }

    
}
