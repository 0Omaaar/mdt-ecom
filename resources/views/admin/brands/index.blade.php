@extends('admin.catalog.taxonomy', [
    'group' => 'brands',
    'pageTitle' => 'Marques',
    'entityName' => 'une marque',
    'description' => 'Gérez les marques et retrouvez les produits qui leur sont associés.',
    'records' => $brands,
])
