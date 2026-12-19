<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectFormValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_required_fields_return_readable_messages_naming_each_field(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('admin.projects.store'), ['status' => 'completed'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category', 'title_en', 'summary_en', 'description_en', 'city_en'])
            ->assertJsonPath('errors.title_en.0', 'ناقص — حقل «Title (EN) / العنوان بالإنجليزي» مطلوب لازم تملاه.');
    }
}
