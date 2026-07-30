<?php

namespace App\Refract\Resources\Invoices\Schemas;

use Refract\Fields\Text;
use Refract\Fields\Email;
use Refract\Fields\Number;
use Refract\Fields\Select;
use Refract\Fields\DatePicker;
use Refract\Fields\Textarea;
use Refract\Layout\Section;

class InvoiceForm
{
    public static function fields(): array
    {
        return [
            Section::make('Invoice Details')
                ->columns(2)
                ->schema([
                    Text::make('number')->required()->maxLength(255),
                    Text::make('customer_name')->required()->maxLength(255),
                    Email::make('customer_email'),
                    Number::make('amount'),
                    Select::make('status')->options([
                        'draft'   => 'Draft',
                        'sent'    => 'Sent',
                        'paid'    => 'Paid',
                        'overdue' => 'Overdue',
                    ]),
                    DatePicker::make('due_date'),
                    DatePicker::make('paid_at'),
                    Textarea::make('notes')->rows(4),
                ]),
        ];
    }
}
