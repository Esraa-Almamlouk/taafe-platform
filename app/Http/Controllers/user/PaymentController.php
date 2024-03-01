<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Fundraiser;
use Plutu\Services\PlutuSadad;
use Plutu\Services\PlutuAdfali;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Fundraiser $fundraiser){
        return view('user.payments.index', ['fundraiser' => $fundraiser->id]);//view all the available payment methods
    }

    public function viewSadad(Fundraiser $fundraiser){
        return view('user.payments.init.sadad', compact('fundraiser'));
        
    }

    public function viewAdfali(Fundraiser $fundraiser){
        return view('user.payments.init.adfali', compact('fundraiser'));
    }

    public function initPayment(Request $request)
    {
        $user_id = Auth::user()->id;
        $fundraiser_id = $request->input('fundraiser_id');
        $payment_method = $request->input('payment_method');

        if ($payment_method == 'sadad')
            {
                //SADAD payment initialization
                $mobileNumber = $request->input('mobile_number'); // Mobile number should start with 09
                $birthYear = $request->input('birth_year'); // Birth year
                $amount = $request->input('amount'); // amount in float format
                
                try {
                    $api = new PlutuSadad;
                    $api->setCredentials('984adf4c-44e1-418f-829b', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiOWVlNDA1NGNlMDZiMTg1ZTM2ZDgxZjQzZmMwOGFmOWEwMDE0OWIzZDVhYWFhZDkwMTE3NWM2OWYxYWY1YzhmZTI1OWEzNGY1OTgzODA5YzgiLCJpYXQiOjE3MDc1OTcyMDUuNzM0MjgsIm5iZiI6MTcwNzU5NzIwNS43MzQyODcsImV4cCI6MjAyMzIxNjQwNS43MjMxMDQsInN1YiI6IjgxNSIsInNjb3BlcyI6WyJzYW5kYm94Il19.HUPz_XdY7kyJ7t6dEfLpYIix7lY9Xq_Q_xf0llj5PxcdJeE3jVp03POWNgOMeWSNvUYPr0PvE4AozS8MfXmipW6ZuM0daTfSn8i20JLpWe2qA4Odf8A34Nhq4_WaWQjYKUxOQEQag7D8bPWauryq3jdaw9f-po1-iE-moyiLVAIeh7YWxNkNhOQpHG7zlOuelSivlhcfazq6KIscOGM9BCiSBKqhPtapjvQsu9x-vIDSCdgFTpGwySgkJ11-KKdkXu0rHzGk5jU4LtKuSYJFALrxwBASBbaBB7gtna9Z9pyEWMcSkFqYspKKdYz2gl2tdJckG8pmWUSv5vrTx0jW60FZSQ3tO-gky3k18rR00Ym7bTyhpFCeRvhlW3PxOxTAJTTUKWeOJ1LCxOl1R5SBqb4IonEFqnLVOi69XTduLuai6hnNp4aGwae1cbgpbyWwNeCMRsuYJvPvS0RrnxRYNLRDmnM3yAs1X0lrFbFYxhxazLRbmN-JylH6z8Tkyqmwr5jHymeAWZyT73o6BzRL_NAFqT-u6cDogir1SKnPnxvfIAAmgrjFDHanpZPcdXP22OkJd-JwimHfbDLd8ofk2C3POmgF8HV85GkfsXQ1caSa-9Dq35TUlzPWB5rfgeJO0S4C4C4PErLluBnCLH2LR2VM_yc-BXFDHtjUh31aTKI'); 
                    $apiResponse = $api->verify($mobileNumber, $birthYear, $amount);
                
                    if ($apiResponse->getOriginalResponse()->isSuccessful()) {
                        // Process ID should be sent in the confirmation step
                        $processId = $apiResponse->getProcessId();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();

                        return redirect()->route('payments.confirm.sadad', compact('user_id', 'fundraiser_id', 'processId', 'amount', 'statusCode'));

                    } elseif ($apiResponse->getOriginalResponse()->hasError()) {
                        // Possible errors from Plutu API
                        $errorCode = $apiResponse->getOriginalResponse()->getErrorCode();
                        $errorMessage = $apiResponse->getOriginalResponse()->getErrorMessage();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();
                        $responseData = $apiResponse->getOriginalResponse()->getBody();
                        dd($responseData);
                    }
                } catch (\Exception $e) {
                    $exception = $e->getMessage();
                }
            }
            elseif($payment_method == 'adfali')
            {
                //ADFALI payment initialization
                $mobileNumber = $request->input('mobile_number') ; // Mobile number should start with 09
                $amount = $request->input('amount'); // amount in float format
                try {
                    $api = new PlutuAdfali;
                    $api->setCredentials('984adf4c-44e1-418f-829b', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiOWVlNDA1NGNlMDZiMTg1ZTM2ZDgxZjQzZmMwOGFmOWEwMDE0OWIzZDVhYWFhZDkwMTE3NWM2OWYxYWY1YzhmZTI1OWEzNGY1OTgzODA5YzgiLCJpYXQiOjE3MDc1OTcyMDUuNzM0MjgsIm5iZiI6MTcwNzU5NzIwNS43MzQyODcsImV4cCI6MjAyMzIxNjQwNS43MjMxMDQsInN1YiI6IjgxNSIsInNjb3BlcyI6WyJzYW5kYm94Il19.HUPz_XdY7kyJ7t6dEfLpYIix7lY9Xq_Q_xf0llj5PxcdJeE3jVp03POWNgOMeWSNvUYPr0PvE4AozS8MfXmipW6ZuM0daTfSn8i20JLpWe2qA4Odf8A34Nhq4_WaWQjYKUxOQEQag7D8bPWauryq3jdaw9f-po1-iE-moyiLVAIeh7YWxNkNhOQpHG7zlOuelSivlhcfazq6KIscOGM9BCiSBKqhPtapjvQsu9x-vIDSCdgFTpGwySgkJ11-KKdkXu0rHzGk5jU4LtKuSYJFALrxwBASBbaBB7gtna9Z9pyEWMcSkFqYspKKdYz2gl2tdJckG8pmWUSv5vrTx0jW60FZSQ3tO-gky3k18rR00Ym7bTyhpFCeRvhlW3PxOxTAJTTUKWeOJ1LCxOl1R5SBqb4IonEFqnLVOi69XTduLuai6hnNp4aGwae1cbgpbyWwNeCMRsuYJvPvS0RrnxRYNLRDmnM3yAs1X0lrFbFYxhxazLRbmN-JylH6z8Tkyqmwr5jHymeAWZyT73o6BzRL_NAFqT-u6cDogir1SKnPnxvfIAAmgrjFDHanpZPcdXP22OkJd-JwimHfbDLd8ofk2C3POmgF8HV85GkfsXQ1caSa-9Dq35TUlzPWB5rfgeJO0S4C4C4PErLluBnCLH2LR2VM_yc-BXFDHtjUh31aTKI'); 
                    $apiResponse = $api->verify($mobileNumber, $amount);
                    if ($apiResponse->getOriginalResponse()->isSuccessful()) {
                        // Process ID should be sent in the confirmation step
                        $processId = $apiResponse->getProcessId();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();

                        return redirect()->route('payments.confirm.adfali', compact('user_id','fundraiser_id', 'processId', 'amount', 'statusCode'));

                    } elseif ($apiResponse->getOriginalResponse()->hasError()) {
                        // Possible errors from Plutu API
                        $errorCode = $apiResponse->getOriginalResponse()->getErrorCode();
                        $errorMessage = $apiResponse->getOriginalResponse()->getErrorMessage();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();
                        $responseData = $apiResponse->getOriginalResponse()->getBody();
                        dd($statusCode);
                    }
                } catch (\Exception $e) {
                    $exception = $e->getMessage();
                }
            }
    }
    public function confirmSadad(Request $request){
        $user_id = $request->query('user_id');
        $fundraiser_id = $request->query('fundraiser_id');
        $processId = $request->query('processId');
        $amount = $request->query('amount');
        $statusCode = $request->query('statusCode');

        return view('user.payments.confirm.sadad', compact('user_id', 'fundraiser_id', 'processId', 'amount', 'statusCode'));
    }
    public function confirmAdfali(Request $request){
        $user_id = $request->query('user_id');
        $fundraiser_id = $request->query('fundraiser_id');
        $processId = $request->query('processId');
        $amount = $request->query('amount');
        $statusCode = $request->query('statusCode');

        return view('user.payments.confirm.adfali', compact('user_id', 'fundraiser_id', 'processId', 'amount', 'statusCode'));
    }
    public function confirmPayment(Request $request)
    {
        $user_id = $request->input('user_id');
        $fundraiser_id = $request->input('fundraiser_id');
        $payment_method = $request->input('payment_method');

        if ($payment_method == 'sadad') 
            {
                //SADAD payment confirmation
                $processId = $request->input('processId'); // the Process ID that received in the verification step
                $code = $request->input('code'); // OTP
                $amount = $request->input('amount'); // amount in float format
                $invoiceNo = '123123';
                
                try {
                
                    $api = new PlutuSadad;
                    $api->setCredentials('984adf4c-44e1-418f-829b', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiOWVlNDA1NGNlMDZiMTg1ZTM2ZDgxZjQzZmMwOGFmOWEwMDE0OWIzZDVhYWFhZDkwMTE3NWM2OWYxYWY1YzhmZTI1OWEzNGY1OTgzODA5YzgiLCJpYXQiOjE3MDc1OTcyMDUuNzM0MjgsIm5iZiI6MTcwNzU5NzIwNS43MzQyODcsImV4cCI6MjAyMzIxNjQwNS43MjMxMDQsInN1YiI6IjgxNSIsInNjb3BlcyI6WyJzYW5kYm94Il19.HUPz_XdY7kyJ7t6dEfLpYIix7lY9Xq_Q_xf0llj5PxcdJeE3jVp03POWNgOMeWSNvUYPr0PvE4AozS8MfXmipW6ZuM0daTfSn8i20JLpWe2qA4Odf8A34Nhq4_WaWQjYKUxOQEQag7D8bPWauryq3jdaw9f-po1-iE-moyiLVAIeh7YWxNkNhOQpHG7zlOuelSivlhcfazq6KIscOGM9BCiSBKqhPtapjvQsu9x-vIDSCdgFTpGwySgkJ11-KKdkXu0rHzGk5jU4LtKuSYJFALrxwBASBbaBB7gtna9Z9pyEWMcSkFqYspKKdYz2gl2tdJckG8pmWUSv5vrTx0jW60FZSQ3tO-gky3k18rR00Ym7bTyhpFCeRvhlW3PxOxTAJTTUKWeOJ1LCxOl1R5SBqb4IonEFqnLVOi69XTduLuai6hnNp4aGwae1cbgpbyWwNeCMRsuYJvPvS0RrnxRYNLRDmnM3yAs1X0lrFbFYxhxazLRbmN-JylH6z8Tkyqmwr5jHymeAWZyT73o6BzRL_NAFqT-u6cDogir1SKnPnxvfIAAmgrjFDHanpZPcdXP22OkJd-JwimHfbDLd8ofk2C3POmgF8HV85GkfsXQ1caSa-9Dq35TUlzPWB5rfgeJO0S4C4C4PErLluBnCLH2LR2VM_yc-BXFDHtjUh31aTKI'); 
                    $apiResponse = $api->confirm($processId, $code, $amount, $invoiceNo);
                
                    if($apiResponse->getOriginalResponse()->isSuccessful()){
                
                        // The transaction has been completed
                        // Plutu Transaction ID
                        $transactionId = $apiResponse->getTransactionId();
                        // Response Data
                        $data = $apiResponse->getOriginalResponse()->getBody();

                        // create and save payment in the database 
                        $payment = Payment::create([
                            'user_id' => $user_id,
                            'fundraiser_id' => $fundraiser_id,
                            'transactionId' => $transactionId,
                            'payment_method' => 'Sadad',
                            'amount' => $amount,
                        ]);
                        echo "payment created successfully"; 
                    } elseif($apiResponse->getOriginalResponse()->hasError()) {
                        // Possible errors from Plutu API
                        $errorCode = $apiResponse->getOriginalResponse()->getErrorCode();
                        $errorMessage = $apiResponse->getOriginalResponse()->getErrorMessage();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();
                        $responseData = $apiResponse->getOriginalResponse()->getBody();
                        dd($responseData);
                    }
                } catch (\Exception $e) {
                    $exception = $e->getMessage();
                }
            }elseif($payment_method == 'adfali')
            {
                //ADFALI payment confirmation
                $processId = $request->input('processId'); // the Process ID that received in the verification step
                $code = $request->input('code'); // OTP
                $amount = $request->input('amount'); // amount in float format
                $invoiceNo = 'inv-12345'; // invoice number
                try {
                    $api = new PlutuAdfali;
                    $api->setCredentials('984adf4c-44e1-418f-829b', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiOWVlNDA1NGNlMDZiMTg1ZTM2ZDgxZjQzZmMwOGFmOWEwMDE0OWIzZDVhYWFhZDkwMTE3NWM2OWYxYWY1YzhmZTI1OWEzNGY1OTgzODA5YzgiLCJpYXQiOjE3MDc1OTcyMDUuNzM0MjgsIm5iZiI6MTcwNzU5NzIwNS43MzQyODcsImV4cCI6MjAyMzIxNjQwNS43MjMxMDQsInN1YiI6IjgxNSIsInNjb3BlcyI6WyJzYW5kYm94Il19.HUPz_XdY7kyJ7t6dEfLpYIix7lY9Xq_Q_xf0llj5PxcdJeE3jVp03POWNgOMeWSNvUYPr0PvE4AozS8MfXmipW6ZuM0daTfSn8i20JLpWe2qA4Odf8A34Nhq4_WaWQjYKUxOQEQag7D8bPWauryq3jdaw9f-po1-iE-moyiLVAIeh7YWxNkNhOQpHG7zlOuelSivlhcfazq6KIscOGM9BCiSBKqhPtapjvQsu9x-vIDSCdgFTpGwySgkJ11-KKdkXu0rHzGk5jU4LtKuSYJFALrxwBASBbaBB7gtna9Z9pyEWMcSkFqYspKKdYz2gl2tdJckG8pmWUSv5vrTx0jW60FZSQ3tO-gky3k18rR00Ym7bTyhpFCeRvhlW3PxOxTAJTTUKWeOJ1LCxOl1R5SBqb4IonEFqnLVOi69XTduLuai6hnNp4aGwae1cbgpbyWwNeCMRsuYJvPvS0RrnxRYNLRDmnM3yAs1X0lrFbFYxhxazLRbmN-JylH6z8Tkyqmwr5jHymeAWZyT73o6BzRL_NAFqT-u6cDogir1SKnPnxvfIAAmgrjFDHanpZPcdXP22OkJd-JwimHfbDLd8ofk2C3POmgF8HV85GkfsXQ1caSa-9Dq35TUlzPWB5rfgeJO0S4C4C4PErLluBnCLH2LR2VM_yc-BXFDHtjUh31aTKI'); 
                    $apiResponse = $api->confirm($processId, $code, $amount, $invoiceNo);

                    if($apiResponse->getOriginalResponse()->isSuccessful()){

                        // The transaction has been completed
                        // Plutu Transaction ID
                        $transactionId = $apiResponse->getTransactionId();
                        // Response Data
                        $data = $apiResponse->getOriginalResponse()->getBody();

                        $payment = [
                            'user_id' => $user_id,
                            'fundraiser_id' => $fundraiser_id,
                            'transactionId' => $transactionId,
                            'payment_method' => 'Adfali',
                            'amount' => $amount,
                        ];
                        return redirect()->route('payments.store', compact('payment'));
                        

                    } elseif($apiResponse->getOriginalResponse()->hasError()) {
                        // Possible errors from Plutu API
                        $errorCode = $apiResponse->getOriginalResponse()->getErrorCode();
                        $errorMessage = $apiResponse->getOriginalResponse()->getErrorMessage();
                        $statusCode = $apiResponse->getOriginalResponse()->getStatusCode();
                        $responseData = $apiResponse->getOriginalResponse()->getBody();
                        dd($responseData);
                    }
                } catch (\Exception $e) {
                    $exception = $e->getMessage();
                }
            }
    }

    public function store(Payment $payment){
        $payment = Payment::create($payment->toArray());
        return redirect()->route('fundraisers.show', $payment->fundraiser_id);
    }
}