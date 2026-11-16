<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    // DB
    public function test_create_person(): void
    {
        $user = $this->makeUser('superadmin');
        $this->actingAs($user)->post('/customers', []); // placeholder
        // use livewire
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '12345678')
            ->set('first_names', 'Juan')
            ->set('paternal_surname', 'Perez')
            ->set('phone', '999999999')
            ->call('save')
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['document_number' => '12345678', 'customer_type' => 'person']);
    }

    public function test_avoid_duplicate_documents(): void
    {
        $user = $this->makeUser('superadmin');
        Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '11111111', 'first_names' => 'A', 'paternal_surname' => 'B',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '11111111')
            ->set('first_names', 'C')
            ->set('paternal_surname', 'D')
            ->call('save')
            ->assertHasErrors(['document_number']);
    }

    public function test_address_relationship(): void
    {
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '22222222', 'first_names' => 'A', 'paternal_surname' => 'B',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        $c->addresses()->create(['address_line' => 'Av. Test 123', 'is_primary' => true]);
        $this->assertCount(1, $c->fresh()->addresses);
    }

    public function test_unique_customer_code(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '33333333')
            ->set('first_names', 'X')
            ->set('paternal_surname', 'Y')
            ->call('save');
        $this->assertDatabaseCount('customers', 1);
    }

    // Validations
    public function test_invalid_dni(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '123')
            ->set('first_names', 'X')
            ->set('paternal_surname', 'Y')
            ->call('save')
            ->assertHasErrors(['document_number']);
    }

    public function test_invalid_ruc(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'business')
            ->set('document_type', 'RUC')
            ->set('document_number', '12345678901')
            ->set('business_name', 'Empresa')
            ->call('save')
            ->assertHasErrors(['document_number']);
    }

    public function test_missing_required_fields(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->call('save')
            ->assertHasErrors(['document_number', 'first_names', 'paternal_surname']);
    }

    public function test_incompatible_type_fields(): void
    {
        $user = $this->makeUser('superadmin');
        // business without business_name
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'business')
            ->set('document_type', 'RUC')
            ->set('document_number', '20100010659')
            ->call('save')
            ->assertHasErrors(['business_name']);
    }

    // Permissions
    public function test_guest_cannot_access_customers(): void
    {
        $this->get('/customers')->assertRedirect('/login');
    }

    public function test_superadmin_can_access_customers(): void
    {
        $user = $this->makeUser('superadmin');
        $this->actingAs($user)->get('/customers')->assertOk();
    }

    public function test_analyst_can_create_customers(): void
    {
        $user = $this->makeUser('analista');
        $this->actingAs($user)->get('/customers/create')->assertOk();
    }

    public function test_user_without_permission_gets_403(): void
    {
        $user = $this->makeUser('cajero');
        $this->actingAs($user)->get('/customers')->assertStatus(403);
    }

    public function test_auditor_cannot_modify(): void
    {
        $user = $this->makeUser('auditor');
        $this->actingAs($user)->get('/customers/create')->assertStatus(403);
    }

    public function test_cobrador_cannot_access_global(): void
    {
        $user = $this->makeUser('cobrador');
        $this->actingAs($user)->get('/customers')->assertStatus(403);
    }

    public function test_user_without_permission_cannot_download_documents(): void
    {
        $user = $this->makeUser('cajero');
        $customer = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '44444444', 'first_names' => 'A', 'paternal_surname' => 'B',
            'status' => 'active',
        ]);
        $doc = $customer->documents()->create([
            'document_category' => 'id', 'original_filename' => 'x.pdf', 'storage_path' => 'x.pdf',
            'mime_type' => 'application/pdf', 'file_size' => 10, 'file_hash' => str_repeat('a', 64),
        ]);
        $this->actingAs($user)->get(route('customers.documents.download', [$customer, $doc]))->assertStatus(403);
    }

    // Operations
    public function test_register_customer(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '55555555')
            ->set('first_names', 'Maria')
            ->set('paternal_surname', 'Lopez')
            ->set('address_line', 'Av. Siempre Viva 123')
            ->call('save')
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['document_number' => '55555555']);
        $this->assertDatabaseHas('customer_addresses', ['address_line' => 'Av. Siempre Viva 123']);
        $this->assertDatabaseHas('customer_events', ['event_type' => 'customer_created']);
    }

    public function test_update_customer(): void
    {
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '66666666', 'first_names' => 'Old', 'paternal_surname' => 'Name',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class, ['customer' => $c])
            ->set('first_names', 'New')
            ->call('save')
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['id' => $c->id, 'first_names' => 'New']);
    }

    public function test_deactivate_customer(): void
    {
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '77777777', 'first_names' => 'A', 'paternal_surname' => 'B',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerShow::class, ['customer' => $c])
            ->call('toggleStatus');
        $this->assertDatabaseHas('customers', ['id' => $c->id, 'status' => 'inactive']);
    }

    public function test_reactivate_customer(): void
    {
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '88888888', 'first_names' => 'A', 'paternal_surname' => 'B',
            'status' => 'inactive', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerShow::class, ['customer' => $c])
            ->call('toggleStatus');
        $this->assertDatabaseHas('customers', ['id' => $c->id, 'status' => 'active']);
    }

    public function test_search_and_filter(): void
    {
        $user = $this->makeUser('superadmin');
        Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '99999999', 'first_names' => 'Buscar', 'paternal_surname' => 'Test',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerList::class)
            ->set('search', 'Buscar')
            ->assertSee('Buscar');
    }

    public function test_view_record(): void
    {
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '10101010', 'first_names' => 'Ver', 'paternal_surname' => 'Cliente',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        $this->actingAs($user)->get(route('customers.show', $c))->assertOk();
    }

    public function test_upload_allowed_document(): void
    {
        Storage::fake('local');
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '20202020', 'first_names' => 'Doc', 'paternal_surname' => 'Test',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerShow::class, ['customer' => $c])
            ->set('document_category', 'identity')
            ->set('file', $file)
            ->call('uploadDocument')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('customer_documents', ['customer_id' => $c->id]);
    }

    public function test_reject_disallowed_file(): void
    {
        Storage::fake('local');
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '30303030', 'first_names' => 'Doc', 'paternal_surname' => 'Test',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        $file = UploadedFile::fake()->create('bad.exe', 100, 'application/x-msdownload');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerShow::class, ['customer' => $c])
            ->set('file', $file)
            ->call('uploadDocument')
            ->assertHasErrors(['file']);
    }

    public function test_audit_event_recorded(): void
    {
        $user = $this->makeUser('superadmin');
        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Customers\CustomerForm::class)
            ->set('customer_type', 'person')
            ->set('document_type', 'DNI')
            ->set('document_number', '40404040')
            ->set('first_names', 'Audit')
            ->set('paternal_surname', 'Test')
            ->call('save');
        $this->assertDatabaseHas('customer_events', ['event_type' => 'customer_created']);
    }

    // Security
    public function test_private_documents_not_exposed(): void
    {
        Storage::fake('local');
        $user = $this->makeUser('superadmin');
        $c = Customer::create([
            'customer_code' => 'CUST-000001', 'customer_type' => 'person', 'document_type' => 'DNI',
            'document_number' => '50505050', 'first_names' => 'Sec', 'paternal_surname' => 'Test',
            'status' => 'active', 'created_by' => $user->id, 'updated_by' => $user->id,
        ]);
        $doc = $c->documents()->create([
            'document_category' => 'id', 'original_filename' => 'secret.pdf',
            'storage_path' => 'customer-documents/'.$c->id.'/secret.pdf',
            'mime_type' => 'application/pdf', 'file_size' => 10, 'file_hash' => str_repeat('a', 64),
            'uploaded_by' => $user->id,
        ]);
        Storage::disk('local')->put($doc->storage_path, 'content');
        // unauthenticated cannot download
        $this->get(route('customers.documents.download', [$c, $doc]))->assertRedirect('/login');
    }

    public function test_events_table_exists(): void
    {
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('customer_events'));
    }

    public function test_login_still_works(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
    }

    public function test_roles_still_work(): void
    {
        $this->assertTrue(\Spatie\Permission\Models\Role::where('name', 'superadmin')->exists());
    }
}