<?php

namespace Modules\DailyWorkers\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\DailyWorkers\Entities\DailyWorkLine;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkersRepositoryInterface;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkLineRepositoryInterface;
use Modules\Employee\Entities\Employee;

class DailyWorkersController extends Controller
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

    public function dailyWorkersManagement()
    {
        return Inertia::render('Modules/DailyWorkers/dailyWorkersManagement');
    }

    public function index()
    {
        return view('dailyworkers::index');
    }

    public function all(Request $request){
        return response()->json($this->dailyWorkersRepository->getAll($request));
    }

     public function allLine(){
         return response()->json($this->dailyWorkersRepository->getAllData());
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return Inertia::render('Modules/DailyWorkers/CreateDailyWorkers');
    }

    public function fetchTableData(Request $request)
    {
        return response()->json($this->dailyWorkersRepository->all($request));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'line_id' => 'required|integer|exists:lines,id',
            'employee_id' => 'required|integer|exists:employees,id',
            'employee.*' => 'required|string|exists:employees,id',          
        ]);
       try {

            DB::beginTransaction();
            $workLine = $this->dailyWorkLineRepository->create([
                'date' => $request->date,
                'line_id' => $request->line_id,
                'employee_id' => $request->employee_id,
            ]);

            $seenEtfNos = [];

            foreach ($request->employees as $employee) {
                if (in_array($employee, $seenEtfNos)) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Duplicate worker found in the same request.',
                            ], 422);
                        }

                $seenEtfNos[] = $employee;

            $isExists = DailyWorkers::where('date', $request->date)
            ->where('line_id', $request->line_id)
            ->where('employee_id', $employee)
            ->exists();

            if ($isExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This worker has already been added for the selected date and line.',
                ], 422);
            }

            $this->dailyWorkersRepository->create([
                'date' => $request->date,
                'line_id' => $request->line_id,
                'employee_id' => $employee,
                'daily_work_line_id' => $workLine->id,
            ]);
            }

            DB::commit();
        return response()->json([
            'success' => true,
            'message' => 'Daily Workers Created Successfully.',
            'redirect' => route('dailyWorkers.management'),
        ]);

        } catch (\Exception $e) {
            Log::error('Daily Workers creation failed: ' . $e->getMessage());
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while creating the Daily Workers.',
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
         try{
            $machineWorkers = Employee::get();
            $data = DailyWorkers::where('daily_work_line_id', $id)->get();
            $dataLine = $this->dailyWorkLineRepository->find($id);
            return Inertia::render('Modules/DailyWorkers/ViewDailyWorkers',['data'=> $data, 'dataLine' => $dataLine, 'machineWorkers'=> $machineWorkers]);
        }catch(\Exception $error){
            Log::error('Daily Worker Category Find Failed: ' . $error->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {

        $machineWorkers = Employee::get();
        
        try{
            $data = DailyWorkers::where('daily_work_line_id', $id)->get();
            $dataLine = $this->dailyWorkLineRepository->find($id);
            return Inertia::render('Modules/DailyWorkers/EditDailyWorkers',['data'=> $data, 'dataLine' => $dataLine, 'machineWorkers'=> $machineWorkers]);
        }catch(\Exception $error){
            Log::error('Daily Worker Category Find Failed: ' . $error->getMessage());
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
        try {
            $request->validate([
                'date' => 'required|date',
                'line_id' => 'required|integer|exists:lines,id',
                'employee_id' => 'required|integer|exists:employees,id',
                'employees' => 'required|array',
                'employees.*' => 'required|integer|exists:employees,id',
            ]);

            DB::beginTransaction();

            $workLine = $this->dailyWorkLineRepository->update($request->id, [
                'date' => $request->date,
                'line_id' => $request->line_id,
                'employee_id' => $request->employee_id,
            ]);

            DailyWorkers::where('daily_work_line_id', $workLine->id)->delete();

            $seenEmployeeIds = [];

            foreach ($request->employees as $employeeId) {
                if (!empty($employeeId)) {
                    if (in_array($employeeId, $seenEmployeeIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Duplicate worker found in the same request.',
                        ], 422);
                    }

                    $seenEmployeeIds[] = $employeeId;

                    $isExists = DailyWorkers::where('date', $request->date)
                        ->where('line_id', $request->line_id)
                        ->where('employee_id', $employeeId)
                        ->where('daily_work_line_id', '!=', $workLine->id)
                        ->exists();

                    if ($isExists) {
                        return response()->json([
                            'success' => false,
                            'message' => 'This worker has already been added for the selected date and line.',
                        ], 422);
                    }

                    $this->dailyWorkersRepository->create([
                        'date' => $request->date,
                        'line_id' => $request->line_id,
                        'employee_id' => $employeeId,
                        'daily_work_line_id' => $workLine->id,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Daily Workers Updated Successfully.',
                'redirect' => route('dailyWorkers.management'),
            ]);

        } catch (\Exception $e) {
            Log::error('Daily Workers update failed: ' . $e->getMessage());
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error_message' => 'Something went wrong while updating the Daily Workers.',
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
    try {
        DB::beginTransaction();

        $workLineId = $request->id;

        $this->dailyWorkersRepository->deleteWhere(['daily_work_line_id' => $workLineId]);
        $this->dailyWorkLineRepository->delete($workLineId);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Daily workers and related work line deleted successfully.',
        ]);
    } catch (\Exception $error) {
        DB::rollBack();
        Log::error('Daily Worker Line Delete Error: ' . $error->getMessage());

        return response()->json([
            'success' => false,
            'error_message' => 'Failed to delete daily worker line data.',
        ], 500);
    }
}

    public function workerCount($line_id, $date){
       $worker_count = DailyWorkers::where(['line_id'=> $line_id, 'date'=>$date])->count();
       return response()->json($worker_count);

    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $results = Employee::where('etf_no', 'like', "%{$search}%")->get();
        return $results;
    }


}
