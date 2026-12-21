<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Core;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules, array $labels = []): array
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $ruleList = is_array($ruleString) ? $ruleString : explode('|', $ruleString);

            foreach ($ruleList as $rule) {
                $parts = explode(':', $rule, 2);
                $name = $parts[0];
                $param = $parts[1] ?? null;

                $strVal = is_string($value) ? trim($value) : (string) ($value ?? '');

                if ($name === 'required' && $strVal === '') {
                    $this->addError($field, "$label wajib diisi.");
                    break;
                }

                if ($strVal === '') {
                    continue;
                }

                switch ($name) {
                    case 'email':
                        if (!filter_var($strVal, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, "$label harus berupa alamat email yang valid.");
                        }
                        break;
                    case 'min':
                        if (mb_strlen($strVal) < (int) $param) {
                            $this->addError($field, "$label minimal $param karakter.");
                        }
                        break;
                    case 'max':
                        if (mb_strlen($strVal) > (int) $param) {
                            $this->addError($field, "$label maksimal $param karakter.");
                        }
                        break;
                    case 'numeric':
                        if (!is_numeric($strVal)) {
                            $this->addError($field, "$label harus berupa angka.");
                        }
                        break;
                    case 'int':
                        if (filter_var($strVal, FILTER_VALIDATE_INT) === false) {
                            $this->addError($field, "$label harus berupa bilangan bulat.");
                        }
                        break;
                    case 'between':
                        [$min, $max] = array_map('floatval', explode(',', (string) $param));
                        if (!is_numeric($strVal) || (float) $strVal < $min || (float) $strVal > $max) {
                            $this->addError($field, "$label harus bernilai antara $min hingga $max.");
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $param);
                        if (!in_array($strVal, $allowed, true)) {
                            $this->addError($field, "$label tidak valid.");
                        }
                        break;
                    case 'date':
                        $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $strVal);
                        if (!$dt || $dt->format('Y-m-d') !== $strVal) {
                            $this->addError($field, "$label harus berformat tanggal YYYY-MM-DD.");
                        }
                        break;
                }
            }
        }

        return $this->errors;
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }
}
