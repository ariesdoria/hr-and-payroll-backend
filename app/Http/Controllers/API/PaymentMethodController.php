<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\PaymentMethod;
use Validator;
use App\Http\Resources\PaymentMethod as PaymentMethodResource;
   
class PaymentMethodController extends BaseController
{
 /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $payment_method = PaymentMethod::all();
    
        return $this->sendResponse(PaymentMethodResource::collection($payment_method), 'Payment methods retrieved successfully.');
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
            'payment_method' => 'required',
            'payment_instance' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $payment_method = PaymentMethod::create($input);
   
        return $this->sendResponse(new PaymentMethodResource($payment_method), 'Payment method created successfully.');
    } 

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payment_method = PaymentMethod::find($id);
  
        if (is_null($payment_method)) {
            return $this->sendError('Payment method not found.');
        }
   
        return $this->sendResponse(new PaymentMethodResource($payment_method), 'Payment method retrieved successfully.');
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PaymentMethod $payment_method)
    {
        $input = $request->all();
   
        $validator = Validator::make($input, [
            'payment_method' => 'required',
            'payment_instance' => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $payment_method->payment_method = $input['payment_method'];
        $payment_method->payment_instance = $input['payment_instance'];

        $payment_method->save();
   
        return $this->sendResponse(new PaymentMethodResource($payment_method), 'Payment method updated successfully.');
    }
   
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PaymentMethod $payment_method)
    {
        $payment_method->delete();
   
        return $this->sendResponse([], 'Payment method deleted successfully.');
    }

}

?>