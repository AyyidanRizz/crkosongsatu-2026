<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliMurid extends Model
{
    protected $guarded = ['id'];

        public function WaliMurid()
        {
        return $this->hasMany(Student::class);
    }
}
