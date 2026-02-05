<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Basics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BasicsController extends Controller{
    public function pageView(){
        $statusObj = new Basics();
        $currentStatus = $statusObj->getData();
        return view('/basics/modal-page-view',[
            'currentStatus' => $currentStatus
        ]);
    }
    
    public function updateStatus(Request $request){
        try{
            $status = $request->status;
            $updateStatusObj = new Basics();
            $updateData = $updateStatusObj->updateStatusAction($status);
            return response()->json([
            'success' => true,
            'message' => 'Status Updated Successfully'
            ]);
        }
        catch(Exception $ex){
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.'
            ],500);
        }
     
    }
}
