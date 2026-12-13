<?php

namespace Tests\Unit;

use App\Models\Tag;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;
    public function 問い合わせ一覧検索(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->actingAs($contact)->post(route('admin'), [
            'gender' => 4,
        ]);

        $response->assertSessionHasErrors('gender');
    }
}
