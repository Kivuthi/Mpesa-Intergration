<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function stkPush($phoneNumber, $amount)  
    {
        $mpesa = new \Safaricom\Mpesa\Mpesa();

        $BusinessShortCode ="174379";
        $LipaNaMpesaPasskey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
        $Timestamp = date('YmdHis');

        $TransactionType = "CustomerPayBillOnline";
        $Amount = $amount;
        $PartyA = $phoneNumber;
        $PartyB = 174379;
        $PhoneNumber = $phoneNumber;
        $CallBackURL = "https://example.com/callback";
        $AccountReference = "CompanyXLTD";
        $TransactionDesc = "Payment of X";
        $Remarks = "Payment of X";

        $stkPushSimulation = $mpesa->STKPushSimulation(
            $Timestamp,
            $LipaNaMpesaPasskey,
            $BusinessShortCode, 
            $TransactionType, 
            $Amount, 
            $PartyA, 
            $PartyB, 
            $PhoneNumber, 
            $CallBackURL, 
            $AccountReference, 
            $TransactionDesc, 
            $Remarks

        );
        return $stkPushSimulation;

    }

    public function initiatePayment(Request $request)
    {
        $phoneNumber = $request->input('phoneNumber');
        $amount = $request->input('amount');

        $response = $this->stkPush($phoneNumber, $amount);

        return response()->json($response);
    }
}
