<?php

namespace DependentSearchableFilter;

use Laravel\Nova\Filters\Filter;
use Illuminate\Http\Request;

class DependentSearchableFilter extends Filter
{
    public $name = 'Dependent Searchable Filter';
    protected $parents = [];

    public function __construct(array $parents = [])
    {
        $this->parents = $parents;
    }

    public function apply(Request $request, $query, $value)
    {
        // Implementa la lógica de filtrado según el valor seleccionado
        return $query;
    }

    public function options(Request $request)
    {
        // Aquí puedes usar los valores de los filtros padres para filtrar las opciones
        // Ejemplo:
        // $parentValues = collect($this->parents)->mapWithKeys(fn($parent) => [$parent => $request->get($parent)]);
        // return Model::where(...)->pluck('name', 'id');
        return [];
    }

    public function jsonSerialize()
    {
        return array_merge(parent::jsonSerialize(), [
            'parents' => $this->parents,
            'searchable' => true,
        ]);
    }
}
