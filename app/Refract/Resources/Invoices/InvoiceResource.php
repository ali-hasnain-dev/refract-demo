<?php

namespace App\Refract\Resources\Invoices;

use App\Models\Invoice;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Invoices\Schemas\InvoiceForm;
use App\Refract\Resources\Invoices\Tables\InvoicesTable;

class InvoiceResource extends Resource
{
    protected static string  $model                = Invoice::class;
    protected static ?string $navigationIcon        = 'zap';
    protected static string  $recordLabel           = 'Invoice';
    protected static ?string $recordTitleAttribute  = 'number';
    protected static array   $searchable            = ['number', 'customer_name', 'customer_email'];

    public static function form(): array
    {
        return InvoiceForm::fields();
    }

    public static function table(Table $table): Table
    {
        return InvoicesTable::configure($table);
    }
}
