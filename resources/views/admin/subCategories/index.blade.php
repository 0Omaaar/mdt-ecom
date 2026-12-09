@extends('admin.catalog.taxonomy', [
    'group' => 'subCategories',
    'pageTitle' => 'Sous-catégories',
    'entityName' => 'une sous-catégorie',
    'description' => 'Affinez le classement des produits dans chaque rayon.',
    'records' => $subCategories,
])
