@extends('admin.inbox.index', [
    'group' => 'reviews',
    'title' => 'Avis produits',
    'description' => 'Retrouvez les avis clients et répondez depuis la fiche de chaque avis.',
    'messages' => $reviews,
])
