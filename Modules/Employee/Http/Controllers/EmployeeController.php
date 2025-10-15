<?php

namespace Modules\Employee\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Employee\Entities\Employee;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Hash;
use Modules\Employee\Repositories\Interfaces\EmployeeRepositoryInterface;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function index()
    {
        return view('employee::index');
    }

    public function employeeManagement()
    {     
        return Inertia::render('Modules/Employee/employeeManagement');
    }

    public function newEmployeeManagement()
    {
        return Inertia::render('Modules/Employee/newEmployeeManagement');
    }

    public function fetchTableData(Request $request)
    {
        return response()->json($this->employeeRepository->all($request));
    }

    public function fetchNewEmployeeTableData(Request $request)
    {
        return response()->json($this->employeeRepository->newAll($request));
    }

    public function allEmployee(Request $request)
    {
        return response()->json($this->employeeRepository->employee($request));
    }

    public function getSupervisors()
    {
        $supervisors = Employee::where('position', 'Supervisor')->get(['id','etf_no', 'first_name', 'last_name']);
        return response()->json($supervisors);
    }

    public function getWorkers()
    {
        $machineWorkers = Employee::where('position', 'Machine Worker')->get(['id','etf_no', 'first_name', 'last_name','position','nic','phone_number']);
        return response()->json($machineWorkers);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // return view('employee::create');
        return Inertia::render('Modules/Employee/CreateEmployee');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    public function store(Request $request)
    {
        $rules = [
            'etf_no' => 'required|string|unique:employees,etf_no',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'position' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'nic' => 'nullable|string|unique:employees,nic',
            'birthday' => 'nullable|date',
            'status' => 'required|string'
        ];

        $rules['email'] = 'nullable|email|unique:employees,email';
        if ($request->position === 'Supervisor') {
            $rules['email'] = 'required|email|unique:users,email';
        }

        $validated = $request->validate($rules);

        try {
            $userId = null;
            if ($request->position == 'Supervisor'){
                $user = User::create([
                    'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make( $validated['nic'],),
                ]);
                $user->assignRole($validated['position']);
                $userId = $user->id;
            }
            $validated['user_id'] = $userId;
            $this->employeeRepository->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Employee Created Successfully.',
                'redirect' => route('employee.management'),
            ]);
        } catch (\Exception $e) {
            Log::error('Employee creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Please Check to ETF No / NIC No / Phone No',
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
        return view('employee::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {

        try{
            $data = $this->employeeRepository->find($id);
            return Inertia::render('Modules/Employee/EditEmployee',['data'=> $data]);
        }catch(\Exception $error){
            Log::error('Employee Category Find Failed: ' . $error->getMessage());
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
        $employee_id = $request->id;
        $employee = $this->employeeRepository->find($employee_id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found.'
            ], 404);
        }

        $rules = [
            'etf_no' => 'required|string|unique:employees,etf_no,' . $employee_id,
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'position' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'nic' => 'nullable|string|unique:employees,nic,' . $employee_id,
            'birthday' => 'nullable|date',
            'status' => 'required|string',
        ];

        $rules['email'] = 'nullable|email|unique:employees,email,' . $employee_id;
        if ($request->position === 'Supervisor') {
            $rules['email'] = 'required|email|unique:users,email,' . ($employee->user_id ?? 'NULL');
        }

        $validated = $request->validate($rules);

        try {
            $userId = $employee->user_id;

            if ($request->position === 'Supervisor') {
                if ($employee->user_id) {
                    $user = User::find($employee->user_id);
                    if ($user) {
                        $user->update([
                            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                            'email' => $validated['email'],
                            'password' => $validated['nic'],
                        ]);
                        $user->syncRoles([$validated['position']]);
                    }
                } else {
                    $user = User::create([
                        'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                        'email' => $validated['email'],
                        'password' => Hash::make($validated['nic']),
                    ]);
                    $user->assignRole($validated['position']);
                    $userId = $user->id;
                }
            } else {
                if ($employee->user_id) {
                    $user = User::find($employee->user_id);
                    if ($user) {
                        $user->delete();
                    }
                }
                $userId = null;
            }

            $validated['user_id'] = $userId;
            $this->employeeRepository->update($employee_id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Employee Successfully Updated.',
                'redirect' => route('employee.management')
            ]);
        } catch (\Exception $e) {
            Log::error('Employee update failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Please check ETF No / NIC No / Phone No',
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
         try{
            $this->employeeRepository->delete($request->id);
            return response()->json([
                'success' => true,
                'message' => 'Employee Successfully Deleted.',
                ]);
        }catch(\Exception $error){
            Log::error('Employee Delete Failed: ' . $error->getMessage());
        }
    }

    public function employeeReport()
    {
        try {
            $allData = [];
            $this->employeeRepository->allData()->chunk(100, function ($chunk) use (&$allData) {
                foreach ($chunk as $item) {
                    $allData[] = [
                        'etf_no'       => $item->etf_no,
                        'first_name'   => $item->first_name,
                        'last_name'    => $item->last_name,
                        'position'     => $item->position,
                        'phone_number' => $item->phone_number,
                        'address'      => $item->address,
                        'nic'          => $item->nic,
                        'birthday'     => $item->birthday,
                        'status'       => $item->status,
                    ];
                }
            });
            return view('Module/People/employee-report', compact('allData'));

        } catch (\Exception $error) {
            Log::error('employee report failed: ' . $error->getMessage());
            return back()->with('error', 'Export failed.');
        }
    }

    public function employeeReportNew()
    {
        try {
            $allData = Employee::where('status', 'Temporary')
                ->get()
                ->map(function ($item) {
                    return [
                        'etf_no'       => $item->etf_no,
                        'first_name'   => $item->first_name,
                        'last_name'    => $item->last_name,
                        'position'     => $item->position,
                        'phone_number' => $item->phone_number,
                        'address'      => $item->address,
                        'nic'          => $item->nic,
                        'birthday'     => $item->birthday,
                        'status'       => $item->status,
                    ];
                });
            return view('Module/People/employee-new-report', compact('allData'));

        } catch (\Exception $error) {
            Log::error('employee report failed: ' . $error->getMessage());
            return back()->with('error', 'Export failed.');
        }
    }

}
