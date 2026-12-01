<?php

namespace Tests\Feature;

use App\Http\Requests\SimpanBukuRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class BukuTest extends TestCase
{
    public function test_create_page_renders_the_book_form(): void
    {
        $this->get(route('buku.create'))
            ->assertOk()
            ->assertSee('Tambah Buku')
            ->assertSee('name="kode"', false);
    }

    public function test_book_code_requires_at_least_one_letter_and_one_number(): void
    {
        $kodeRules = (new SimpanBukuRequest())->rules()['kode'];
        $regexRule = current(array_filter(
            $kodeRules,
            fn ($rule) => is_string($rule) && str_starts_with($rule, 'regex:')
        ));

        $this->assertTrue(Validator::make(['kode' => 'AB-123'], ['kode' => $regexRule])->passes());
        $this->assertFalse(Validator::make(['kode' => '123-456'], ['kode' => $regexRule])->passes());
        $this->assertFalse(Validator::make(['kode' => 'ABC-DEF'], ['kode' => $regexRule])->passes());
    }
}
