<?php

namespace App\Refract\Resources\Invoices\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Invoices\InvoiceResource;

class CreateInvoice extends CreatePage
{
    protected static ?string $resource = InvoiceResource::class;
}
