<?php

namespace Modules\Style\Http\Controllers;

use Carbon\Carbon;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Modules\DailyWorkers\Entities\DailyWorkLine;
use Modules\Style\Entities\Style;
use Modules\Style\Repositories\Interfaces\StyleRepositoryInterface;

class StyleController extends Controller
{
  
    protected $styleRepository;

    public function __construct(StyleRepositoryInterface $styleRepository)
    {
        $this->styleRepository = $styleRepository;
    }

    public function index()
    {
        $styles = Style::withSum('workingLines as complete_quantity', 'today_quantity')->get();
        return response()->json($styles);
    }

    public function styleManagement()
    {
        return Inertia::render('Modules/Style/StyleManagement');
    }

     public function fetchTableData(Request $request)
    {
        return response()->json($this->styleRepository->all($request));
    }

    public function create()
    {
        return Inertia::render('Modules/Style/CreateStyle');
    }

    public function getAllData(){
         return response()->json($this->styleRepository->getAllData());
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'style_number' => 'required|string|unique:styles,style_number',
            'name' => 'required|string',
            'customer' => 'required|string',
            'target_date' => '',
            'start_date' => 'required|date',
            'total_quantity' => 'required|integer',
            'description' => '',
            'status' => 'required|string',
             
        ]);

         try{
            $this->styleRepository->create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Style Created Successfully.',
                'redirect' => route('style.management'),
            ]);
        }catch (\Exception $e){
            Log::error('Style creation failed: ' . $e->getMessage());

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
        return view('style::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        try{
            $data = $this->styleRepository->find($id);
            return Inertia::render('Modules/Style/EditStyle',['data' => $data]);
        }catch(\Exception $error)
        {
            Log::error('Style Find Fail' .$error->getMessage());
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

        $style_id = $request->id;
        $validated = $request->validate([
            'id' => 'required|exists:styles,id',
            'style_number' => 'required|string|unique:styles,style_number,' . $style_id,
            'name' => 'required|string',
            'customer' => 'required|string',
            'target_date' => '',
            'start_date' => 'required|date',
            'total_quantity' => 'required|integer',
            'description' => '',
            'status' => 'required|string',
             
        ]);
        try{
            $this->styleRepository->update($style_id , $request->only(['style_number','name','customer','target_date','start_date','total_quantity','description','status']));
            return response()->json([
                'success' => true,
                'message' => 'Style Update Successfully',
                'redirect' => route('style.management')
            ]);
        }catch(\Exception $error)
        {
            Log::error('Fail Find Update Style'. $error->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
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
            $this->styleRepository->delete($request->id);
            return response()->json([
                'success' => true,
                'message' => 'Style Delete Successfully'
            ]);
        }catch(\Exception $error)
        {
            Log::error('Style Delete Fail' .$error->getMessage());
            return response()->json([
                'success' => false,
                'error_message' => 'Style Delete Fail'
            ],500);
        }

    }
    public function fetchStyle($id){
        $data = Style::select('smv')->where('id', $id)->get();
        return response()->json($data);
    }

    public function search(Request $request)
    {
        $date = $request->input('date');

        $query = DailyWorkLine::query()->with('line');

        if ($date) {
            $query->whereDate('date', Carbon::parse($date));
        }

        $lines = $query->get();

        return response()->json($lines);
    }

}
