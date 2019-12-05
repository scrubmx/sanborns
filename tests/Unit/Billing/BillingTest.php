<?php

namespace Tests\Unit\Billing;

use App\Billing\Billing;
use App\Models\Charge;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Tests\TestCase;

class BillingTest extends TestCase
{
    /**
     * The Illuminate application instance.
     *
     * @var \Illuminate\Contracts\Foundation\Application
     */
    protected $app;

    /**
     * @var \App\Billing\Billing
     */
    protected $billing;

    /**
     * {@inheritdoc}
     */
    protected function setUp() : void
    {
        parent::setUp();

        $this->billing = $this->app->make(Billing::class);
    }

    /** @test */
    public function it_has_a_constant_for_a_blank_character()
    {
        $this->assertSame('', Billing::CHAR_BLANK);
    }

    /** @test */
    public function it_has_a_constant_for_a_space_character()
    {
        $this->assertSame(' ', Billing::CHAR_SPACE);
    }

    /** @test */
    public function it_has_a_constant_for_a_end_of_line_character()
    {
        $this->assertSame(PHP_EOL, Billing::CHAR_EOL);
    }

    /** @test */
    public function it_can_generate_the_filename()
    {
        $filename = $this->billing->filename('2019-12-04');

        $this->assertEquals('CGOWS_20191204.txt', $filename);
    }

    /** @test */
    public function it_can_generate_the_filename_from_mexican_date_format()
    {
        $filename = $this->billing->filename('21/11/2018');
        $this->assertEquals('CGOWS_20181121.txt', $filename);

        $filename = $this->billing->filename('27/02/2020');
        $this->assertEquals('CGOWS_20200227.txt', $filename);
    }

    /** @test */
    public function it_can_generate_the_filename_using_the_current_date_when_none_is_provided()
    {
        $date = now()->format('Ymd');

        $filename = $this->billing->filename(null);

        $this->assertEquals("CGOWS_{$date}.txt", $filename);
    }

    /** @test */
    public function it_can_decode_a_single_charge()
    {
        $encoded = "000001549005520191120008604120000000000086000000075000000000000933387\n";

        $charge = $this->billing->decodeCharge($encoded);

        $this->assertSame(15490055, $charge->sanborns_id);
        $this->assertSame(2019, $charge->sale_date->year);
        $this->assertSame(11, $charge->sale_date->month);
        $this->assertSame(20, $charge->sale_date->day);
        $this->assertSame(7500, $charge->amount);
        $this->assertSame(4120, $charge->transaction_code);
        $this->assertSame(860, $charge->store);
        $this->assertSame(860, $charge->sku);
        $this->assertSame("933387", $charge->reference);
    }

    /** @test */
    public function it_can_decode_a_single_charge_with_return_character_line_ending()
    {
        $encoded = "000001549005520191120008604120000000000086000000075000000000000933387\n\r";

        $charge = $this->billing->decodeCharge($encoded);

        $this->assertSame(15490055, $charge->sanborns_id);
        $this->assertSame(2019, $charge->sale_date->year);
        $this->assertSame(11, $charge->sale_date->month);
        $this->assertSame(20, $charge->sale_date->day);
        $this->assertSame(7500, $charge->amount);
        $this->assertSame(4120, $charge->transaction_code);
        $this->assertSame(860, $charge->store);
        $this->assertSame(860, $charge->sku);
        $this->assertSame("933387", $charge->reference);
    }

    /** @test */
    public function it_can_decode_the_billing_file_contents()
    {
        $fileContents =
            "HEADER20191120                                                       \n".
            "000001549005520191120008604120000000000086000000075000000000000933387\n".
            "000010499343120191120008604120000000000086000000075000000000000590107\n".
            "000010958300520191120008604120000000000086000000075000000000000088850\n".
            "000001651591820191120008604120000000000086000000075000000000000772838\n".
            "TRAILER201911200206450154837500                                      \n".
            "\n";

        $this->billing->decode($fileContents)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(11, $charge->sale_date->month);
            $this->assertSame(20, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
        });
    }

    /** @test */
    public function it_can_decode_the_billing_file_contents_with_return_character_line_endings()
    {
        $fileContents =
            "HEADER20191120                                                       \n\r".
            "000001549005520191120008604120000000000086000000075000000000000933387\n\r".
            "000010499343120191120008604120000000000086000000075000000000000590107\n\r".
            "000010958300520191120008604120000000000086000000075000000000000088850\n\r".
            "000001651591820191120008604120000000000086000000075000000000000772838\n\r".
            "TRAILER201911200206450154837500                                      \n\r".
            "\n\r";

        $this->billing->decode($fileContents)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(11, $charge->sale_date->month);
            $this->assertSame(20, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
        });
    }

    /** @test */
    public function it_can_encode_a_single_charge()
    {
        $charge = new Charge([
            'sanborns_id' => 101851798,
            'sale_date' => '2019-10-17',
            'amount' => 7500,
            'transaction_code' => 4120,
            'reference' => '509537',
        ]);

        $encoded = $this->billing->encodeCharge($charge);

        $this->assertSame($encoded, "000010185179820191017008604120000000000086000000075000000000000509537");
    }

    /** @test */
    public function it_can_encode_a_collection_of_charges()
    {
        $charges = new Collection([
            new Charge([
                'sanborns_id' => 101851798,
                'sale_date' => '2019-10-17',
                'amount' => 7500,
                'transaction_code' => 4120,
                'reference' => '509537',
            ]),
            new Charge([
                'sanborns_id' => 301456784,
                'sale_date' => '2019-10-17',
                'amount' => 7500,
                'transaction_code' => 4120,
                'reference' => '604322',
            ]),
        ]);

        $encoded = $this->billing->encode($charges);

        $this->assertEquals(
            "HEADER".date('Ymd')."                                                       \n".
            "000010185179820191017008604120000000000086000000075000000000000509537\n".
            "000030145678420191017008604120000000000086000000075000000000000604322\n".
            "TRAILER".date('Ymd')."0000020000015000                                      \n"
        , $encoded);
    }

    /** @test */
    public function it_has_a_method_to_import_an_from_an_uploaded_file()
    {
        $fileContents =
            "HEADER20191120                                                       \n".
            "000001549005520191120008604120000000000086000000075000000000000933387\n".
            "000010499343120191120008604120000000000086000000075000000000000590107\n".
            "000010958300520191120008604120000000000086000000075000000000000088850\n".
            "000001651591820191120008604120000000000086000000075000000000000772838\n".
            "TRAILER201911200206450154837500                                      \n".
            "\n";

        $uploadedFile = $this->uploadedFile('encoded.txt', $fileContents);

        $this->billing->import($uploadedFile)->each(function (Charge $charge) {
            $this->assertSame(2019, $charge->sale_date->year);
            $this->assertSame(11, $charge->sale_date->month);
            $this->assertSame(20, $charge->sale_date->day);
            $this->assertSame(7500, $charge->amount);
            $this->assertSame(4120, $charge->transaction_code);
            $this->assertSame(860, $charge->store);
            $this->assertSame(860, $charge->sku);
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
            unlink($path);
        });

        return new UploadedFile($path, $name, 'text/plain', UPLOAD_ERR_OK, $test = true);
    }
}
