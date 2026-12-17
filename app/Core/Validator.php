<?php

declare(strict_types=1);

namespace App\Core;

/**
 * SERVER VALIDATSIYASI. Brauzerdan kelgan qiymatlar ishonchli hisoblanmaydi.
 * JavaScript o'chirilgan bo'lsa ham bu tekshiruvlar bajariladi.
 *
 * Qoidalar: required, min:N, max:N, email, int, between:A,B, date, in:a,b,
 *           regex:/.../, exists:jadval, after_or_equal:maydon
 */
class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public static function make(array $data, array $rules, array $labels = []): self
    {
        $v = new self($data);
        foreach ($rules as $field => $fieldRules) {
            $v->check($field, $fieldRules, $labels[$field] ?? $field);
        }
        return $v;
    }

    private function check(string $field, array $rules, string $label): void
    {
        $value = $this->data[$field] ?? '';
        $value = is_string($value) ? trim($value) : $value;
        $isEmpty = $value === '' || $value === null;

        if ($isEmpty) {
            if (in_array('required', $rules, true)) {
                $this->errors[$field] = "«{$label}» maydoni to‘ldirilishi shart.";
            }
            return;
        }
        if (!is_string($value)) {
            $this->errors[$field] = "«{$label}» qiymati noto‘g‘ri.";
            return;
        }

        foreach ($rules as $rule) {
            [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
            $error = match ($name) {
                'required' => null,
                'min' => mb_strlen($value) < (int) $param ? "«{$label}» kamida {$param} ta belgidan iborat bo‘lishi kerak." : null,
                'max' => mb_strlen($value) > (int) $param ? "«{$label}» ko‘pi bilan {$param} ta belgi bo‘lishi mumkin." : null,
                'email' => filter_var($value, FILTER_VALIDATE_EMAIL) === false ? "«{$label}» to‘g‘ri elektron pochta manzili emas." : null,
                'int' => !preg_match('/^\d{1,9}$/', $value) ? "«{$label}» butun son bo‘lishi kerak." : null,
                'between' => $this->between($value, (string) $param, $label),
                'date' => !$this->isDate($value) ? "«{$label}» sanasi noto‘g‘ri (YYYY-MM-DD)." : null,
                'in' => !in_array($value, explode(',', (string) $param), true) ? "«{$label}» uchun ruxsat etilmagan qiymat." : null,
                'regex' => !preg_match((string) $param, $value) ? "«{$label}» shakli noto‘g‘ri." : null,
                'exists' => !$this->exists((string) $param, $value) ? "Tanlangan «{$label}» mavjud emas." : null,
                'after_or_equal' => $this->afterOrEqual($value, (string) $param, $label),
                default => throw new \InvalidArgumentException("Nomaʼlum qoida: {$name}"),
            };
            if ($error !== null) {
                $this->errors[$field] = $error;
                return;
            }
        }
    }

    private function between(string $value, string $param, string $label): ?string
    {
        [$min, $max] = array_map('intval', explode(',', $param));
        if (!preg_match('/^-?\d+$/', $value) || (int) $value < $min || (int) $value > $max) {
            return "«{$label}» {$min} dan {$max} gacha bo‘lgan son bo‘lishi kerak.";
        }
        return null;
    }

    private function isDate(string $value): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $value);
        return $d !== false && $d->format('Y-m-d') === $value;
    }

    private function afterOrEqual(string $value, string $otherField, string $label): ?string
    {
        $other = trim((string) ($this->data[$otherField] ?? ''));
        if ($other !== '' && $this->isDate($value) && $this->isDate($other) && $value < $other) {
            return "«{$label}» boshlanish sanasidan oldin bo‘lishi mumkin emas.";
        }
        return null;
    }

    /** Bog'langan yozuv mavjudligini tekshirish. Jadval nomi faqat ruxsat etilgan ro'yxatdan olinadi. */
    private function exists(string $table, string $value): bool
    {
        $allowed = ['rubrics', 'authors', 'roles', 'users', 'news'];
        if (!in_array($table, $allowed, true) || !ctype_digit($value)) {
            return false;
        }
        $stmt = Database::pdo()->prepare("SELECT 1 FROM {$table} WHERE id = ?");
        $stmt->execute([(int) $value]);
        return (bool) $stmt->fetchColumn();
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }
}
