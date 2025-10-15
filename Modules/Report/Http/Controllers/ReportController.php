<?php

namespace Modules\Report\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Modules\Cutting\Entities\CuttingLayering;
use Modules\Cutting\Entities\CuttingNumbering;
use Modules\DailyWorkers\Entities\DailyWorkLine;
use Modules\Efficiency\Entities\Efficiency;
use Modules\Efficiency\Repositories\Interfaces\EfficiencyRepositoryInterface;
use Modules\Line\Entities\Line;
use Modules\Packing\Entities\Packing;
use Modules\Style\Entities\Style;
use Modules\WorkingLine\Entities\WorkingLine;

class ReportController extends Controller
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
    public function reportManagement()
    {
        return Inertia::render('Modules/Report/ReportManagement');
    }

    public function show(Request $request)
    {
        $reportName = $request->input('report_name');

        if ($reportName === 'lines') {
            return $this->lines($request);
        } elseif ($reportName === 'styles') {
            return $this->styles($request);
        }elseif ($reportName === 'working_line') {
            return $this->workingLine($request);
        }elseif ($reportName === 'progress') {
            return $this->progress($request);
        }elseif ($reportName === 'efficiency') {
            return $this->efficiency($request);
        }elseif ($reportName === 'packing') {
            return $this->packing($request);
        }elseif ($reportName === 'cutting') {
            return $this->cutting($request);
        }elseif ($reportName === 'cutting_layering') {
            return $this->cuttingLayering($request);
        }
        
        return response()->json([
            'message' => 'Invalid report name'
        ], 400);
    }

    public function lines(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('line_number');

        $query = Line::query();

        if ($from && $to) {
        $query->whereBetween('created_at', [
            Carbon::parse($from)->startOfDay(),
            Carbon::parse($to)->endOfDay(),
        ]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        } elseif ($lineNumber) {
             $query->where('line_number', 'LIKE', "%{$lineNumber}%");
        }

        $lines = $query->get();

        return response()->json($lines);
    }

    public function styles(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $styleNumber = $request->input('style_number');

        $query = Style::query();

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        }
        if ($styleNumber) {
            $query->where('style_number', 'LIKE', "%{$styleNumber}%");
        }

        $styles = $query->get();

        return response()->json($styles);
    }

    public function workingLine(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $etfNo = $request->input('etf_no');

        $query = DailyWorkLine::query()->with('line','workers.employee','employee');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        if ($etfNo) {
            $query->whereHas('employee', function ($q) use ($etfNo) {
                $q->where('etf_no', 'LIKE', "%{$etfNo}%");
            });
        }

        $lines = $query->get();

        return response()->json($lines);
    }

    public function progress(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('line_number');
        $styleNumber = $request->input('style_number');

        $query = WorkingLine::query()->with('line','style');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        if ($lineNumber) {
            $query->whereHas('line', function ($q) use ($lineNumber) {
                $q->where('line_number', 'LIKE', "%{$lineNumber}%");
            });
        }
        if ($styleNumber) {
            $query->whereHas('style', function ($q) use ($styleNumber) {
                $q->where('style_number', 'LIKE', "%{$styleNumber}%");
            });
        }

        $lines = $query->get();

        return response()->json($lines);
    }

    public function efficiency(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('line_number');
        $styleNumber = $request->input('style_number');
        $etfNo = $request->input('etf_no');

        $query = Efficiency::query()->with('line', 'style');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        if ($etfNo) {
            $query->where('etf_no', 'LIKE', "%{$etfNo}%");
        }
        if ($lineNumber) {
            $query->whereHas('line', function ($q) use ($lineNumber) {
                $q->where('line_number', 'LIKE', "%{$lineNumber}%");
            });
        }
        if ($styleNumber) {
            $query->whereHas('style', function ($q) use ($styleNumber) {
                $q->where('style_number', 'LIKE', "%{$styleNumber}%");
            });
        }

        $lines = $query->get();
        $totalIncentive = $lines->SUM('amount');


        return response()->json(['lines'=> $lines, 'totalIncentive'=> $totalIncentive]);
    }
    public function packing(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Packing::query()->with('packingEmployees');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }

        $lines = $query->get();

        return response()->json($lines);
    }
    public function cutting(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = CuttingNumbering::query();

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }

        $lines = $query->get();

        return response()->json($lines);
    }
    public function cuttingLayering(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = CuttingLayering::query();

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }

        $lines = $query->get();

        return response()->json($lines);
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function export(Request $request)
    {
        $reportName = $request->input('report_name');
        if ($reportName === 'lines') {
            return $this->generateLine($request);
        } elseif ($reportName === 'styles') {
            return $this->generateStyle($request);
        } elseif ($reportName === 'working_line') {
            return $this->generateWorkingLine($request);
        }elseif ($reportName === 'progress') {
            return $this->generateProgress($request);
        }elseif ($reportName === 'efficiency') {
            return $this->generateEfficiency($request);
        }elseif ($reportName === 'packing') {
            return $this->generatePacking($request);
        }elseif ($reportName === 'cutting') {
            return $this->generateCutting($request);
        }elseif ($reportName === 'cutting_layering') {
            return $this->generateCuttingLayering($request);
        }
        return response()->json(['message' => 'Invalid report name'], 400);
    }

    public function generateLine(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('lineNumber');
        $query = Line::query();

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        }elseif ($lineNumber) {
             $query->where('line_number', 'LIKE', "%{$lineNumber}%");
        }

        $allData = $query->get()->map(function($item){
            return [
                'line_number' => $item->line_number,
                'number_of_machine' => $item->number_of_machine,
            ];
        });
        return view('Module/Report/line-report', compact('allData'));
    }

    public function generateStyle(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $styleNumber = $request->input('styleNumber');
        $query = Style::query();

        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        }
        if ($styleNumber) {
            $query->where('style_number', 'LIKE', "%{$styleNumber}%");
        }

        $allData = $query->get()->map(function($item){
            return [
                'style_number' => $item->style_number,
                'name' => $item->name,
                'customer' => $item->customer,
                'target_date' => $item->target_date,
                'total_quantity' => $item->total_quantity,
                'complete_quantity' => $item->complete_quantity,
            ];
        });
        return view('Module/Report/style-report', compact('allData'));
    }

    public function generateWorkingLine(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $etfNo = $request->input('etfNo');
        $query = DailyWorkLine::query()->with('line','workers.employee','employee');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        if ($etfNo) {
            $query->whereHas('employee', function ($q) use ($etfNo) {
                $q->where('etf_no', 'LIKE', "%{$etfNo}%");
            });
        }
        $allData = $query->get()->map(function ($item, $index) {
            return [
                'no'              => $index + 1,
                'line_number'     => optional($item->line)->line_number,
                'machines'        => optional($item->line)->number_of_machine,
                'date'            => $item->date,
                'employee_etf_no' => optional($item->employee)->etf_no,
                'workers'         => $item->workers->map(function ($w) {
                                        return optional($w->employee)->etf_no;
                                    })->implode(', '),
            ];
        });
        
        return view('Module/Report/work-line-report', compact('allData'));
    }

    public function generateProgress(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('lineNumber');
        $styleNumber = $request->input('styleNumber');
        $query = WorkingLine::query()->with('line','style');

        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        
        if ($lineNumber) {
            $query->whereHas('line', function ($q) use ($lineNumber) {
                $q->where('line_number', 'LIKE', "%{$lineNumber}%");
            });
        }
        if ($styleNumber) {
            $query->whereHas('style', function ($q) use ($styleNumber) {
                $q->where('style_number', 'LIKE', "%{$styleNumber}%");
            });
        }
        $allData = $query->get()->map(function ($item, $index) {
            return [
                'no'               => $index + 1,
                'date'             => $item->date,
                'line_number'      => optional($item->line)->line_number,
                'style_number'     => optional($item->style)->style_number,
                'today_quantity'   => $item->today_quantity,
                'today_efficiency' => $item->today_efficiency,
                'smv'              => $item->smv,
            ];
        });
        
        return view('Module/Report/progress-report', compact('allData'));
    }

    public function generateEfficiency(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $lineNumber = $request->input('lineNumber');
        $styleNumber = $request->input('styleNumber');
        $etfNo = $request->input('etfNo');
        $query = Efficiency::query()->with('line', 'style');
        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        if ($etfNo) {
            $query->where('etf_no', 'LIKE', "%{$etfNo}%");
        }
        if ($lineNumber) {
            $query->whereHas('line', function ($q) use ($lineNumber) {
                $q->where('line_number', 'LIKE', "%{$lineNumber}%");
            });
        }
        if ($styleNumber) {
            $query->whereHas('style', function ($q) use ($styleNumber) {
                $q->where('style_number', 'LIKE', "%{$styleNumber}%");
            });
        }
        $totalAmount = $query->sum('amount');
        $allData = $query->get()->map(function ($item, $index) {
           return [
                'no'             => $index + 1,
                'date'           => $item->date,
                'etf_no'         => optional($item->employee)->etf_no,
                'line_number'    => optional($item->line)->line_number,
                'style_number'   => optional($item->style)->style_number,
                'day_efficiency' => $item->day_efficiency,
                'amount'         => $item->amount,
            ];

        });
        return view('Module/Report/efficiency-report', compact('allData','totalAmount','from','to'));
    }

    public function generatePacking(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $query = Packing::query()->with('packingEmployees');
        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        $allData = $query->get()->map(function ($item, $index) {
           return [
                'no'               => $index + 1,
                'date'             => $item->date,
                'quantity'         => $item->quantity,
                'incentive'        => $item->incentive,
                'packing_employees'=> $item->packingEmployees->map(fn($emp) => ['id' => $emp->id, 'etf_no' => $emp->etf_no])->toArray(),
            ];

        });
        
        return view('Module/Report/packing-report', compact('allData'));
    }

    public function generateCutting(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $query = CuttingNumbering::query();
        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        $allData = $query->get()->map(function ($item, $index) {
           return [
                'no'             => $index + 1,
                'date'           => $item->date,
                'etf_no'         => $item->etf_no,
                'quantity'         => $item->quantity,
                'incentive'         => $item->incentive,
            ];

        });
        
        return view('Module/Report/cutting-report', compact('allData'));
    }

    public function generateCuttingLayering(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $query = CuttingLayering::query();
        if ($from && $to) {
            $query->whereBetween('date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]);
        } elseif ($from) {
            $query->where('date', '>=', $from);
        } elseif ($to) {
            $query->where('date', '<=', $to);
        }
        $allData = $query->get()->map(function ($item, $index) {
           return [
                'no'             => $index + 1,
                'date'           => $item->date,
                'etf_no'         => $item->etf_no,
                'quantity'         => $item->quantity,
                'type'         => $item->type,
                'incentive'         => $item->incentive,
            ];

        });
        
        return view('Module/Report/cutting-layering-report', compact('allData'));
    }
}
