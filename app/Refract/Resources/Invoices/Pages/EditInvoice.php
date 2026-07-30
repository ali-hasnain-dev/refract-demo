<?php

namespace App\Refract\Resources\Invoices\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Invoices\InvoiceResource;

class EditInvoice extends EditPage
{
    protected static ?string $resource = InvoiceResource::class;
}
