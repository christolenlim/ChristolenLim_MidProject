<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|min:5|max:20',
        'age' => 'required|numeric|gt:20',
        'address' => 'required|min:10|max:40',
        'phone' => 'required|min:9|max:12|regex:/^08/',
    ]);

    $employee = new Employee;
    $employee->name = $request->name;
    $employee->age = $request->age;
    $employee->address = $request->address;
    $employee->phone = $request->phone;
    $employee->save();

    return redirect('/employees');
}

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:5|max:20',
            'age' => 'required|numeric|gt:20',
            'address' => 'required|min:10|max:40',
            'phone' => 'required|min:9|max:12|regex:/^08/',
        ]);

        Employee::findOrFail($id)->update($request->all());

        return redirect('/')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Employee::destroy($id);
        return redirect('/')->with('success','Data berhasil dihapus');
    }
}