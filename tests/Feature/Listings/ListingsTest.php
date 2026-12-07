<?php

use App\Models\Category;
use App\Models\Condition;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('uploads');

    $this->category = Category::create(['category_name' => 'أثاث', 'state' => 'active']);
    $this->condition = Condition::create(['condition_name' => 'جديد', 'order' => 1]);
    $this->owner = User::factory()->create(['latitude' => 33.5, 'longitude' => 36.3, 'address' => 'المزة']);
});

// بيانات نموذج صالحة
function itemPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'طاولة خشبية',
        'category_id' => test()->category->id,
        'condition_id' => test()->condition->id,
        'count' => 1,
        'description' => 'طاولة خشبية بحالة ممتازة جداً',
        'transaction_type' => 'sale',
        'price' => 5000,
        'location_mode' => 'account',
        'location_hint' => 'المزة',
        'images' => [UploadedFile::fake()->image('table.jpg')],
    ], $overrides);
}

function makeItem(User $owner, array $attributes = []): Item
{
    return Item::create(array_merge([
        'owner_id' => $owner->id,
        'category_id' => test()->category->id,
        'condition_id' => test()->condition->id,
        'transaction_type' => 'sale',
        'title' => 'غرض تجريبي',
        'price' => 1000,
        'state' => 'active',
    ], $attributes));
}

function addRequest(Item $item, string $status): void
{
    DB::table('requests')->insert([
        'item_id' => $item->id,
        'requester_id' => User::factory()->create()->id,
        'status' => $status,
    ]);
}

test('an owner can publish a listing with images', function () {
    $this->actingAs($this->owner)->post('/items', itemPayload())
        ->assertRedirect(route('items.mine'));

    $item = Item::first();
    expect($item->title)->toBe('طاولة خشبية')
        ->and($item->state)->toBe('active')
        ->and($item->latitude)->toBe(33.5)
        ->and($item->images)->toHaveCount(1);

    Storage::disk('uploads')->assertExists($item->images->first()->image_path);
    $this->assertDatabaseHas('activity_logs', ['table_name' => 'items', 'action' => 'create']);
});

test('an exchange listing needs no price and a rent listing needs a duration', function () {
    $this->actingAs($this->owner)
        ->post('/items', itemPayload(['transaction_type' => 'exchange', 'price' => null, 'exchange_for' => 'دراجة']))
        ->assertSessionHasNoErrors();

    expect(Item::first()->price)->toBe(0.0)
        ->and(Item::first()->variants['exchange_for'])->toBe('دراجة');

    $this->actingAs($this->owner)
        ->post('/items', itemPayload(['transaction_type' => 'rent', 'price' => 300]))
        ->assertSessionHasErrors(['max_rent_duration', 'rent_unit']);
});

