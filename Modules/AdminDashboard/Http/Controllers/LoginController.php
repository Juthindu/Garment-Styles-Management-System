<?php

namespace Modules\AdminDashboard\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Modules\Style\Entities\Style;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\Employee\Entities\Employee;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function login()
    {
        $styleCount = Style::count();
        $completeStyle = Style::whereColumn('complete_quantity', '>=', 'total_quantity')->count();
        $onGoingStyle = Style::whereColumn('complete_quantity', '<', 'total_quantity')->count();
        $employeeCount = Employee::count();
        return Inertia::render('Modules/AdminDashBoard/Dashboard',['styleCount' => $styleCount, 'completeStyle' => $completeStyle, 'employeeCount' => $employeeCount, 'onGoingStyle' => $onGoingStyle]);
    }

    public function index()
    {
        
    }

    public function create()
    {
       
    }

    public function store(Request $request)
    {
        //
    }

   
    public function show($id)
    {
        return view('admindashboard::show');
    }

   
    public function edit($id)
    {
        return view('admindashboard::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
