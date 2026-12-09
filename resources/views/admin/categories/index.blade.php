@extends('admin.catalog.taxonomy', [
    'group' => 'categories',
    'pageTitle' => 'Catégories',
    'entityName' => 'une catégorie',
    'description' => 'Organisez les rayons du catalogue.',
    'records' => $categories,
])
