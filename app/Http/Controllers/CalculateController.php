<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalculateController extends Controller
{
    public function index(){
        Log::info('====inside index====');
        return view('field');
    }
    public function compute(Request $request){
        Log::info('====inside compute====');
       //dd($request);
        $firstNumber=$request->input('firstNum');
        $secondNumber=$request->input('secondNum');
        $sum=$this->addition($firstNumber, $secondNumber);
        Log::info('Sum = '.$sum);
        //dd($sum);
        $subtract=$this->subtract($firstNumber, $secondNumber);
        Log::info('Difference = '.$subtract);
        //dd($subtract);
        $product=$this->product($firstNumber, $secondNumber);
        Log::info('Multiply = '.$product);
        //dd($product);
        $quotient=$this->quotient($firstNumber, $secondNumber);
        Log::info('Divide = '.$quotient);
        //dd($quotient);
        Log::info('=====END=====');
        return view('calculateResult',compact('sum','subtract','product','quotient'));
//now we get request from UI to our backend
//Request Class has many info about UI
    }


    private function addition($firstNumber, $secondNumber){
        return $firstNumber + $secondNumber;
    }

    private function subtract($firstNumber, $secondNumber){
        return $firstNumber - $secondNumber;
    }
    private function product($firstNumber, $secondNumber){
        return $firstNumber * $secondNumber;
    }
    private function quotient($firstNumber, $secondNumber){
        return $firstNumber / $secondNumber;
    }
    


}
