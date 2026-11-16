<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerDocument;
use App\Models\CustomerEvent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerService
{
    public function generateCode(): string
    {
        $last = Customer::orderByDesc('id')->value('customer_code');
        $num = 0;
        if ($last && preg_match('/CUST-(\d+)/', $last, $m)) {
            $num = (int) $m[1];
        }
        return 'CUST-'.str_pad((string) ($num + 1), 6, '0', STR_PAD_LEFT);
    }

    public function create(array $data, int $actorId): Customer
    {
        return DB::transaction(function () use ($data, $actorId) {
            $customer = Customer::create(array_merge($data, [
                'customer_code' => $this->generateCode(),
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]));

            if (!empty($data['address'])) {
                $customer->addresses()->create($data['address']);
            }

            $this->logEvent($customer, $actorId, 'customer_created', 'Cliente creado.');

            return $customer;
        });
    }

    public function update(Customer $customer, array $data, int $actorId): Customer
    {
        return DB::transaction(function () use ($customer, $data, $actorId) {
            $customer->update(array_merge($data, ['updated_by' => $actorId]));

            if (isset($data['address'])) {
                $customer->addresses()->delete();
                if (!empty($data['address']['address_line'])) {
                    $customer->addresses()->create($data['address']);
                }
            }

            $this->logEvent($customer, $actorId, 'customer_updated', 'Cliente actualizado.');

            return $customer->fresh();
        });
    }

    public function changeStatus(Customer $customer, string $status, int $actorId): void
    {
        DB::transaction(function () use ($customer, $status, $actorId) {
            $customer->update(['status' => $status, 'updated_by' => $actorId]);
            $event = $status === 'inactive' ? 'customer_deactivated' : 'customer_reactivated';
            $desc = $status === 'inactive' ? 'Cliente desactivado.' : 'Cliente reactivado.';
            $this->logEvent($customer, $actorId, $event, $desc);
        });
    }

    public function uploadDocument(Customer $customer, UploadedFile $file, string $category, int $actorId): CustomerDocument
    {
        $hash = hash_file('sha256', $file->getRealPath());
        $name = Str::uuid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('customer-documents/'.$customer->id, $name, 'local');

        $doc = $customer->documents()->create([
            'document_category' => $category,
            'original_filename' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'file_hash' => $hash,
            'uploaded_by' => $actorId,
        ]);

        $this->logEvent($customer, $actorId, 'document_added', 'Documento agregado: '.$file->getClientOriginalName());

        return $doc;
    }

    public function removeDocument(CustomerDocument $doc, int $actorId): void
    {
        DB::transaction(function () use ($doc, $actorId) {
            $customer = $doc->customer;
            $name = $doc->original_filename;
            Storage::disk('local')->delete($doc->storage_path);
            $doc->delete();
            $this->logEvent($customer, $actorId, 'document_removed', 'Documento retirado: '.$name);
        });
    }

    protected function logEvent(Customer $customer, ?int $actorId, string $type, string $desc, array $metadata = []): void
    {
        CustomerEvent::create([
            'customer_id' => $customer->id,
            'actor_id' => $actorId,
            'event_type' => $type,
            'description' => $desc,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }
}