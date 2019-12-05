<?php

namespace NovaComponents\Billing;

use Illuminate\Http\Response;

class Download extends Response
{
    /**
     * @param  string  $content
     * @param  string  $filename
     * @param  array  $headers
     * @throws \InvalidArgumentException
     */
    public function __construct($content, $filename, $headers = [])
    {
        parent::__construct($content, Response::HTTP_OK, array_merge([
            'Pragma' => 'public',
            'Content-Transfer-Encoding' => 'binary',
            'Content-Type' => 'text/plain',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Content-Disposition' => "attachment; filename={$filename}",
        ], $headers));
    }
}
