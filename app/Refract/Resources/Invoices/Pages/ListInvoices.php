<?php

namespace App\Refract\Resources\Invoices\Pages;

use Refract\Pages\ListPage;
use App\Refract\Resources\Invoices\InvoiceResource;

class ListInvoices extends ListPage
{
    protected static ?string $resource = InvoiceResource::class;
}
