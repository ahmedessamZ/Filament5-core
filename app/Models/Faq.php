<?php

namespace App\Models;

use App\Enum\StatusEnum;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        "question_en", "question_ar", "answer_en", "answer_ar", "activation"
    ];

    protected $appends = [
        'question', 'answer'
    ];

    public function scopeActive($query)
    {
        return $query->where("activation", StatusEnum::ACTIVE->value);
    }


    public function getQuestionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"question_$locale"} ?? $this->question_en;
    }

    public function getAnswerAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"answer_$locale"} ?? $this->answer_en;
    }
}
