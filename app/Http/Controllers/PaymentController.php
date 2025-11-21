<?php

namespace App\Http\Controllers;

use App\Models\Mpesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $CallBackURL = "https://d027c5d91957.ngrok-free.app/Payment/callback";
        $AccountReference = "CompanyXLTD";
        $TransactionDesc = "Payment of X";
        $Remarks = "Payment of X";

        $stkPushSimulation = $mpesa->STKPushSimulation(
            $BusinessShortCode,
            $LipaNaMpesaPasskey,
            $TransactionType, 
            $Amount, 
            $PartyA, 
            $PartyB, 
            $phoneNumber,
            $CallBackURL, 
            $AccountReference, 
            $TransactionDesc, 
            $Remarks, 
            

        );
        return $stkPushSimulation;

    }

    public function initiatePayment(Request $request)
    {
        $amount = $request->input('amount');
        $phoneNumber = $request->input('phone');

        if(substr($phoneNumber, 0, 1) == '0'){
            $phoneNumber = '254'.substr($phoneNumber, 1);
        }

        $response = $this->stkPush($phoneNumber, $amount);
        $response_decoded = json_decode($response, true);
        $merchantRequestID = $response_decoded['MerchantRequestID'] ?? null;
        $checkoutRequestID = $response_decoded['CheckoutRequestID'] ?? null;
        $responseCode= $response_decoded['ResponseCode'] ?? null;
        $responseDesc= $response_decoded['ResponseDescription'] ?? null;

        if ($responseCode != "0") {
            return response()->json([
                'status' => 'error',
                'message' => 'STK Push initiation failed: ' . $responseDesc
            ], 500);
        }
        else{
            Mpesa::create([
                'user_id' =>'2',
                'MerchantRequestID' => $merchantRequestID,
                'CheckoutRequestID' => $checkoutRequestID,
                'ResultCode' => $responseCode,
                'ResultDesc' => $responseDesc,
                'phone_number' => $phoneNumber,
                'amount' => $amount,
                'status' => 'pending',
            ]);

            return back()->with('success', 'Payment initiated successfully. Please complete the payment on your phone.');
        }
    }

    public function handleCallback(Request $request)
    {
        $callbackData = $request->all();

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    }

    public function paymentStatus(Request $request)
    {
        $statusData = $request->all();

        return response()->json(['status' => 'received']);
    }
}
