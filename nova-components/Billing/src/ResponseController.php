<?php

namespace NovaComponents\Billing;

use App\Billing\Response;
use App\Models\Charge;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ResponseController extends Controller
{
    use ValidatesRequests;

    /**
     * @var \App\Billing\Response
     */
    private $response;

    /**
     * ResponseController constructor.
     *
     * @param  \App\Billing\Response  $response
     * @return void
     */
    public function __construct(Response $response)
    {
        $this->response = $response;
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
        $this->validate($request, [
            'response_txt' => 'required|file|mimes:txt',
            'filename_uploaded' => 'required|string|exists:charges,filename_uploaded',
        ]);

        $filename = $request->file('response_txt')->getClientOriginalName();

        DB::beginTransaction();

        try {
            $this->response->import($request->file('response_txt'))
                ->each(function (Charge $charge) use ($filename, $request) {
                    Charge::query()->where([
                        'sanborns_id' => $charge->sanborns_id,
                        'filename_uploaded' => $request->filename_uploaded,
                        'filename_response' => null,
                    ])->update([
                        'response_code' => $charge->response_code,
                        'filename_response' => $filename,
                        'status' => Arr::get($charge->response_codes, $charge->response_code, Charge::STATUS_PENDING),
                    ]);
                });
        } catch (QueryException $exception) {
            DB::rollBack();
        }

        DB::commit();

        return new JsonResponse;
    }
}
