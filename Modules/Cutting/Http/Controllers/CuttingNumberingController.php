<?php

namespace Modules\Cutting\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Packing\Entities\Packing;
use Illuminate\Contracts\Support\Renderable;
use Modules\Cutting\Entities\CuttingNumbering;
use Modules\Cutting\Repositories\Interfaces\CuttingNumberingRepositoryInterface;

class CuttingNumberingController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $cuttingNumberingRepository;

    public function __construct(CuttingNumberingRepositoryInterface $cuttingNumberingRepository)
    {
        $this->cuttingNumberingRepository = $cuttingNumberingRepository;
    }
    public function index()
    {
        return view('cutting::index');
    }

    public function cuttingNumberingManagement()
    {
        return Inertia::render('Modules/Cutting/CuttingNumbering/CuttingNumberingManagement');
    }

     public function fetchTableData(Request $request)
    {
        return response()->json($this->cuttingNumberingRepository->all($request));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return Inertia::render('Modules/Cutting/CuttingNumbering/CreateCuttingNumbering');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
        try{
            $validated = $request->validate([
            'date' => 'required|date',
            'etf_no' => 'required|string',
            'quantity' => 'required|integer'
        ]);
        $incentive = 0;
        $q = $request->quantity;

    if( $q <= 26099){
            $incentive = 0;
        }else if( $q >= 26100 && $q <= 29699){
            $incentive = 190;
        }else if( $q >= 29700 && $q <= 33299){
            $incentive = 230;
        }else if( $q >= 33300 && $q <= 35999){
            $incentive = 270;
        }else if( $q >= 36000){
            $incentive = 300;
        }
    
        $this->cuttingNumberingRepository->create([
            'date' => $request->date,
            'etf_no' => $request->etf_no,
            'quantity' => $request->quantity,
            'incentive' => $incentive
        ]);

        return response()->json([
                'success' => true,
                'message' => 'Cutting Numbering Create Successfully.',
                'redirect' => route('cutting.numbering.management'),
            ]);
        } catch (\Exception $e) {
            Log::error('Cutting Numbering creation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Cutting Numbering Fail',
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
            $data = $this->cuttingNumberingRepository->find($id);
            return Inertia::render('Modules/Cutting/CuttingNumbering/EditCuttingNumbering',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Cutting Numbering Find Failed: ' . $error->getMessage());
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
    $validated = $request->validate([
        'date' => 'required|date',
        'etf_no' => 'required|string',
        'quantity' => 'required|integer'
    ]);

    $incentive = 0;
    $q = $request->quantity;

    if ($q <= 26099) {
        $incentive = 0;
    } else if ($q >= 26100 && $q <= 29699) {
        $incentive = 190;
    } else if ($q >= 29700 && $q <= 33299) {
        $incentive = 230;
    } else if ($q >= 33300 && $q <= 35999) {
        $incentive = 270;
    } else if ($q >= 36000) {
        $incentive = 300;
    }

        $id = $request->id;

    try {
        $this->cuttingNumberingRepository->update($id, [
            'date' => $request->date,
            'etf_no' => $request->etf_no,
            'quantity' => $request->quantity,
            'incentive' => $incentive
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cutting Numbering Updated Successfully.',
            'redirect' => route('cutting.numbering.management'),
        ]);
    } catch (\Exception $e) {
        Log::error('Cutting Numbering update failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Cutting Numbering Update Fail',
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
            $cuttingNumbering = CuttingNumbering::findOrFail($id);
            $cuttingNumbering->delete();
                
            return response()->json([
                'success' => true,
                'message' => 'Cutting Numbering record deleted successfully.',
                'redirect' => route('cutting.numbering.management') 
            ]);
        } catch (\Exception $e) {
            Log::error('Cutting Numbering delete failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Cutting Numbering record. Reason: ' . $e->getMessage(),
            ], 500);
        }
    
}
}
