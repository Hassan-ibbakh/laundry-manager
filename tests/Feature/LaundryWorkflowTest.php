<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Client;
use App\Models\Laundry;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LaundryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Laundry $laundry;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laundry = Laundry::create([
            'name'      => 'Pressing Test',
            'email'     => 'pressing@test.local',
            'phone'     => '0600000000',
            'password'  => Hash::make('secret-password'),
            'is_active' => true,
        ]);
    }

    private function actingAsLaundry(?Laundry $laundry = null): static
    {
        return $this->actingAs($laundry ?? $this->laundry, 'laundry');
    }

    private function makeOrder(Client $client, array $items): Order
    {
        $order = Order::create([
            'laundry_id'     => $this->laundry->id,
            'client_id'      => $client->id,
            'order_number'   => 'ORD-TEST-' . Str::random(6),
            'service'        => 'تصبين',
            'price'          => 100,
            'received_at'    => now()->toDateString(),
            'status'         => 'received',
            'payment_status' => 'unpaid',
            'tracking_token' => Str::random(32),
        ]);

        foreach ($items as $item) {
            $order->items()->create($item + [
                'pieces_type' => 'قطعة',
                'unit_price'  => 10,
                'total_price' => 10 * $item['quantity'],
            ]);
        }

        return $order;
    }

    // ─── Clients ─────────────────────────────────────────────

    public function test_client_edit_page_renders_and_updates(): void
    {
        $client = Client::create(['laundry_id' => $this->laundry->id, 'name' => 'Ahmed', 'phone' => '0611111111']);

        $this->actingAsLaundry()
            ->get(route('laundry.clients.edit', $client->id))
            ->assertOk()
            ->assertSee('Ahmed');

        $this->actingAsLaundry()
            ->put(route('laundry.clients.update', $client->id), ['name' => 'Ahmed B', 'phone' => '0611111111'])
            ->assertRedirect(route('laundry.clients.index'));

        $this->assertSame('Ahmed B', $client->fresh()->name);
    }

    public function test_client_can_be_created_without_phone(): void
    {
        $this->actingAsLaundry()
            ->post(route('laundry.clients.store'), ['name' => 'Fatima'])
            ->assertRedirect(route('laundry.clients.index'));

        $this->assertDatabaseHas('clients', ['name' => 'Fatima', 'phone' => null, 'laundry_id' => $this->laundry->id]);
    }

    public function test_client_can_be_created_with_phone_only(): void
    {
        $this->actingAsLaundry()
            ->post(route('laundry.clients.store'), ['phone' => '0622222222'])
            ->assertRedirect(route('laundry.clients.index'));

        $this->assertDatabaseHas('clients', ['name' => '', 'phone' => '0622222222']);
    }

    public function test_client_requires_name_or_phone(): void
    {
        $this->actingAsLaundry()
            ->post(route('laundry.clients.store'), [])
            ->assertSessionHasErrors(['name', 'phone']);

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_client_phone_stays_unique_per_laundry(): void
    {
        Client::create(['laundry_id' => $this->laundry->id, 'name' => 'A', 'phone' => '0633333333']);

        $this->actingAsLaundry()
            ->post(route('laundry.clients.store'), ['name' => 'B', 'phone' => '0633333333'])
            ->assertSessionHasErrors('phone');
    }

    public function test_laundry_cannot_edit_another_laundrys_client(): void
    {
        $other = Laundry::create([
            'name' => 'Autre', 'email' => 'autre@test.local', 'phone' => '0699999999',
            'password' => Hash::make('secret-password'), 'is_active' => true,
        ]);
        $client = Client::create(['laundry_id' => $other->id, 'name' => 'Secret', 'phone' => '0644444444']);

        $this->actingAsLaundry()->get(route('laundry.clients.edit', $client->id))->assertNotFound();
    }

    // ─── WhatsApp ────────────────────────────────────────────

    public function test_whatsapp_redirects_to_wa_me_when_client_has_phone(): void
    {
        $client = Client::create(['laundry_id' => $this->laundry->id, 'name' => 'Ali', 'phone' => '+212 6 55 55 55 55']);
        $order = $this->makeOrder($client, [['service' => 'تصبين', 'quantity' => 1]]);

        $response = $this->actingAsLaundry()->get(route('laundry.orders.whatsapp', $order->id));

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/212655555555?text=', $response->headers->get('Location'));
    }

    public static function moroccanPhoneFormats(): array
    {
        return [
            'international avec + et tirets' => ['+212 633-220047', '212633220047'],
            'local 06'                       => ['0633220047', '212633220047'],
            'local avec espaces'             => ['06 33 22 00 47', '212633220047'],
            'préfixe 00'                     => ['00212633220047', '212633220047'],
            '+212 suivi du 0 local'          => ['+212 0633220047', '212633220047'],
            'sans +'                         => ['212633220047', '212633220047'],
            'local 07'                       => ['0712345678', '212712345678'],
        ];
    }

    #[DataProvider('moroccanPhoneFormats')]
    public function test_whatsapp_link_uses_international_moroccan_number(string $phone, string $expected): void
    {
        $client = Client::create(['laundry_id' => $this->laundry->id, 'name' => 'Client', 'phone' => $phone]);
        $order = $this->makeOrder($client, [['service' => 'تصبين', 'quantity' => 1]]);

        $location = $this->actingAsLaundry()
            ->get(route('laundry.orders.whatsapp', $order->id))
            ->headers->get('Location');

        $this->assertStringStartsWith("https://wa.me/{$expected}?text=", $location);
    }

    public function test_whatsapp_is_refused_when_client_has_no_phone(): void
    {
        $client = Client::create(['laundry_id' => $this->laundry->id, 'name' => 'Sans tel', 'phone' => null]);
        $order = $this->makeOrder($client, [['service' => 'تصبين', 'quantity' => 1]]);

        $this->actingAsLaundry()
            ->from(route('laundry.orders.show', $order->id))
            ->get(route('laundry.orders.whatsapp', $order->id))
            ->assertRedirect(route('laundry.orders.show', $order->id))
            ->assertSessionHasErrors('whatsapp');

        $this->actingAsLaundry()
            ->get(route('laundry.orders.show', $order->id))
            ->assertOk()
            ->assertSee('واتساب (بدون رقم هاتف)');
    }

    // ─── Dashboard ───────────────────────────────────────────

    public function test_dashboard_counts_pieces_and_carpet_meters_separately(): void
    {
        $client = Client::create(['laundry_id' => $this->laundry->id, 'name' => 'Karim', 'phone' => '0677777777']);
        $this->makeOrder($client, [
            ['service' => 'تصبين', 'quantity' => 3],
            ['service' => 'أفرشة', 'quantity' => 4.5],
        ]);

        $response = $this->actingAsLaundry()->get(route('laundry.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalPieces', 3);
        $response->assertViewHas('totalMeters', 4.5);
        $response->assertSee('3 قطع · 4.5 متر');
    }

    // ─── Commandes ───────────────────────────────────────────

    public function test_order_can_be_created_for_new_client_without_phone(): void
    {
        $this->actingAsLaundry()->post(route('laundry.orders.store'), [
            'client_name'       => 'Nouveau',
            'received_at'       => now()->toDateString(),
            'payment_status'    => 'unpaid',
            'delivery_required' => 0,
            'items'             => json_encode([
                ['service' => ['تصبين'], 'type' => 'قميص', 'quantity' => 2, 'unit_price' => 15],
                ['service' => ['أفرشة'], 'type' => 'زربية', 'dimensions' => '2x1.5', 'quantity' => 3.5, 'unit_price' => 20],
            ]),
        ])->assertRedirect();

        $order = Order::with('items', 'client')->firstOrFail();
        $this->assertSame('Nouveau', $order->client->name);
        $this->assertNull($order->client->phone);
        $this->assertEquals(100, (float) $order->price); // 2×15 + 3.5×20
        $this->assertCount(2, $order->items);
    }

    public function test_invalid_order_shows_arabic_messages_not_translation_keys(): void
    {
        $this->actingAsLaundry()
            ->from(route('laundry.orders.create'))
            ->post(route('laundry.orders.store'), [
                'client_name'       => 'Test',
                'received_at'       => now()->toDateString(),
                'payment_status'    => 'unpaid',
                'delivery_required' => 0,
                'items'             => json_encode([
                    ['service' => ['خدمة غير موجودة'], 'type' => 'قميص', 'quantity' => 0, 'unit_price' => 15],
                ]),
            ])
            ->assertRedirect(route('laundry.orders.create'));

        $messages = session('errors')->all();

        $this->assertContains('الخدمة غير صحيحة.', $messages);
        $this->assertContains('العدد يجب أن يكون أكبر من صفر.', $messages);
        foreach ($messages as $message) {
            $this->assertStringStartsNotWith('validation.', $message);
        }
    }

    // ─── Admin ───────────────────────────────────────────────

    public function test_admin_sees_correct_password_length_message(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => Hash::make('secret-password')]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.laundries.store'), [
                'name' => 'X', 'email' => 'x@test.local', 'phone' => '0600000001', 'password' => 'court',
            ])
            ->assertSessionHasErrors(['password' => 'Le mot de passe doit contenir au moins 10 caractères']);
    }
}
