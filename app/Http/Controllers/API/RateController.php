<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Rate;
use Validator;
use App\Http\Resources\Rate as RateResource;
   
class RateController extends BaseController
{
 /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rate = Rate::all();
    
        return $this->sendResponse(RateResource::collection($rate), 'Rates retrieved successfully.');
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
            'employee_id' => 'required',
            'rate' => 'required',
            'pay_type' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $rate = Rate::create($input);
   
        return $this->sendResponse(new RateResource($rate), 'Rate saved successfully.');
    } 

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $rate = Rate::find($id);
  
        if (is_null($rate)) {
            return $this->sendError('Rate not found.');
        }
   
        return $this->sendResponse(new RateResource($rate), 'Rate retrieved successfully.');
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rate $rate)
    {
        $input = $request->all();
   
        $validator = Validator::make($input, [
            'employee_id' => 'required',
            'rate' => 'required',
            'pay_type' => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        
        $rate->employee_id = $input['employee_id'];
        $rate->rate = $input['rate'];
        $rate->pay_type = $input['pay_type'];

        $rate->save();
   
        return $this->sendResponse(new RateResource($rate), 'Rate updated successfully.');
    }
   
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rate $rate)
    {
        $rate->delete();
   
        return $this->sendResponse([], 'Rate deleted successfully.');
    }

}

?>