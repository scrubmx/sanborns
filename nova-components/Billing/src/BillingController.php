<?php

namespace NovaComponents\Billing;

use App\Billing\Billing;
use App\Models\Charge;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;

class BillingController extends Controller
{
    use ValidatesRequests;

    /**
     * @var \App\Billing\Billing
     */
    private $billing;

    /**
     * BillingController constructor.
     *
     * @param  \App\Billing\Billing  $billing
     * @return void
     */
    public function __construct(Billing $billing)
    {
        $this->billing = $billing;
    }

    /**
     * Return a list of all charge without response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function files()
    {
        $files = Charge::query()
            ->whereNull('filename_response')
            ->whereNotNull('filename_uploaded')
            ->distinct()
            ->get('filename_uploaded')
            ->pluck('filename_uploaded')
            ->all();

        return new JsonResponse($files);
    }

    /**
     * Return an encoded txt file representation of the charges.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \NovaComponents\Billing\Download
     * @throws \Illuminate\Validation\ValidationException
     */
    public function encode(Request $request)
    {
        $this->validate($request, [
            'charges_date' => 'required|date',
            'charges_csv' => 'required|file|mimes:csv,txt',
            'charges_transaction' => 'required|numeric|in:4120,4130',
        ]);

        $charges = (new Csv)
            ->decode($request->charges_csv)
            ->map(function (array $row) use ($request) {
                 return [
                     'sanborns_id' => $row['sanborns_id'],
                     'amount' => $row['amount'],
                     'transaction_code' => $request->charges_transaction,
                     'sale_date' => Carbon::parse($request->charges_date)->format('Ymd'),
                 ];
             })
            ->mapInto(Charge::class)
            ->values();

        $encoded = $this->billing->encode($charges, $request->charges_date);
        $filename = $this->billing->filename($request->charges_date, $request->charges_transaction);

        return new Download($encoded, $filename);
    }

    /**
     * Decode and store all the charges in the txt file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function decode(Request $request)
    {
        $this->validate($request, ['charges_txt' => 'required|file|mimes:txt']);

        $filename = $request->file('charges_txt')->getClientOriginalName();

        $charges = $this->billing
            ->import($request->file('charges_txt'))
            ->transform(function (Charge $charge) use ($filename) {
                $charge->setAttribute('filename_uploaded', $filename)->save();
            });

        return new JsonResponse($charges);
    }
}
