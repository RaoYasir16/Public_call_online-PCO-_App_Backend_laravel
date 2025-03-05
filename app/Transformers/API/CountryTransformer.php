<?php

namespace App\Transformers\API;

use Illuminate\Database\Eloquent\Model;
use League\Fractal\TransformerAbstract;

class CountryTransformer extends TransformerAbstract
{
    public function transform(Model $model): array
    {
        return [
            'id' => (int)$model->id,
            'name' => $model->name,
            'emoji' => $model->emoji,
            'phonecode' => $model->phonecode,
        ];
    }
}
