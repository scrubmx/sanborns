<?php

namespace Tests\Unit\Billing;

use App\Billing\Reconciliation;
use App\Models\Charge;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Tests\TestCase;

class ReconciliationTest extends TestCase
{
    /**
     * The Illuminate application instance.
     *
     * @var \Illuminate\Contracts\Foundation\Application
     */
    protected $app;

    /**
     * @var \App\Billing\Reconciliation
     */
    protected $reconciliation;

    /**
     * {@inheritdoc}
     */
    protected function setUp() : void
    {
        parent::setUp();

        $this->reconciliation = $this->app->make(Reconciliation::class);
    }

    /** @test */
    public function it_has_a_constant_for_a_blank_character()
    {
        $this->assertSame('', Reconciliation::CHAR_BLANK);
    }

    /** @test */
    public function it_has_a_constant_for_a_space_character()
    {
        $this->assertSame(' ', Reconciliation::CHAR_SPACE);
    }

    /** @test */
    public function it_has_a_constant_for_a_end_of_line_character()
    {
        $this->assertSame(PHP_EOL, Reconciliation::CHAR_EOL);
    }

    /** @test */
    public function it_can_decode_a_single_charge()
    {
        $encoded = "000001549005520191120008604120000000000086000000075000000000000933387\n";

        $charge = $this->reconciliation->decodeCharge($encoded);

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
    public function it_can_decode_the_reconciliation_file_contents()
    {
        $fileContents =
            "HEADER20191120                                                       \n".
            "000001549005520191120008604120000000000086000000075000000000000933387\n".
            "000010499343120191120008604120000000000086000000075000000000000590107\n".
            "000010958300520191120008604120000000000086000000075000000000000088850\n".
            "000001651591820191120008604120000000000086000000075000000000000772838\n".
            "TRAILER201911200206450154837500                                      \n".
            "\n";

        $this->reconciliation->decode($fileContents)->each(function (Charge $charge) {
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

        $encoded = $this->reconciliation->encodeCharge($charge);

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

        $encoded = $this->reconciliation->encode($charges);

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

        $this->reconciliation->import($uploadedFile)->each(function (Charge $charge) {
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
