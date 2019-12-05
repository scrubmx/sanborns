<?php

namespace Tests\Unit\Billing;

use App\Billing\Response;
use App\Models\Charge;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ResponseTest extends TestCase
{
    /**
     * The Illuminate application instance.
     *
     * @var \Illuminate\Contracts\Foundation\Application
     */
    protected $app;

    /**
     * @var \App\Billing\Response
     */
    protected $response;

    /**
     * {@inheritdoc}
     */
    protected function setUp() : void
    {
        parent::setUp();

        $this->response = $this->app->make(Response::class);
    }

    /** @test */
    public function it_has_a_constant_for_a_blank_character()
    {
        $this->assertSame('', Response::CHAR_BLANK);
    }

    /** @test */
    public function it_has_a_constant_for_a_space_character()
    {
        $this->assertSame(' ', Response::CHAR_SPACE);
    }

    /** @test */
    public function it_has_a_constant_for_a_end_of_line_character()
    {
        $this->assertSame(PHP_EOL, Response::CHAR_EOL);
    }

    /** @test */
    public function it_can_decode_a_single_line()
    {
        $encoded = "000001558996320191129008604120000000000086000000075000100000000722001\n";

        $charge = $this->response->decodeCharge($encoded);

        $this->assertSame(15589963, $charge->sanborns_id);
        $this->assertSame(2019, $charge->sale_date->year);
        $this->assertSame(11, $charge->sale_date->month);
        $this->assertSame(29, $charge->sale_date->day);
        $this->assertSame(7500, $charge->amount);
        $this->assertSame(4120, $charge->transaction_code);
        $this->assertSame(860, $charge->store);
        $this->assertSame(860, $charge->sku);
        $this->assertSame("722001", $charge->reference);
    }

    /** @test */
    public function it_can_decode_a_single_line_with_return_character_line_ending()
    {
        $encoded = "000001558996320191129008604120000000000086000000075000100000000722001\n\r";

        $charge = $this->response->decodeCharge($encoded);

        $this->assertSame(15589963, $charge->sanborns_id);
        $this->assertSame(2019, $charge->sale_date->year);
        $this->assertSame(11, $charge->sale_date->month);
        $this->assertSame(29, $charge->sale_date->day);
        $this->assertSame(7500, $charge->amount);
        $this->assertSame(4120, $charge->transaction_code);
        $this->assertSame(860, $charge->store);
        $this->assertSame(860, $charge->sku);
        $this->assertSame("722001", $charge->reference);
    }

    /** @test */
    public function it_can_decode_the_response_file_contents()
    {
        $fileContents =
            "HEADER20191129                                                       \n".
            "000001564989020191129008604120000000000086000000075000100000000734006\n".
            "000001573533520191129008604120000000000086000000075000100000000685003\n".
            "000001576202420191129008604120000000000086000000075000100000000697006\n".
            "000001579338320191129008604120000000000086000000075000100000000829009\n".
            "TRAILER201911290020770015577500                                      \n".
            "\n";

        $this->response->decode($fileContents)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(11, $charge->sale_date->month);
            $this->assertSame(29, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame('01', $charge->response_code);
        });
    }

    /** @test */
    public function it_can_decode_the_response_file_contents_with_return_character_line_endings()
    {
        $fileContents =
            "HEADER20191129                                                       \n\r".
            "000001564989020191129008604120000000000086000000075000100000000734006\n\r".
            "000001573533520191129008604120000000000086000000075000100000000685003\n\r".
            "000001576202420191129008604120000000000086000000075000100000000697006\n\r".
            "000001579338320191129008604120000000000086000000075000100000000829009\n\r".
            "TRAILER201911290020770015577500                                      \n\r".
            "\n\r";

        $this->response->decode($fileContents)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(11, $charge->sale_date->month);
            $this->assertSame(29, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame('01', $charge->response_code);
        });
    }

    /** @test */
    public function it_has_a_method_to_import_an_from_an_uploaded_file()
    {
        $fileContents =
            "HEADER20191120                                                       \n".
            "000011137433620191022008604120000000000086000000075000200000000275005\n".
            "000011139238720191022008604120000000000086000000075000200000000355006\n".
            "000011139475520191022008604120000000000086000000075000200000000844005\n".
            "000011139673520191022008604120000000000086000000075000200000000891005\n".
            "TRAILER201911200206450154837500                                      \n".
            "\n";

        $uploadedFile = $this->uploadedFile('encoded.txt', $fileContents);

        $this->response->import($uploadedFile)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(10, $charge->sale_date->month);
            $this->assertSame(22, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame('02', $charge->response_code);
        });
    }

    /**
     * Return an instance of a uploaded file.
     *
     * @param  string  $name
     * @param  string|null  $contents
     * @return \Illuminate\Http\UploadedFile
     */
    protected function uploadedFile(string $name, ?string $contents = null) : UploadedFile
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.ltrim($name, DIRECTORY_SEPARATOR);

        file_put_contents($path, $contents);

        register_shutdown_function(function() use ($path) {
            @unlink($path);
        });

        return new UploadedFile($path, $name, 'text/plain', UPLOAD_ERR_OK, $test = true);
    }
}
