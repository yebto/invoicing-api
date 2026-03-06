<?php

namespace Yebto\InvoicingAPI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array proforma(array $extra = [])
 * @method static array invoice(array $extra = [])
 * @method static array debitNote(array $extra = [])
 * @method static array creditNote(array $extra = [])
 * @method static array receipt(array $extra = [])
 */
class InvoicingAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'yebto-invoicing';
    }
}
