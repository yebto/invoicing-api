<?php

namespace Yebto\InvoicingAPI;

use Yebto\ApiClient\YebtoClient;

class InvoicingAPI extends YebtoClient
{
    protected function module(): string
    {
        return 'invoicing';
    }

    protected function defaults(): array
    {
        return [
            'base_url' => 'https://api.yeb.to/v1',
            'key'      => null,
            'curl'     => [
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERAGENT      => 'yebto-invoicing-api-php',
            ],
        ];
    }

    /**
     * Generate a proforma invoice
     */
    public function proforma(array $extra = []): array
    {
        return $this->post('proforma', $extra);
    }

    /**
     * Generate an invoice
     */
    public function invoice(array $extra = []): array
    {
        return $this->post('invoice', $extra);
    }

    /**
     * Generate a debit note
     */
    public function debitNote(array $extra = []): array
    {
        return $this->post('debit-note', $extra);
    }

    /**
     * Generate a credit note
     */
    public function creditNote(array $extra = []): array
    {
        return $this->post('credit-note', $extra);
    }

    /**
     * Generate a receipt
     */
    public function receipt(array $extra = []): array
    {
        return $this->post('receipt', $extra);
    }
}
