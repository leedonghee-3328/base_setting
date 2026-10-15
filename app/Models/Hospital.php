<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospital extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];

    public function setByData($data)
    {
        $this->name = $data['name'] ?? '';
        $this->email = ($data['email'] ?? '') == '' ? null : $data['email'];
        $this->zipcode = ($data['zipcode'] ?? '') == '' ? null : $data['zipcode'];
        $this->address = $data['address'] ?? '';
        $this->tel = $this->phoneOrNull($data, 'tel');
        $this->office_tel = $this->phoneOrNull($data, 'office_tel');
        $this->secretary_tel = $this->phoneOrNull($data, 'secretary_tel');
        $this->clinic_tel = $this->phoneOrNull($data, 'clinic_tel');
        $this->fax = $this->phoneOrNull($data, 'fax');
    }

    private function phoneOrNull($data, string $name): ?string
    {
        $value = trim((string) ($data[$name] ?? ''));

        return $value == '' ? null : $value;
    }
}
