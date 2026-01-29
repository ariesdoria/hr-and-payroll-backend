<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Employee;
use Validator;
use App\Http\Resources\Employee as EmployeeResource;

class EmployeeController extends BaseController
{
 /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $employees = Employee::where([
                        ['employees.id', '>', '0']
                    ])
                    ->join('locations', 'employees.work_location_id', '=', 'locations.id')
                    ->leftJoin('payment_methods', 'employees.payment_method_id', '=', 'payment_methods.id')
                    ->leftJoin('rates', 'employees.rate_id', '=', 'rates.id')
                    ->select('employees.*', 'employees.is_active as is_active', 'locations.location as location', 'payment_methods.payment_method as payment_method', 'rates.rate as rate', )
                    ->get();
    
        return $this->sendResponse(EmployeeResource::collection($employees), 'Employees retrieved successfully.');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * 
     */

    public function store(Request $request)
    {
        $input = $request->all();
   
        $validator = Validator::make($input, [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'full_address' => 'required',
            'job_title' => 'required',
            'date_hired' => 'required',
            'employment_type' => 'required',
            'work_location_id' => 'required',
            'payment_method_id' => 'nullable'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $employee = Employee::create($input);
   
        return $this->sendResponse(new EmployeeResource($employee), 'Employee created successfully.');
    } 

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $employee = Employee::where('employees.id', $id)
                    ->join('locations', 'employees.work_location_id', '=', 'locations.id')
                    ->leftJoin('payment_methods', 'employees.payment_method_id', '=', 'payment_methods.id')
                    ->leftJoin('rates', 'employees.rate_id', '=', 'rates.id')
                    ->select('employees.*', 'employees.is_active as is_active', 'locations.location as location', 'payment_methods.payment_method as payment_method', 'rates.rate as rate', )
                    ->first();

        if (is_null($employee)) {
            return $this->sendError('Employee not found.');
        }

        return $this->sendResponse(new EmployeeResource($employee), 'Employee retrieved successfully.');
    }

    public function list()
    {   

        $employees = Employee::where([
                        ['employees.is_active', '=', '1']
                    ])
                    ->join('locations', 'employees.work_location_id', '=', 'locations.id')
                    ->leftJoin('payment_methods', 'employees.payment_method_id', '=', 'payment_methods.id')
                    ->leftJoin('rates', 'employees.rate_id', '=', 'rates.id')
                    ->select('employees.*', 'employees.is_active as is_active', 'locations.location as location', 'payment_methods.payment_method as payment_method', 'rates.rate as rate', 'rates.pay_type as rate_type')
                    ->get();
  
        if (is_null($employees)) {
            return $this->sendError('No active employees.');
        }
   
        return $this->sendResponse(EmployeeResource::collection($employees), 'Employees retrieved successfully.');
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Employee $employee)
    {
        $input = $request->all();
   
        $employee->update($input);

        $employee->save();
   
        return $this->sendResponse(new EmployeeResource($employee), 'Employee updated successfully.');
    }
   
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
   
        return $this->sendResponse([], 'Employee deleted successfully.');
    }

}

?>