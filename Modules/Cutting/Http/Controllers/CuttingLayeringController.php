<?php

namespace Modules\Cutting\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\Cutting\Entities\CuttingLayering;
use Modules\Cutting\Repositories\Interfaces\CuttingLayeringRepositoryInterface;

class CuttingLayeringController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $cuttingLayeringRepository;

    public function __construct(CuttingLayeringRepositoryInterface $cuttingLayeringRepository)
    {
        $this->cuttingLayeringRepository = $cuttingLayeringRepository;
    }

    public function index()
    {
        return view('cutting::index');
    }

    public function cuttingLayeringManagement()
    {
        return Inertia::render('Modules/Cutting/CuttingLayering/CuttingLayeringManagement');
    }
    
     public function fetchTableData(Request $request)
    {
        return response()->json($this->cuttingLayeringRepository->all($request));
    }

    public function create()
    {
        return Inertia::render('Modules/Cutting/CuttingLayering/CreateCuttingLayering');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());
    try{
            $validated = $request->validate([
            'date' => 'required|date',
            'etf_no' => 'required|string',
            'quantity' => 'required|integer',
            'type' => 'required|string'
        ]);
    
        $incentive = 0;
        $q = $request->quantity;

        if($request->type === 'manual'){
            if($q > 0 && $q < 999 ){
                $incentive = 100;
            }elseif($q > 1000 && $q < 1249){
                $incentive = 125;
            }elseif($q > 1250 && $q < 1499){
                $incentive = 150;
            }elseif($q > 1500 && $q < 1749){
                $incentive = 175;
            }elseif($q > 1750 && $q < 1999){
                $incentive = 200;
            }elseif($q > 2500){
                $incentive = 250;
            }
        }

        if($request->type === 'machine'){
            if($q > 0 && $q < 2449 ){
                $incentive = 100;
            }elseif($q > 2500 && $q < 2749){
                $incentive = 125;
            }elseif($q > 2750 && $q < 2999){
                $incentive = 150;
            }elseif($q > 3000 && $q < 3249){
                $incentive = 175;
            }elseif($q > 3250 && $q < 3499){
                $incentive = 200;
            }elseif($q > 3500 && $q < 5000){
                $incentive = 250;
            }
        }
        
        $this->cuttingLayeringRepository->create([
            'date' => $request->date,
            'etf_no' => $request->etf_no,
            'quantity' => $request->quantity,
            'type' => $request->type,
            'incentive' => $incentive
        ]);

        return response()->json([
                'success' => true,
                'message' => 'Cutting Layering Create Successfully.',
                'redirect' => route('cutting.layering.management'),
            ]);
        } catch (\Exception $e) {
            Log::error('Cutting Layering creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Cutting Layering Fail',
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
        return view('cutting::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        try{
            $data = $this->cuttingLayeringRepository->find($id);
            return Inertia::render('Modules/Cutting/CuttingLayering/EditCuttingLayering',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Cutting Layering Find Failed: ' . $error->getMessage());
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
        $validated = $request->validate([
            'date' => 'required|date',
            'etf_no' => 'required|string',
            'quantity' => 'required|integer',
            'type' => 'required|string'
        ]);

        $incentive = 0;
        $q = $request->quantity;

        if ($request->type === 'manual') {
            if ($q > 0 && $q < 999) {
                $incentive = 100;
            } elseif ($q > 1000 && $q < 1249) {
                $incentive = 125;
            } elseif ($q > 1250 && $q < 1499) {
                $incentive = 150;
            } elseif ($q > 1500 && $q < 1749) {
                $incentive = 175;
            } elseif ($q > 1750 && $q < 1999) {
                $incentive = 200;
            } elseif ($q > 2500) {
                $incentive = 250;
            }
        }

        if ($request->type === 'machine') {
            if ($q > 0 && $q < 2449) {
                $incentive = 100;
            } elseif ($q > 2500 && $q < 2749) {
                $incentive = 125;
            } elseif ($q > 2750 && $q < 2999) {
                $incentive = 150;
            } elseif ($q > 3000 && $q < 3249) {
                $incentive = 175;
            } elseif ($q > 3250 && $q < 3499) {
                $incentive = 200;
            } elseif ($q > 3500 && $q < 5000) {
                $incentive = 250;
            }
        }

        $id = $request->id;
        // Update using repository
        $this->cuttingLayeringRepository->update($id, [
            'date' => $request->date,
            'etf_no' => $request->etf_no,
            'quantity' => $request->quantity,
            'type' => $request->type,
            'incentive' => $incentive
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cutting Layering Updated Successfully.',
            'redirect' => route('cutting.layering.management'),
        ]);
    } catch (\Exception $e) {
        Log::error('Cutting Layering update failed: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Cutting Layering Update Failed',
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
            $cuttingLayering = CuttingLayering::findOrFail($id);
            $cuttingLayering->delete();
                
            return response()->json([
                'success' => true,
                'message' => 'Cutting Layering record deleted successfully.',
                'redirect' => route('cutting.layering.management') 
            ]);
        } catch (\Exception $e) {
            Log::error('Cutting Layering delete failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Cutting Layering record. Reason: ' . $e->getMessage(),
            ], 500);
        }
    }
}
