<?php

namespace Modules\Line\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Modules\Line\Entities\Line;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\Line\Repositories\Interfaces\LineRepositoryInterface;

class LineController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $lineRepository;

    public function __construct(LineRepositoryInterface $lineRepository)
    {
        $this->lineRepository = $lineRepository;
    }

    public function lineManagement()
    {
        return Inertia::render('Modules/Line/lineManagement');
    }

    public function index()
    {
        return view('line::index');
    }

    public function fetchTableData(Request $request)
    {
        return response()->json($this->lineRepository->all($request));
    }

    public function allLine(){
         return response()->json($this->lineRepository->getAllData());
    }
   
    public function create()
    {
        return Inertia::render('Modules/Line/CreateLine');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'line_number' => 'required|string|unique:lines,line_number',
            'number_of_machine' => 'required|integer'           
        ]);
         try{
            $this->lineRepository->create($request->only(['line_number','number_of_machine']));
            return response()->json([
                'success' => true,
                'message' => 'Line Created Successfully.',
                'redirect' => route('line.management'),
            ]);
        }catch (\Exception $error){
            Log::error('Line creation failed: ' . $error->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
            ],500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('line::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        try{
            $data = $this->lineRepository->find($id);
            return Inertia::render('Modules/Line/EditLine',['data' => $data]);
        }catch(\Exception $error){
            Log::error('Line Find Failed: ' . $error->getMessage());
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
        $line_id = $request->id;
        $validated = $request->validate([
                'id' => 'required|exists:lines,id',
                'line_number' => 'required|string|unique:lines,line_number,' . $line_id,
                'number_of_machine' => 'required|integer'
            ]);
        try{
            $this->lineRepository->update($line_id, $request->only('line_number','number_of_machine'));
            return response()->json([
                'success' => true,
                'message' => 'Line Successfully Update',
                'redirect' => route('line.management')
            ]);
        }catch(\Exception $error)
        {
            Log::error('Line creation failed: ' . $error->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',              
            ],500);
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
            $this->lineRepository->delete($request->id);
            return response()->json([
                'success' => true,
                'message' => 'Line Successfully Delete'
            ]);
        }catch(\Exception $error)
        {
            Log::error('Line Delete Fail' .$error->getMessage());
        }
    }

    
}
