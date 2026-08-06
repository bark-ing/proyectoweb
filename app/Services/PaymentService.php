<?php

namespace App\Services;

class PaymentService
{
    public function validateCard(string $number, string $expiry, string $cvv): array
    {
        $number = preg_replace('/\D/', '', $number);

        if (strlen($number) < 13 || strlen($number) > 16) {
            return $this->fail('El número de tarjeta debe tener entre 13 y 16 dígitos.');
        }

        if (! $this->luhnCheck($number)) {
            return $this->fail('El número de tarjeta no es válido.');
        }

        if (! $this->isValidExpiry($expiry)) {
            return $this->fail('La fecha de expiración no es válida o ya venció.');
        }

        if (! preg_match('/^\d{3,4}$/', $cvv)) {
            return $this->fail('El código de seguridad (CVV) debe tener 3 o 4 dígitos.');
        }

        return ['valid' => true, 'message' => 'Tarjeta válida.'];
    }

    public function charge(string $method, float $amount, array $data = []): array
    {
        $reference = strtoupper('PAY-' . substr(str_replace('.', '', uniqid('', true)), 0, 10));

        if ($method === 'card' && ($data['valid'] ?? false)) {
            return ['success' => true, 'reference' => $reference, 'message' => 'Pago con tarjeta procesado (simulado).'];
        }

        if ($method === 'paypal') {
            return ['success' => true, 'reference' => $reference, 'message' => 'Pago con PayPal procesado (simulado).'];
        }

        return ['success' => false, 'reference' => null, 'message' => 'No se pudo procesar el pago.'];
    }

    private function luhnCheck(string $number): bool
    {
        $sum = 0;
        $alternate = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];

            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $alternate = ! $alternate;
        }

        return $sum % 10 === 0;
    }

    private function isValidExpiry(string $expiry): bool
    {
        if (! preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry)) {
            return false;
        }

        [$month, $year] = explode('/', $expiry);
        $expiryDate = \DateTime::createFromFormat('y-m-d', "$year-$month-01");
        $lastDay = $expiryDate->format('t');
        $expiryDate = \DateTime::createFromFormat('Y-m-d', "20$year-$month-$lastDay");

        return $expiryDate >= new \DateTime('today');
    }

    private function fail(string $message): array
    {
        return ['valid' => false, 'message' => $message];
    }
}
