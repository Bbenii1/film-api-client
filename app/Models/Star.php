<?php

namespace App\Models;

class Star
{
    public int $id;
    public string $name;

    public static function fromArray(array $data): self
    {
        $s = new self();
        $s->id = (int) ($data['id'] ?? 0);
        $s->name = $data['name'] ?? '';
        return $s;
    }
}
