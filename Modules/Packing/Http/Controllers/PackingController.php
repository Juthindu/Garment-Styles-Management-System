<?php

namespace Modules\Packing\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\error;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Validated;
use Modules\Packing\Entities\Packing;

use Illuminate\Contracts\Support\Renderable;
use Modules\Packing\Entities\PackingEmployee;
use Modules\Packing\Repositories\Interfaces\PackingRepositoryInterface;
use Modules\Packing\Repositories\Interfaces\PackingEmployeeRepositoryInterface;

class PackingController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $packingRepository;
    protected $packingEmployeeRepository;

    public function __construct(PackingRepositoryInterface $packingRepository, PackingEmployeeRepositoryInterface $packingEmployeeRepository )
    {
        $this->packingRepository = $packingRepository;
        $this->packingEmployeeRepository = $packingEmployeeRepository;
    }

    public function index()
    {
        return view('packing::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // return view('packing::create');
        return Inertia::render('Modules/Packing/CreatePacking');
    }

    public function packingManagement()
    {
        return Inertia::render('Modules/Packing/PackingManagement');
    }

     public function fetchTableData(Request $request)
    {

        return response()->json($this->packingRepository->all($request));
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        
        try{
        $request->validate([
            'date' => 'required|date',
            'quantity' => 'required|integer',
            'employees' => 'required|array',
            'employees.*' => 'required|string|exists:employees,etf_no'           
        ]);
        $incentive = 0;
        $q = $request->quantity;

        if( $q >= 8790 && $q <= 9309){
            $incentive = 100;
        }else if( $q >= 9310 && $q <= 9829){
            $incentive = 120;
        }else if( $q >= 9830 && $q <= 10349){
            $incentive = 145;
        }else if( $q >= 10350){
            $incentive = 200;
        }
          
            DB::beginTransaction();

            $packingId = $this->packingRepository->create([
                'date' => $request->date,
                'quantity' => $request->quantity,
                'incentive' => $incentive,                
            ]);
              
            $seenEtfNos = [];

            foreach($request->employees as $emp){
                if (in_array($emp, $seenEtfNos)) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Duplicate worker found in the same request.',
                            ], 422);
                        }

                $seenEtfNos[] = $emp;

                PackingEmployee::create([
                    'packing_id' => $packingId->id,
                    'etf_no' => $emp,
                ]);
            }
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Packing Created Successfully.',
                'redirect' => route('packing.management'),
            ]);
        
            }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(), 
            ], 500);
}

        // dd($request->all());
        
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        try{
            $data = $this->packingRepository->find($id);
            return Inertia::render('Modules/Packing/ViewPacking',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Packing Find Failed: ' . $error->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        // return view('packing::edit');
        try{
            $data = $this->packingRepository->find($id);
            return Inertia::render('Modules/Packing/EditPacking',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Packing Find Failed: ' . $error->getMessage());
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
        //
        // dd($request->all());
    try {
        $request->validate([
            'date' => 'required|date',
            'quantity' => 'required|integer',
            'employees' => 'required|array',
            'employees.*' => 'required|string|exists:employees,etf_no'
        ]);

        $q = $request->quantity;
        $incentive = 0;

        if ($q >= 8790 && $q <= 9309) {
            $incentive = 100;
        } else if ($q >= 9310 && $q <= 9829) {
            $incentive = 120;
        } else if ($q >= 9830 && $q <= 10349) {
            $incentive = 145;
        } else if ($q >= 10350) {
            $incentive = 200;
        }

        DB::beginTransaction();

        $id = $request->id;
        $packing = Packing::findOrFail($id);

        $packing->update([
            'date' => $request->date,
            'quantity' => $q,
            'incentive' => $incentive,
        ]);

        PackingEmployee::where('packing_id', $packing->id)->delete();

        $seenEtfNos = [];
        foreach ($request->employees as $emp) {
            if (in_array($emp, $seenEtfNos)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duplicate worker found in the same request.',
                ], 422);
            }

            $seenEtfNos[] = $emp;

            PackingEmployee::create([
                'packing_id' => $packing->id,
                'etf_no' => $emp,
            ]);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Packing Updated Successfully.',
            'redirect' => route('packing.management'),
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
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
            $id = $request->id;
            $packing = Packing::findOrFail($id);

            $packing->packingEmployees()->delete();

            $packing->delete();

            return response()->json([
                'success' => true,
                'message' => 'Packing deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete packing',
                'error' => $e->getMessage()
            ], 500);
        }

        }
}
